<?php
// migrate_database.php - 資料庫遷移腳本

error_reporting(E_ALL);
ini_set('display_errors', 1);

// 請先修改資料庫連線設定
$host = 'localhost';
$dbname = 'your_database_name';  // 請修改為你的資料庫名稱
$username = 'your_username';     // 請修改為你的使用者名稱
$password = 'your_password';     // 請修改為你的密碼

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ 資料庫連接成功<br><br>";
} catch (PDOException $e) {
    die("❌ 資料庫連接失敗: " . $e->getMessage());
}

echo "<h1>資料庫遷移腳本</h1>";

// 1. 檢查目前資料表結構
echo "<h2>1. 檢查目前資料表結構</h2>";
try {
    $stmt = $pdo->query("DESCRIBE players");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>欄位名</th><th>類型</th><th>是否為空</th><th>鍵</th><th>預設值</th></tr>";

    $existingColumns = [];
    foreach ($columns as $column) {
        $existingColumns[] = $column['Field'];
        echo "<tr>";
        echo "<td>" . $column['Field'] . "</td>";
        echo "<td>" . $column['Type'] . "</td>";
        echo "<td>" . $column['Null'] . "</td>";
        echo "<td>" . $column['Key'] . "</td>";
        echo "<td>" . $column['Default'] . "</td>";
        echo "</tr>";
    }
    echo "</table><br>";

} catch (Exception $e) {
    die("❌ 檢查資料表結構失敗: " . $e->getMessage());
}

// 2. 檢查需要新增的欄位
echo "<h2>2. 檢查需要新增的欄位</h2>";
$requiredColumns = [
    'poker_id' => "VARCHAR(50) NOT NULL DEFAULT ''",
    'created_at' => "TIMESTAMP DEFAULT CURRENT_TIMESTAMP",
    'updated_at' => "TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP"
];

$missingColumns = [];
foreach ($requiredColumns as $columnName => $columnDef) {
    if (!in_array($columnName, $existingColumns)) {
        $missingColumns[$columnName] = $columnDef;
        echo "⚠️ 缺少欄位: {$columnName}<br>";
    } else {
        echo "✅ 欄位已存在: {$columnName}<br>";
    }
}

if (empty($missingColumns)) {
    echo "<br>🎉 所有必要欄位都已存在，無需遷移！<br>";
    exit;
}

// 3. 執行遷移
echo "<h2>3. 執行資料庫遷移</h2>";

foreach ($missingColumns as $columnName => $columnDef) {
    try {
        $sql = "ALTER TABLE players ADD COLUMN {$columnName} {$columnDef}";
        echo "執行 SQL: {$sql}<br>";
        $pdo->exec($sql);
        echo "✅ 成功新增欄位: {$columnName}<br>";
    } catch (Exception $e) {
        echo "❌ 新增欄位 {$columnName} 失敗: " . $e->getMessage() . "<br>";
    }
}

// 4. 處理 poker_id 的唯一索引
if (isset($missingColumns['poker_id'])) {
    echo "<h2>4. 設定 poker_id 唯一索引</h2>";

    // 先檢查是否有重複的空值，如果有就設定預設值
    try {
        $countStmt = $pdo->query("SELECT COUNT(*) as count FROM players WHERE poker_id = ''");
        $result = $countStmt->fetch(PDO::FETCH_ASSOC);
        $emptyCount = $result['count'];

        if ($emptyCount > 0) {
            echo "發現 {$emptyCount} 筆空的 poker_id，正在設定預設值...<br>";

            // 為每個空的 poker_id 設定唯一的預設值
            $updateStmt = $pdo->prepare("UPDATE players SET poker_id = CONCAT('player_', id) WHERE poker_id = ''");
            $updateStmt->execute();
            echo "✅ 已設定預設 poker_id 值<br>";
        }

        // 新增唯一索引
        $pdo->exec("ALTER TABLE players ADD UNIQUE INDEX idx_poker_id (poker_id)");
        echo "✅ 成功新增 poker_id 唯一索引<br>";

    } catch (Exception $e) {
        echo "⚠️ 設定 poker_id 唯一索引時遇到問題: " . $e->getMessage() . "<br>";
        echo "這可能是因為已存在重複的 poker_id 值<br>";
    }
}

// 5. 驗證遷移結果
echo "<h2>5. 驗證遷移結果</h2>";
try {
    $stmt = $pdo->query("DESCRIBE players");
    $newColumns = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>欄位名</th><th>類型</th><th>是否為空</th><th>鍵</th><th>預設值</th></tr>";
    foreach ($newColumns as $column) {
        echo "<tr>";
        echo "<td>" . $column['Field'] . "</td>";
        echo "<td>" . $column['Type'] . "</td>";
        echo "<td>" . $column['Null'] . "</td>";
        echo "<td>" . $column['Key'] . "</td>";
        echo "<td>" . $column['Default'] . "</td>";
        echo "</tr>";
    }
    echo "</table><br>";

    // 測試查詢
    $testStmt = $pdo->query("SELECT id, name, poker_id, score FROM players LIMIT 1");
    if ($testStmt) {
        echo "✅ 測試查詢成功，資料表結構正確<br>";
    }

} catch (Exception $e) {
    echo "❌ 驗證失敗: " . $e->getMessage() . "<br>";
}

echo "<h2>遷移完成</h2>";
echo "<p>現在可以回到網站測試排名功能了。</p>";
echo "<p><a href='index.php'>返回首頁</a> | <a href='debug_ranking.php'>重新運行除錯</a></p>";
?>