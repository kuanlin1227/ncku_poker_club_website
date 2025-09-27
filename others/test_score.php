<?php
// test_score.php - 積分調整功能測試
// 測試完成後請刪除此檔案

require_once 'config/database.php';

echo "<h1>🎯 積分調整功能測試</h1>";

// 檢查資料庫連接
if (!testDatabaseConnection()) {
    die("❌ 資料庫連接失敗");
}

echo "<h2>1. 檢查現有玩家</h2>";
try {
    $players = getAllPlayers();
    echo "✅ 找到 " . count($players) . " 位玩家<br>";

    if (count($players) > 0) {
        echo "<table border='1' style='border-collapse: collapse; width: 100%; margin: 10px 0;'>";
        echo "<tr><th>ID</th><th>姓名</th><th>Pokerfans ID</th><th>目前積分</th><th>排名</th></tr>";
        foreach (array_slice($players, 0, 5) as $player) {
            echo "<tr>";
            echo "<td>" . $player['id'] . "</td>";
            echo "<td>" . htmlspecialchars($player['name']) . "</td>";
            echo "<td>" . htmlspecialchars($player['poker_id']) . "</td>";
            echo "<td>" . $player['score'] . "</td>";
            echo "<td>" . $player['rank'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
} catch (Exception $e) {
    echo "❌ 取得玩家資料失敗: " . $e->getMessage() . "<br>";
}

echo "<h2>2. 測試積分調整功能</h2>";

if (isset($_POST['testAdjust'])) {
    $testPlayerName = $_POST['testPlayerName'];
    $testScoreChange = floatval($_POST['testScoreChange']);

    echo "<div style='background: #e3f2fd; padding: 15px; margin: 10px 0; border-radius: 5px;'>";
    echo "<h3>🔧 執行測試調整</h3>";
    echo "玩家: {$testPlayerName}<br>";
    echo "調整值: {$testScoreChange}<br><br>";

    try {
        // 先取得玩家目前資料
        $beforePlayers = getAllPlayers();
        $targetPlayer = null;
        foreach ($beforePlayers as $player) {
            if ($player['name'] === $testPlayerName) {
                $targetPlayer = $player;
                break;
            }
        }

        if ($targetPlayer) {
            echo "調整前積分: {$targetPlayer['score']}<br>";
            echo "調整前排名: {$targetPlayer['rank']}<br><br>";

            // 執行調整
            $result = adjustPlayerScore($testPlayerName, $testScoreChange);

            if ($result) {
                echo "✅ 調整成功！<br>";
                echo "舊積分: {$result['old_score']}<br>";
                echo "新積分: {$result['new_score']}<br>";
                echo "變動: {$result['change']}<br><br>";

                // 檢查調整後的排名
                $afterPlayers = getAllPlayers();
                foreach ($afterPlayers as $player) {
                    if ($player['name'] === $testPlayerName) {
                        echo "調整後排名: {$player['rank']}<br>";
                        break;
                    }
                }

                echo "<strong style='color: green;'>✅ 測試成功！</strong>";
            } else {
                echo "❌ 調整失敗";
            }
        } else {
            echo "❌ 找不到玩家: {$testPlayerName}";
        }

    } catch (Exception $e) {
        echo "❌ 測試失敗: " . $e->getMessage();
    }
    echo "</div>";
}

// 顯示測試表單
if (!empty($players)) {
    $firstPlayer = $players[0];
    echo "<form method='POST' style='background: #f8f9fa; padding: 20px; border-radius: 8px; margin: 20px 0;'>";
    echo "<h3>🧪 執行測試</h3>";
    echo "<p>選擇一位玩家進行積分調整測試：</p>";

    echo "<label>選擇玩家：</label><br>";
    echo "<select name='testPlayerName' required style='padding: 8px; margin: 5px 0; width: 200px;'>";
    foreach (array_slice($players, 0, 10) as $player) {
        echo "<option value='" . htmlspecialchars($player['name']) . "'>";
        echo htmlspecialchars($player['name']) . " (目前: " . $player['score'] . ")";
        echo "</option>";
    }
    echo "</select><br><br>";

    echo "<label>積分調整值：</label><br>";
    echo "<input type='number' name='testScoreChange' step='0.01' value='10' required style='padding: 8px; margin: 5px 0; width: 200px;'><br>";
    echo "<small style='color: #666;'>正數增加積分，負數減少積分</small><br><br>";

    echo "<button type='submit' name='testAdjust' style='background: #2196F3; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;'>🚀 執行測試</button>";
    echo "</form>";
}

echo "<h2>3. 檢查積分歷史記錄</h2>";
try {
    $history = getScoreHistory(null, 10);
    if (count($history) > 0) {
        echo "✅ 找到 " . count($history) . " 筆積分變動記錄<br>";
        echo "<table border='1' style='border-collapse: collapse; width: 100%; margin: 10px 0;'>";
        echo "<tr><th>玩家</th><th>舊積分</th><th>新積分</th><th>變動</th><th>時間</th></tr>";
        foreach ($history as $record) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($record['player_name']) . "</td>";
            echo "<td>" . $record['old_score'] . "</td>";
            echo "<td>" . $record['new_score'] . "</td>";
            echo "<td style='color: " . ($record['score_change'] >= 0 ? 'green' : 'red') . ";'>";
            echo ($record['score_change'] >= 0 ? '+' : '') . $record['score_change'];
            echo "</td>";
            echo "<td>" . $record['created_at'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "⚠️ 沒有積分變動記錄<br>";
    }
} catch (Exception $e) {
    echo "❌ 取得積分歷史失敗: " . $e->getMessage() . "<br>";
}

echo "<h2>4. 檢查必要函數</h2>";
$functions = ['adjustPlayerScore', 'getPlayerById', 'getAllPlayers', 'updatePlayerRanks'];
foreach ($functions as $func) {
    if (function_exists($func)) {
        echo "✅ {$func} 函數存在<br>";
    } else {
        echo "❌ {$func} 函數不存在<br>";
    }
}

?>

<style>
    body {
        font-family: 'Microsoft JhengHei', Arial, sans-serif;
        margin: 20px;
        background-color: #f5f5f5;
    }

    table {
        font-size: 14px;
    }

    th {
        background-color: #e9ecef;
        padding: 8px;
    }

    td {
        padding: 6px;
    }
</style>

<hr>
<p style="color: #666; font-size: 14px;">
    測試完成後請刪除此檔案 (test_score.php)<br>
    <a href="index.php">← 返回主頁</a> |
    <a href="index.php?action=score">← 測試積分調整頁面</a>
</p>