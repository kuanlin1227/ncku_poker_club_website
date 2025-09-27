<?php
// debug_table.php - 測試表格和刪除按鈕顯示
// 完成除錯後請刪除此檔案

// 引入設定檔案
require_once 'config/database.php';

echo "<h1>🔍 表格除錯頁面</h1>";

echo "<h2>1. 檢查資料庫連接</h2>";
if (testDatabaseConnection()) {
    echo "✅ 資料庫連接正常<br>";
} else {
    echo "❌ 資料庫連接失敗<br>";
    exit;
}

echo "<h2>2. 檢查玩家資料</h2>";
try {
    $players = getAllPlayers();
    echo "✅ 成功取得 " . count($players) . " 位玩家資料<br>";

    if (count($players) > 0) {
        echo "<h3>第一位玩家的資料結構：</h3>";
        echo "<pre>";
        print_r($players[0]);
        echo "</pre>";

        // 檢查必要欄位
        $requiredFields = ['id', 'name', 'poker_id', 'score', 'rank'];
        echo "<h3>欄位檢查：</h3>";
        foreach ($requiredFields as $field) {
            if (isset($players[0][$field])) {
                echo "✅ {$field}: " . htmlspecialchars($players[0][$field]) . "<br>";
            } else {
                echo "❌ 缺少 {$field} 欄位<br>";
            }
        }
    } else {
        echo "⚠️ 沒有玩家資料<br>";
    }

} catch (Exception $e) {
    echo "❌ 取得玩家資料失敗: " . $e->getMessage() . "<br>";
}

echo "<h2>3. 測試表格顯示</h2>";

// 模擬載入搜尋處理器
$filteredData = [];
$tableSearchQuery = "";
$deleteResult = "";

try {
    $filteredData = getAllPlayers();
} catch (Exception $e) {
    echo "載入資料失敗: " . $e->getMessage() . "<br>";
}

// 引入刪除處理器（如果存在）
if (file_exists('handlers/delete_handler.php')) {
    require_once 'handlers/delete_handler.php';
    echo "✅ 刪除處理器載入成功<br>";
} else {
    echo "❌ 刪除處理器檔案不存在<br>";
}

?>

<style>
    body {
        font-family: 'Microsoft JhengHei', Arial, sans-serif;
        margin: 20px;
        background-color: #f5f5f5;
    }

    .test-table {
        background-color: white;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        margin: 20px 0;
    }

    .delete-btn {
        background-color: #f44336;
        color: white;
        border: none;
        padding: 6px 12px;
        border-radius: 4px;
        font-size: 12px;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
    }

    .delete-btn:hover {
        background-color: #d32f2f;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin: 20px 0;
    }

    th,
    td {
        border: 1px solid #ddd;
        padding: 12px;
        text-align: center;
    }

    th {
        background-color: #f8f9fa;
        font-weight: bold;
    }

    tr:hover {
        background-color: #f8f9fa;
    }
</style>

<div class="test-table">
    <h3>📊 實際表格測試</h3>
    <?php if (count($filteredData) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>名次</th>
                    <th>姓名</th>
                    <th>Pokerfans Id</th>
                    <th>積分</th>
                    <th>操作</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($filteredData as $index => $row): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['id'] ?? 'N/A'); ?></td>
                        <td>
                            <?php echo isset($row['rank_icon']) ? $row['rank_icon'] : ''; ?>
                            <?php echo htmlspecialchars($row['rank'] ?? 'N/A'); ?>
                        </td>
                        <td><?php echo htmlspecialchars($row['name'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($row['poker_id'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($row['score'] ?? 'N/A'); ?></td>
                        <td>
                            <?php if (isset($row['id'])): ?>
                                <a href="?delete=<?php echo $row['id']; ?>" class="delete-btn"
                                    onclick="return confirm('確定要刪除玩家「<?php echo htmlspecialchars($row['name']); ?>」嗎？');">
                                    🗑️ 刪除
                                </a>
                            <?php else: ?>
                                <span style="color: red;">無ID</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p style="color: red;">❌ 沒有資料可顯示</p>
    <?php endif; ?>
</div>

<div class="test-table">
    <h3>🔧 檔案檢查</h3>
    <?php
    $files_to_check = [
        'index.php',
        'config/database.php',
        'handlers/search_handler.php',
        'handlers/delete_handler.php',
        'components/ranking_table.php',
        'components/delete_confirm.php'
    ];

    foreach ($files_to_check as $file) {
        if (file_exists($file)) {
            $size = filesize($file);
            $modified = date("Y-m-d H:i:s", filemtime($file));
            echo "✅ {$file} (大小: {$size} bytes, 修改時間: {$modified})<br>";
        } else {
            echo "❌ {$file} 不存在<br>";
        }
    }
    ?>
</div>

<hr>
<p style="color: #666; font-size: 14px;">
    除錯完成後請刪除此檔案 (debug_table.php)<br>
    <a href="index.php">← 返回主頁</a>
</p>