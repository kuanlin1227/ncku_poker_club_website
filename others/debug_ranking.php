<?php
// debug_ranking.php - 除錯排名計算問題

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config/database.php';

echo "<h1>排名計算除錯報告</h1>";

// 1. 檢查資料庫連接
echo "<h2>1. 資料庫連接測試</h2>";
if (testDatabaseConnection()) {
    echo "✅ 資料庫連接正常<br>";
} else {
    echo "❌ 資料庫連接失敗<br>";
    exit;
}

// 2. 檢查資料表是否存在
echo "<h2>2. 資料表檢查</h2>";
try {
    global $pdo;
    $stmt = $pdo->query("SHOW TABLES LIKE 'players'");
    if ($stmt->rowCount() > 0) {
        echo "✅ players 資料表存在<br>";
    } else {
        echo "❌ players 資料表不存在<br>";
        exit;
    }
} catch (Exception $e) {
    echo "❌ 檢查資料表失敗: " . $e->getMessage() . "<br>";
    exit;
}

// 3. 檢查資料表結構
echo "<h2>3. 資料表結構</h2>";
try {
    $stmt = $pdo->query("DESCRIBE players");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>欄位名</th><th>類型</th><th>是否為空</th><th>鍵</th><th>預設值</th></tr>";
    foreach ($columns as $column) {
        echo "<tr>";
        echo "<td>" . $column['Field'] . "</td>";
        echo "<td>" . $column['Type'] . "</td>";
        echo "<td>" . $column['Null'] . "</td>";
        echo "<td>" . $column['Key'] . "</td>";
        echo "<td>" . $column['Default'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} catch (Exception $e) {
    echo "❌ 檢查資料表結構失敗: " . $e->getMessage() . "<br>";
}

// 4. 檢查原始資料
echo "<h2>4. 原始資料檢查</h2>";
try {
    $stmt = $pdo->query("SELECT id, name, poker_id, score FROM players ORDER BY score DESC LIMIT 10");
    $rawData = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($rawData)) {
        echo "⚠️ 資料表中沒有任何資料<br>";
    } else {
        echo "✅ 找到 " . count($rawData) . " 筆資料（顯示前10筆）<br>";
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>ID</th><th>姓名</th><th>Poker ID</th><th>積分</th></tr>";
        foreach ($rawData as $row) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . htmlspecialchars($row['name']) . "</td>";
            echo "<td>" . htmlspecialchars($row['poker_id']) . "</td>";
            echo "<td>" . $row['score'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
} catch (Exception $e) {
    echo "❌ 檢查原始資料失敗: " . $e->getMessage() . "<br>";
}

// 5. 測試 getAllPlayers() 函數
echo "<h2>5. getAllPlayers() 函數測試</h2>";
try {
    $players = getAllPlayers();

    if (empty($players)) {
        echo "⚠️ getAllPlayers() 回傳空陣列<br>";
    } else {
        echo "✅ getAllPlayers() 成功，共 " . count($players) . " 筆資料<br>";
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>排名</th><th>圖標</th><th>姓名</th><th>Poker ID</th><th>積分</th></tr>";
        foreach (array_slice($players, 0, 10) as $player) {
            echo "<tr>";
            echo "<td>" . (isset($player['rank']) ? $player['rank'] : '未設定') . "</td>";
            echo "<td>" . (isset($player['rank_icon']) ? $player['rank_icon'] : '無') . "</td>";
            echo "<td>" . htmlspecialchars($player['name']) . "</td>";
            echo "<td>" . htmlspecialchars($player['poker_id']) . "</td>";
            echo "<td>" . $player['score'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";

        // 檢查第一筆資料的所有鍵值
        echo "<h3>第一筆資料的所有鍵值：</h3>";
        if (!empty($players)) {
            echo "<pre>";
            print_r(array_keys($players[0]));
            echo "</pre>";
        }
    }
} catch (Exception $e) {
    echo "❌ getAllPlayers() 函數失敗: " . $e->getMessage() . "<br>";
    echo "錯誤詳情: <pre>" . $e->getTraceAsString() . "</pre>";
}

// 6. 手動排名計算測試
echo "<h2>6. 手動排名計算測試</h2>";
try {
    global $pdo;
    $stmt = $pdo->query("SELECT id, name, poker_id, score FROM players ORDER BY score DESC, name ASC LIMIT 5");
    $testData = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "手動計算排名：<br>";
    foreach ($testData as $index => $player) {
        $rank = $index + 1;
        $icon = getRankIcon($rank);
        echo "第 {$rank} 名 {$icon} : {$player['name']} - {$player['score']} 分<br>";
    }
} catch (Exception $e) {
    echo "❌ 手動排名計算失敗: " . $e->getMessage() . "<br>";
}

// 7. 建議修復步驟
echo "<h2>7. 修復建議</h2>";
echo "<ol>";
echo "<li>如果看到排名都是 0，請檢查 getAllPlayers() 函數是否正確計算 rank 欄位</li>";
echo "<li>確認資料庫中有資料，且 score 欄位不是 NULL</li>";
echo "<li>檢查 config/database.php 中的 getAllPlayers() 函數是否包含排名計算邏輯</li>";
echo "<li>如果問題持續，可以使用上面提供的修正版本 database.php</li>";
echo "</ol>";

echo "<p><strong>完成除錯檢查。</strong></p>";
?>