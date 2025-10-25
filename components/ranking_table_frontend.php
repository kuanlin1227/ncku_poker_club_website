<?php
// components/ranking_table_frontend.php - 前台排行榜表格組件（修正版）

// 引入資料庫連接
require_once 'config/database.php';

// 處理搜尋
$tableSearchQuery = isset($_GET['tableSearch']) ? trim($_GET['tableSearch']) : '';

// 取得資料
if (!empty($tableSearchQuery)) {
    // 搜尋特定玩家
    $rawData = searchPlayersByNameOrId('%' . $tableSearchQuery . '%');
} else {
    // 取得所有玩家
    $rawData = getAllPlayers();
}

// 轉換資料格式以符合前端期望的欄位名稱
$filteredData = [];
foreach ($rawData as $player) {
    $filteredData[] = [
        'rank' => $player['rank_position'],
        'name' => $player['player_name'],
        'pokerfans_id' => $player['pokerfans_id'],
        'score' => $player['score'],
        'total_session' => $player['total_session']
    ];
}
?>

<style>
    /* 表格相關樣式 */
    .table-search-container {
        max-width: 1000px;
        margin: 20px auto 0;
        padding: 0 20px;
    }

    .table-search-form {
        display: flex;
        gap: 10px;
        align-items: center;
        background: rgba(255, 255, 255, 0.95);
        padding: 20px;
        border-radius: 15px 15px 0 0;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
    }

    .table-search-input {
        flex: 1;
        padding: 12px 20px;
        border: 2px solid #e0e0e0;
        border-radius: 10px;
        font-size: 16px;
        outline: none;
        transition: all 0.3s ease;
    }

    .table-search-input:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .table-search-button {
        padding: 12px 30px;
        background: linear-gradient(135deg, #5B2C83 0%, #3B1A5C 100%);
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .table-search-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    }

    .clear-search-button {
        padding: 12px 25px;
        background: rgba(102, 126, 234, 0.2);
        color: #667eea;
        border: none;
        border-radius: 10px;
        font-size: 16px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
    }

    .clear-search-button:hover {
        background: rgba(102, 126, 234, 0.3);
    }

    .search-info {
        background: linear-gradient(135deg, #5B2C83 0%, #3B1A5C 100%);
        color: white;
        padding: 15px;
        border-radius: 0;
        margin: 0;
        font-size: 14px;
        text-align: center;
    }

    .ranking-table-container {
        max-width: 1000px;
        margin: 20px auto;
        background: rgba(255, 255, 255, 0.95);
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
        overflow: hidden;
    }

    .ranking-table-container.with-search {
        margin-top: 0;
        border-radius: 0 0 20px 20px;
    }

    .ranking-table {
        width: 100%;
        border-collapse: collapse;
        font-family: 'Microsoft JhengHei', Arial, sans-serif;
    }

    .ranking-table th {
        background: linear-gradient(135deg, #7A5A8C 0%, #5A3E66 100%);
        color: white;
        font-weight: bold;
        padding: 20px 15px;
        text-align: center;
        font-size: 16px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }


    .ranking-table td {
        padding: 18px 15px;
        text-align: center;
        border-bottom: 1px solid #e0e0e0;
        font-size: 15px;
        color: #333;
    }

    .ranking-table tbody tr {
        transition: all 0.3s ease;
    }

    .ranking-table tbody tr:hover {
        background: rgba(102, 126, 234, 0.05);
        transform: scale(1.01);
    }

    .rank-number {
        font-weight: bold;
        color: #000000;
        font-size: 18px;
    }

    .rank-icon {
        font-size: 24px;
        margin-right: 8px;
    }

    .pokerfans-id {
        color: #5B2C83;
        font-weight: bold;
        font-family: 'Courier New', monospace;
        font-size: 14px;
        cursor: pointer;
        text-decoration: underline;
        transition: all 0.3s ease;
    }

    .pokerfans-id:hover {
        color: #3B1A5C;
    }

    .player-name {
        font-weight: 600;
        color: #333;
        font-size: 16px;
    }

    .score {
        font-weight: bold;
        color: #5B2C83;
        font-size: 18px;
    }

    .session-count {
        font-weight: bold;
        color: #5B2C83;
        font-size: 14px;
    }

    .pagination-container {
        padding: 25px;
        text-align: center;
        background: rgba(102, 126, 234, 0.05);
    }

    .pagination-info {
        color: #667eea;
        font-weight: 600;
        font-size: 14px;
    }

    /* 排名圖標樣式 */
    .rank-1 {
        background: linear-gradient(135deg, rgba(255, 215, 0, 0.1), rgba(255, 215, 0, 0.05));
    }

    .rank-2 {
        background: linear-gradient(135deg, rgba(192, 192, 192, 0.1), rgba(192, 192, 192, 0.05));
    }

    .rank-3 {
        background: linear-gradient(135deg, rgba(205, 127, 50, 0.1), rgba(205, 127, 50, 0.05));
    }

    /* 移動端適配 */
    @media (max-width: 768px) {
        .table-search-container {
            padding: 0 10px;
        }

        .table-search-form {
            flex-direction: column;
            padding: 15px;
        }

        .ranking-table th,
        .ranking-table td {
            padding: 12px 8px;
            font-size: 13px;
        }

        .rank-icon {
            font-size: 18px;
        }

        .pokerfans-id {
            font-size: 12px;
        }

        .ranking-table th:nth-child(3),
        .ranking-table td:nth-child(3) {
            display: none;
        }
    }
</style>

<?php
// 取得排名圖標的 PHP 函數
function getRankIconForDisplay($rank)
{
    switch ($rank) {
        case 1:
            return '🥇';
        case 2:
            return '🥈';
        case 3:
            return '🥉';
        default:
            return '';
    }
}
?>

<!-- 表格搜尋框 -->
<div class="table-search-container">
    <form class="table-search-form" method="GET">
        <input type="text" name="tableSearch" class="table-search-input" placeholder="搜尋玩家姓名或ID..."
            value="<?php echo htmlspecialchars($tableSearchQuery); ?>">
        <button type="submit" class="table-search-button">
            🔍 搜尋
        </button>
        <?php if (!empty($tableSearchQuery)): ?>
            <a href="<?php echo $_SERVER['PHP_SELF']; ?>" class="clear-search-button">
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
                <th>Pokerfans ID</th>
                <th>積分</th>
                <th>場次</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($filteredData) > 0): ?>
                <?php foreach ($filteredData as $row): ?>
                    <tr class="rank-<?php echo $row['rank']; ?>">
                        <td>
                            <span class="rank-icon"><?php echo getRankIconForDisplay($row['rank']); ?></span>
                            <span class="rank-number"><?php echo $row['rank']; ?></span>
                        </td>
                        <td>
                            <span class="player-name"><?php echo htmlspecialchars($row['name']); ?></span>
                        </td>
                        <td>
                            <span class="pokerfans-id" style="cursor: pointer; text-decoration: underline;"
                                onclick="showSessionModal('<?php echo htmlspecialchars($row['pokerfans_id']); ?>', '<?php echo htmlspecialchars($row['name']); ?>', <?php echo $row['score']; ?>, <?php echo $row['total_session']; ?>)">
                                <?php echo htmlspecialchars($row['pokerfans_id']); ?>
                            </span>
                        </td>
                        <td>
                            <span class="score"><?php echo number_format($row['score'], 2); ?></span>
                        </td>
                        <td>
                            <span class="session-count"><?php echo $row['total_session']; ?></span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align: center; padding: 20px; color: #666;">
                        <?php if (!empty($tableSearchQuery)): ?>
                            找不到符合「<?php echo htmlspecialchars($tableSearchQuery); ?>」的玩家
                        <?php else: ?>
                            目前沒有玩家資料
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <?php if (count($filteredData) > 0): ?>
        <div class="pagination-container">
            <div class="pagination-info">
                <?php if (!empty($tableSearchQuery)): ?>
                    搜尋結果共 <?php echo count($filteredData); ?> 筆資料
                <?php else: ?>
                    共 <?php echo count($filteredData); ?> 位玩家
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- 場次詳情彈窗 -->
<div id="sessionModal"
    style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.8);">
    <div
        style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); margin: 5% auto; padding: 40px; border-radius: 20px; width: 90%; max-width: 900px; max-height: 80vh; overflow-y: auto; color: white; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);">
        <span onclick="closeSessionModal()"
            style="color: rgba(255,255,255,0.8); float: right; font-size: 36px; font-weight: bold; cursor: pointer; transition: all 0.3s;">&times;</span>

        <div
            style="background: rgba(255, 255, 255, 0.15); border-radius: 15px; padding: 25px; margin-bottom: 25px; backdrop-filter: blur(10px);">
            <div
                style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px;">
                <div>
                    <div id="modalPlayerName"
                        style="font-size: 32px; font-weight: bold; color: #fff; text-shadow: 0 2px 10px rgba(0,0,0,0.3);">
                        玩家姓名</div>
                    <div id="modalPlayerId" style="color: rgba(255,255,255,0.8); margin-top: 8px; font-size: 16px;">ID:
                    </div>
                </div>
                <div style="display: flex; gap: 40px;">
                    <div style="text-align: center;">
                        <div style="font-size: 14px; color: rgba(255,255,255,0.8); margin-bottom: 5px;">總積分</div>
                        <div id="modalPlayerScore" style="font-size: 28px; font-weight: bold; color: #fff;">0</div>
                    </div>
                    <div style="text-align: center;">
                        <div style="font-size: 14px; color: rgba(255,255,255,0.8); margin-bottom: 5px;">總場次</div>
                        <div id="modalPlayerSessions" style="font-size: 28px; font-weight: bold; color: #fff;">0</div>
                    </div>
                </div>
            </div>
        </div>

        <div style="background: rgba(255, 255, 255, 0.95); border-radius: 15px; overflow: hidden;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead style="background: rgba(0, 0, 0, 0.1);">
                    <tr>
                        <th style="padding: 18px; text-align: center; color: #667eea; font-weight: 600;">日期</th>
                        <th style="padding: 18px; text-align: center; color: #667eea; font-weight: 600;">賽事名稱</th>
                        <th style="padding: 18px; text-align: center; color: #667eea; font-weight: 600;">排名</th>
                        <th style="padding: 18px; text-align: center; color: #667eea; font-weight: 600;">獎金</th>
                        <th style="padding: 18px; text-align: center; color: #667eea; font-weight: 600;">積分</th>
                    </tr>
                </thead>
                <tbody id="sessionsList">
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 30px; color: #666;">載入中...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    async function showSessionModal(pokerfansId, playerName, score, sessions) {
        // 顯示彈窗
        document.getElementById('sessionModal').style.display = 'block';
        document.getElementById('modalPlayerName').textContent = playerName;
        document.getElementById('modalPlayerId').textContent = 'ID: ' + pokerfansId;
        document.getElementById('modalPlayerScore').textContent = score;
        document.getElementById('modalPlayerSessions').textContent = sessions;

        try {
            const response = await fetch(`api/get_sessions.php?pokerfans_id=${pokerfansId}`);
            const data = await response.json();

            const sessionsListBody = document.getElementById('sessionsList');

            if (data.success && data.sessions.length > 0) {
                sessionsListBody.innerHTML = data.sessions.map(session => `
                    <tr style="border-bottom: 1px solid #e0e0e0;">
                        <td style="padding: 15px; text-align: center; color: #333;">${session.date}</td>
                        <td style="padding: 15px; text-align: center; color: #333; font-weight: 500;">${session.tournament_name}</td>
                        <td style="padding: 15px; text-align: center; color: #667eea; font-weight: 600;">${session.rank_info}</td>
                        <td style="padding: 15px; text-align: center; color: #4CAF50; font-weight: 600;">${session.prize}</td>
                        <td style="padding: 15px; text-align: center; color: #ff9800; font-weight: bold; font-size: 16px;">${session.ko_score}</td>
                    </tr>
                `).join('');
            } else {
                sessionsListBody.innerHTML = '<tr><td colspan="5" style="text-align: center; padding: 20px; color: #aaa;">尚無場次記錄</td></tr>';
            }
        } catch (error) {
            document.getElementById('sessionsList').innerHTML = '<tr><td colspan="5" style="text-align: center; padding: 20px; color: #f44336;">載入失敗</td></tr>';
            console.error('Error:', error);
        }
    }

    function closeSessionModal() {
        document.getElementById('sessionModal').style.display = 'none';
    }

    // 點擊彈窗外部關閉
    window.onclick = function (event) {
        const modal = document.getElementById('sessionModal');
        if (event.target == modal) {
            closeSessionModal();
        }
    }
</script>