<?php
// repair_database.php - 修復資料庫觸發器問題
// 修復完成後請刪除此檔案

require_once 'config/database.php';

echo "<h1>🔧 資料庫觸發器修復工具</h1>";

if (!testDatabaseConnection()) {
    die("❌ 資料庫連接失敗");
}

$message = "";

if (isset($_POST['repair'])) {
    try {
        $pdo = getDatabaseConnection();

        echo "<h2>📋 修復進度：</h2>";
        echo "<div style='background: #f8f9fa; padding: 15px; border-radius: 8px; margin: 10px 0;'>";

        // 1. 刪除有問題的觸發器
        echo "1. 刪除舊觸發器...<br>";
        $pdo->exec("DROP TRIGGER IF EXISTS score_update_trigger");
        echo "✅ 舊觸發器已刪除<br><br>";

        // 2. 建立新的觸發器
        echo "2. 建立新觸發器...<br>";
        $newTrigger = "
        CREATE TRIGGER score_update_trigger_new
        AFTER UPDATE ON players
        FOR EACH ROW
        BEGIN
            IF OLD.score != NEW.score THEN
                INSERT INTO score_history (player_id, old_score, new_score, score_change, reason)
                VALUES (NEW.id, OLD.score, NEW.score, NEW.score - OLD.score, '積分調整');
            END IF;
        END";

        $pdo->exec($newTrigger);
        echo "✅ 新觸發器已建立<br><br>";

        // 3. 建立新的預存程序
        echo "3. 建立新預存程序...<br>";
        $pdo->exec("DROP PROCEDURE IF EXISTS UpdatePlayerRanks");
        $pdo->exec("DROP PROCEDURE IF EXISTS UpdatePlayerRanksNew");

        $newProcedure = "
        CREATE PROCEDURE UpdatePlayerRanksNew()
        BEGIN
            SET @rank_counter := 0;
            UPDATE players 
            SET rank_position = (@rank_counter := @rank_counter + 1)
            ORDER BY score DESC, id ASC;
            SELECT ROW_COUNT() as updated_rows;
        END";

        $pdo->exec($newProcedure);
        echo "✅ 新預存程序已建立<br><br>";

        // 4. 執行排名更新
        echo "4. 更新玩家排名...<br>";
        $stmt = $pdo->query("CALL UpdatePlayerRanksNew()");
        $result = $stmt->fetch();
        echo "✅ 排名更新完成，影響 " . ($result['updated_rows'] ?? '0') . " 筆記錄<br><br>";

        echo "</div>";
        echo "<div style='background: #e8f5e8; color: #2e7d32; padding: 15px; border-radius: 8px; margin: 10px 0; font-weight: bold;'>";
        echo "🎉 修復完成！現在可以正常使用積分調整功能了。";
        echo "</div>";

    } catch (Exception $e) {
        echo "<div style='background: #ffeaea; color: #c62828; padding: 15px; border-radius: 8px; margin: 10px 0;'>";
        echo "❌ 修復失敗：" . $e->getMessage();
        echo "</div>";
    }
}

// 檢查當前狀態
echo "<h2>📊 當前資料庫狀態：</h2>";

try {
    $pdo = getDatabaseConnection();

    // 檢查觸發器
    $triggers = $pdo->query("SHOW TRIGGERS LIKE 'players'")->fetchAll();
    echo "<h3>觸發器：</h3>";
    if (count($triggers) > 0) {
        foreach ($triggers as $trigger) {
            echo "✅ " . $trigger['Trigger'] . " (事件: " . $trigger['Event'] . ")<br>";
        }
    } else {
        echo "⚠️ 沒有找到 players 表的觸發器<br>";
    }

    // 檢查預存程序
    $procedures = $pdo->query("SHOW PROCEDURE STATUS WHERE Db = 'poker_club'")->fetchAll();
    echo "<h3>預存程序：</h3>";
    if (count($procedures) > 0) {
        foreach ($procedures as $proc) {
            echo "✅ " . $proc['Name'] . "<br>";
        }
    } else {
        echo "⚠️ 沒有找到預存程序<br>";
    }

    // 檢查玩家資料
    $playerCount = $pdo->query("SELECT COUNT(*) as count FROM players")->fetch()['count'];
    echo "<h3>玩家資料：</h3>";
    echo "📊 共有 {$playerCount} 位玩家<br>";

    // 檢查積分歷史
    $historyCount = $pdo->query("SELECT COUNT(*) as count FROM score_history")->fetch()['count'];
    echo "📜 共有 {$historyCount} 筆積分異動記錄<br>";

} catch (Exception $e) {
    echo "❌ 檢查狀態失敗：" . $e->getMessage() . "<br>";
}

?>

<style>
    body {
        font-family: 'Microsoft JhengHei', Arial, sans-serif;
        margin: 20px;
        background-color: #f5f5f5;
    }

    .repair-form {
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        margin: 20px 0;
    }

    .repair-btn {
        background-color: #f44336;
        color: white;
        border: none;
        padding: 15px 30px;
        border-radius: 5px;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        transition: background-color 0.3s;
    }

    .repair-btn:hover {
        background-color: #d32f2f;
    }

    .warning {
        background-color: #fff3cd;
        color: #856404;
        padding: 15px;
        border-radius: 5px;
        margin: 10px 0;
        border-left: 4px solid #ffc107;
    }
</style>

<?php if (!isset($_POST['repair'])): ?>
    <div class="repair-form">
        <h3>⚠️ 觸發器修復</h3>
        <div class="warning">
            <strong>注意：</strong>此操作將會：<br>
            • 刪除有問題的觸發器<br>
            • 建立新的觸發器和預存程序<br>
            • 重新計算所有玩家排名<br>
            <br>
            建議在執行前備份資料庫。
        </div>

        <form method="POST">
            <button type="submit" name="repair" class="repair-btn">
                🔧 開始修復
            </button>
        </form>
    </div>
<?php endif; ?>

<hr>
<p style="color: #666; font-size: 14px;">
    修復完成後請刪除此檔案 (repair_database.php)<br>
    <a href="index.php">← 返回主頁</a> |
    <a href="test_score.php">← 測試積分調整功能</a>
</p>