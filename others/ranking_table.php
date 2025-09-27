<?php
// components/ranking_table.php - 排行榜表格組件
?>
<style>
    /* 表格相關樣式 */
    .table-search-container {
        max-width: 800px;
        margin: 20px auto 0;
        padding: 0 20px;
    }

    .table-search-form {
        display: flex;
        gap: 10px;
        align-items: center;
        background-color: white;
        padding: 15px;
        border-radius: 10px 10px 0 0;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .table-search-input {
        flex: 1;
        padding: 10px 15px;
        border: 2px solid #e0e0e0;
        border-radius: 25px;
        font-size: 14px;
        outline: none;
        transition: border-color 0.3s ease;
    }

    .table-search-input:focus {
        border-color: #4CAF50;
        box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.1);
    }

    .table-search-button {
        padding: 10px 20px;
        background-color: #4CAF50;
        color: white;
        border: none;
        border-radius: 25px;
        font-size: 14px;
        font-weight: bold;
        cursor: pointer;
        transition: all 0.3s ease;
        white-space: nowrap;
    }

    .table-search-button:hover {
        background-color: #45a049;
        transform: translateY(-1px);
    }

    .clear-search-button {
        padding: 10px 15px;
        background-color: #666;
        color: white;
        border: none;
        border-radius: 25px;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
    }

    .search-info {
        background-color: #e8f5e8;
        color: #2e7d32;
        padding: 10px 15px;
        border-radius: 0;
        margin: 0;
        font-size: 14px;
        text-align: center;
    }

    .ranking-table-container {
        max-width: 800px;
        margin: 20px auto;
        background-color: white;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }

    .ranking-table-container.with-search {
        margin-top: 0;
        border-radius: 0 0 10px 10px;
    }

    .ranking-table {
        width: 100%;
        border-collapse: collapse;
        font-family: 'Microsoft JhengHei', Arial, sans-serif;
    }

    .ranking-table th {
        background-color: #f8f9fa;
        color: #333;
        font-weight: bold;
        padding: 15px 10px;
        text-align: center;
        border-bottom: 2px solid #dee2e6;
        font-size: 16px;
    }

    .ranking-table td {
        padding: 12px 10px;
        text-align: center;
        border-bottom: 1px solid #dee2e6;
        font-size: 14px;
    }

    .ranking-table tr:hover {
        background-color: #f8f9fa;
    }

    .rank-number {
        font-weight: bold;
        color: #333;
    }

    .rank-icon {
        font-size: 20px;
        margin-right: 5px;
    }

    .poker-id {
        color: #2196F3;
        font-weight: bold;
        text-decoration: underline;
        cursor: pointer;
    }

    .player-name {
        font-weight: bold;
        color: #333;
    }

    .score {
        font-weight: bold;
        color: #333;
    }

    .pagination-container {
        padding: 20px;
        text-align: center;
        background-color: #f8f9fa;
        border-top: 1px solid #dee2e6;
    }

    .pagination-info {
        color: #666;
        margin-bottom: 15px;
        font-size: 14px;
    }

    /* 刪除按鈕樣式 */
    .delete-btn {
        background-color: #f44336;
        color: white;
        border: none;
        padding: 6px 12px;
        border-radius: 4px;
        font-size: 12px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
    }

    .delete-btn:hover {
        background-color: #d32f2f;
        transform: translateY(-1px);
    }

    /* 刪除確認對話框樣式 */
    .delete-confirm-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        z-index: 1000;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .delete-confirm-dialog {
        background-color: white;
        border-radius: 10px;
        padding: 30px;
        max-width: 400px;
        width: 90%;
        text-align: center;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
    }

    .delete-confirm-title {
        font-size: 20px;
        font-weight: bold;
        color: #f44336;
        margin-bottom: 15px;
    }

    .delete-confirm-message {
        color: #666;
        margin-bottom: 25px;
        line-height: 1.5;
    }

    .delete-confirm-buttons {
        display: flex;
        gap: 10px;
        justify-content: center;
    }

    .confirm-btn {
        background-color: #f44336;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 5px;
        font-size: 14px;
        cursor: pointer;
        transition: background-color 0.3s;
    }

    .confirm-btn:hover {
        background-color: #d32f2f;
    }

    .cancel-btn {
        background-color: #666;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 5px;
        font-size: 14px;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
        transition: background-color 0.3s;
    }

    .cancel-btn:hover {
        background-color: #555;
    }
</style>

<!-- 表格搜尋框 -->
<div class="table-search-container">
    <form class="table-search-form" method="GET">
        <input type="hidden" name="action" value="<?php echo isset($_GET['action']) ? $_GET['action'] : ''; ?>">
        <input type="text" name="tableSearch" class="table-search-input" placeholder="搜尋玩家姓名..."
            value="<?php echo htmlspecialchars($tableSearchQuery); ?>">
        <button type="submit" class="table-search-button">
            🔍 搜尋
        </button>
        <?php if (!empty($tableSearchQuery)): ?>
            <a href="<?php echo isset($_GET['action']) ? '?action=' . $_GET['action'] : '?'; ?>"
                class="clear-search-button">
                清除
            </a>
        <?php endif; ?>
    </form>

    <?php if (!empty($tableSearchQuery)): ?>
        <div class="search-info">
            搜尋「<?php echo htmlspecialchars($tableSearchQuery); ?>」找到 <?php echo count($filteredData); ?> 筆結果
        </div>
    <?php endif; ?>
</div>

<div class="ranking-table-container with-search">
    <table class="ranking-table">
        <thead>
            <tr>
                <th>名次</th>
                <th>姓名</th>
                <th>Pokerfans Id</th>
                <th>積分</th>
                <th>操作</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($filteredData) > 0): ?>
                <?php foreach ($filteredData as $row): ?>
                    <tr>
                        <td>
                            <span class="rank-icon"><?php echo $row['rank_icon']; ?></span>
                            <span class="rank-number"><?php echo $row['rank']; ?></span>
                        </td>
                        <td>
                            <span class="player-name"><?php echo $row['name']; ?></span>
                        </td>
                        <td>
                            <span class="poker-id"><?php echo $row['poker_id']; ?></span>
                        </td>
                        <td>
                            <span class="score"><?php echo $row['score']; ?></span>
                        </td>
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
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align: center; padding: 20px; color: #666;">
                        找不到符合「<?php echo htmlspecialchars($tableSearchQuery); ?>」的玩家
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <?php if (empty($tableSearchQuery)): ?>
        <!-- <div class="pagination-container">
            <div class="pagination-info">共 1372 項</div>
        </div> -->
    <?php endif; ?>
</div>