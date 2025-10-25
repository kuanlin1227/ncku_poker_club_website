<?php
// admin/admin_panel.php - 後台管理面板（修正版）
session_start();

// 檢查管理員登入狀態
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin/admin_login.php');
    exit;
}

// 引入必要檔案
require_once '../config/database.php';
require_once '../handlers/session_handler.php';

// 處理登出
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin_login.php');
    exit;
}

// 檢查資料庫連接
if (!testDatabaseConnection()) {
    die("資料庫連接失敗");
}

// 處理刪除操作
if (isset($_GET['delete'])) {
    $deleteId = $_GET['delete'];
    try {
        if (deletePlayer($deleteId)) {
            $message = "玩家刪除成功！";
            $messageType = "success";
        } else {
            $message = "刪除失敗！";
            $messageType = "error";
        }
    } catch (Exception $e) {
        $message = "刪除失敗：" . $e->getMessage();
        $messageType = "error";
    }
}

// 處理玩家編輯
if (isset($_POST['update_player'])) {
    try {
        $playerId = intval($_POST['player_id']);
        $playerName = trim($_POST['player_name']);
        $pokerfansId = trim($_POST['pokerfans_id']);
        $score = floatval($_POST['score']);

        if (empty($playerName) || empty($pokerfansId)) {
            throw new Exception("姓名和 Pokerfans ID 不能為空");
        }

        $stmt = $pdo->prepare("
            UPDATE players 
            SET player_name = :name, 
                pokerfans_id = :pokerfans_id, 
                score = :score 
            WHERE id = :id
        ");

        $result = $stmt->execute([
            ':name' => $playerName,
            ':pokerfans_id' => $pokerfansId,
            ':score' => $score,
            ':id' => $playerId
        ]);

        if ($result) {
            $message = "玩家資料更新成功！";
            $messageType = "success";
        } else {
            $message = "更新失敗！";
            $messageType = "error";
        }
    } catch (Exception $e) {
        $message = "更新失敗：" . $e->getMessage();
        $messageType = "error";
    }
}

$currentAction = $_GET['action'] ?? 'dashboard';
?>

<!DOCTYPE html>
<html lang="zh-TW">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>後台管理 - 學生撲克社積分排行榜</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Microsoft JhengHei', Arial, sans-serif;
            background-color: #f5f7fa;
            min-height: 100vh;
        }

        .admin-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .admin-header-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .admin-title {
            font-size: 24px;
            font-weight: bold;
        }

        .admin-user {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logout-btn {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            transition: background 0.3s ease;
        }

        .logout-btn:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .admin-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 30px 20px;
        }

        .admin-nav {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .nav-btn {
            padding: 12px 24px;
            background: white;
            color: #333;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            border: 2px solid transparent;
        }

        .nav-btn:hover,
        .nav-btn.active {
            background: #4CAF50;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .admin-content {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            min-height: 500px;
        }

        /* 管理表格樣式 */
        .manage-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .manage-table th,
        .manage-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .manage-table th {
            background-color: #f8f9fa;
            font-weight: bold;
        }

        .manage-table tr:hover {
            background-color: #f8f9fa;
        }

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

        .edit-btn {
            background-color: #2196F3;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            margin-right: 5px;
        }

        .edit-btn:hover {
            background-color: #1976D2;
            transform: translateY(-1px);
        }

        /* 統計卡片樣式 */
        .dashboard-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
        }

        .stat-number {
            font-size: 36px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 16px;
            opacity: 0.9;
        }

        /* 表單樣式 */
        .form-container {
            max-width: 600px;
            margin: 0 auto;
            background: #f8f9fa;
            padding: 30px;
            border-radius: 15px;
        }

        .form-title {
            text-align: center;
            margin-bottom: 30px;
            font-size: 24px;
            font-weight: bold;
            color: #333;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
            font-size: 16px;
        }

        .form-input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s ease;
            box-sizing: border-box;
        }

        .form-input:focus {
            border-color: #4CAF50;
            outline: none;
        }

        .submit-button {
            width: 100%;
            padding: 15px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .submit-button:hover {
            background-color: #45a049;
            transform: translateY(-1px);
        }

        .result-container {
            margin: 20px auto;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            font-weight: bold;
            max-width: 600px;
        }

        .result-success {
            background-color: #e8f5e8;
            color: #2e7d32;
            border-left: 4px solid #4CAF50;
        }

        .result-error {
            background-color: #ffeaea;
            color: #c62828;
            border-left: 4px solid #f44336;
        }

        /* 編輯模式樣式 */
        .edit-mode-input {
            padding: 8px;
            border: 2px solid #2196F3;
            border-radius: 4px;
            font-size: 14px;
            width: 100%;
        }

        .edit-actions {
            display: flex;
            gap: 5px;
        }

        .save-btn {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .save-btn:hover {
            background-color: #45a049;
        }

        .cancel-btn {
            background-color: #666;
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

        .cancel-btn:hover {
            background-color: #555;
        }

        @media (max-width: 768px) {
            .admin-header-content {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }

            .admin-nav {
                justify-content: center;
            }

            .nav-btn {
                flex: 1;
                text-align: center;
            }
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 20px;
        }

        .verify-button {
            background-color: #2196F3;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s;
        }

        .verify-button:hover {
            background-color: #1976D2;
        }

        .player-info-box {
            background-color: #e8f5e8;
            color: #2e7d32;
            padding: 15px;
            border-radius: 8px;
            margin-top: 10px;
            display: none;
        }

        .player-info-box.show {
            display: block;
        }

        .player-info-box.error {
            background-color: #ffeaea;
            color: #c62828;
        }
    </style>
</head>

<script>
    async function verifyPlayer() {
        const pokerfansId = document.getElementById('pokerfansId').value;
        const infoBox = document.getElementById('playerInfoBox');
        const playerIdInput = document.getElementById('playerId');

        if (!pokerfansId) {
            showPlayerInfo('請輸入 Pokerfans ID', true);
            return;
        }

        try {
            const response = await fetch(`../api/get_player.php?pokerfans_id=${pokerfansId}`);
            const data = await response.json();

            if (data.success) {
                playerIdInput.value = data.player.id;
                showPlayerInfo(`✓ ${data.player.player_name} (積分: ${data.player.score})`, false);
            } else {
                playerIdInput.value = '';
                showPlayerInfo(data.message, true);
            }
        } catch (error) {
            showPlayerInfo('驗證失敗，請稍後再試', true);
        }
    }

    function showPlayerInfo(message, isError) {
        const infoBox = document.getElementById('playerInfoBox');
        infoBox.textContent = message;
        infoBox.className = 'player-info-box show' + (isError ? ' error' : '');
    }
</script>

<body>
    <!-- 後台標題列 -->
    <div class="admin-header">
        <div class="admin-header-content">
            <div class="admin-title">後台管理系統</div>
            <div class="admin-user">
                <span>管理員: <?php echo htmlspecialchars($_SESSION['admin_username'] ?? 'Admin'); ?></span>
                <a href="?logout=1" class="logout-btn">登出</a>
            </div>
        </div>
    </div>

    <div class="admin-container">
        <!-- 導航選單 -->
        <div class="admin-nav">
            <a href="?action=dashboard" class="nav-btn <?php echo $currentAction === 'dashboard' ? 'active' : ''; ?>">
                總覽
            </a>
            <a href="?action=add" class="nav-btn <?php echo $currentAction === 'add' ? 'active' : ''; ?>">
                新增玩家
            </a>
            <a href="?action=manage" class="nav-btn <?php echo $currentAction === 'manage' ? 'active' : ''; ?>">
                玩家管理
            </a>
            <a href="?action=session" class="nav-btn <?php echo $currentAction === 'session' ? 'active' : ''; ?>">
                新增場次
            </a>
            <a href="../index.php" class="nav-btn">
                前台網站
            </a>
        </div>

        <!-- 主要內容 -->
        <div class="admin-content">
            <?php if (isset($message)): ?>
                <div class="result-container result-<?php echo $messageType; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <?php if ($currentAction === 'dashboard'): ?>
                <!-- 儀表板 -->
                <h2>系統總覽</h2>

                <?php
                try {
                    $players = getAllPlayers();
                    $playerCount = count($players);
                    $totalScore = 0;
                    $totalSessions = 0;

                    foreach ($players as $player) {
                        $totalScore += $player['score'];
                        $totalSessions += $player['total_session'];
                    }

                    $avgScore = $playerCount > 0 ? round($totalScore / $playerCount, 2) : 0;
                    $topPlayer = $playerCount > 0 ? $players[0] : null;
                } catch (Exception $e) {
                    $playerCount = 0;
                    $totalScore = 0;
                    $avgScore = 0;
                    $topPlayer = null;
                    $totalSessions = 0;
                }
                ?>

                <div class="dashboard-stats">
                    <div class="stat-card">
                        <div class="stat-number"><?php echo $playerCount; ?></div>
                        <div class="stat-label">總玩家數</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number"><?php echo $avgScore; ?></div>
                        <div class="stat-label">平均積分</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number"><?php echo $topPlayer ? $topPlayer['score'] : '0'; ?></div>
                        <div class="stat-label">最高積分</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number"><?php echo $totalSessions; ?></div>
                        <div class="stat-label">總場次</div>
                    </div>
                </div>

                <h3>前五名排行榜</h3>
                <?php if ($playerCount > 0): ?>
                    <table style="width: 100%; border-collapse: collapse; margin-top: 15px;">
                        <thead>
                            <tr style="background: #f8f9fa;">
                                <th style="padding: 12px; border: 1px solid #ddd;">名次</th>
                                <th style="padding: 12px; border: 1px solid #ddd;">姓名</th>
                                <th style="padding: 12px; border: 1px solid #ddd;">Pokerfans ID</th>
                                <th style="padding: 12px; border: 1px solid #ddd;">積分</th>
                                <th style="padding: 12px; border: 1px solid #ddd;">場次</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_slice($players, 0, 5) as $player): ?>
                                <tr>
                                    <td style="padding: 10px; border: 1px solid #ddd; text-align: center;">
                                        <?php
                                        switch ($player['rank_position']) {
                                            case 1:
                                                echo '🥇';
                                                break;
                                            case 2:
                                                echo '🥈';
                                                break;
                                            case 3:
                                                echo '🥉';
                                                break;
                                            default:
                                                echo '';
                                        }
                                        ?>
                                        <?php echo $player['rank_position']; ?>
                                    </td>
                                    <td style="padding: 10px; border: 1px solid #ddd;">
                                        <?php echo htmlspecialchars($player['player_name']); ?>
                                    </td>
                                    <td style="padding: 10px; border: 1px solid #ddd;">
                                        <?php echo htmlspecialchars($player['pokerfans_id']); ?>
                                    </td>
                                    <td style="padding: 10px; border: 1px solid #ddd; text-align: center;">
                                        <?php echo number_format($player['score'], 2); ?>
                                    </td>
                                    <td style="padding: 10px; border: 1px solid #ddd; text-align: center;">
                                        <?php echo $player['total_session']; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="text-align: center; color: #666; margin-top: 20px;">目前沒有玩家資料</p>
                <?php endif; ?>

            <?php elseif ($currentAction === 'add'): ?>
                <!-- 新增玩家表單 -->
                <div class="form-container">
                    <h2 class="form-title">新增玩家</h2>

                    <?php
                    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_player'])) {
                        try {
                            $playerName = trim($_POST['player_name']);
                            $pokerfansId = trim($_POST['pokerfans_id']);
                            $score = floatval($_POST['score']);
                            $totalSession = intval($_POST['total_session']);

                            if (empty($playerName) || empty($pokerfansId)) {
                                throw new Exception("姓名和 Pokerfans ID 不能為空");
                            }

                            $newPlayerId = addPlayer($playerName, $pokerfansId, $score, $totalSession);

                            if ($newPlayerId) {
                                echo "<div class='result-container result-success'>玩家新增成功！ID: {$newPlayerId}</div>";
                            } else {
                                echo "<div class='result-container result-error'>新增失敗！</div>";
                            }
                        } catch (Exception $e) {
                            echo "<div class='result-container result-error'>新增失敗：" . htmlspecialchars($e->getMessage()) . "</div>";
                        }
                    }
                    ?>

                    <form method="POST">
                        <div class="form-group">
                            <label class="form-label">玩家姓名</label>
                            <input type="text" name="player_name" class="form-input" required placeholder="請輸入玩家姓名">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Pokerfans ID</label>
                            <input type="text" name="pokerfans_id" class="form-input" required
                                placeholder="請輸入 Pokerfans ID">
                        </div>

                        <div class="form-group">
                            <label class="form-label">初始積分</label>
                            <input type="number" step="0.01" name="score" class="form-input" value="0.00"
                                placeholder="0.00">
                        </div>

                        <div class="form-group">
                            <label class="form-label">初始場次</label>
                            <input type="number" name="total_session" class="form-input" value="0" placeholder="0">
                        </div>

                        <button type="submit" name="add_player" class="submit-button">
                            新增玩家
                        </button>
                    </form>
                </div>

            <?php elseif ($currentAction === 'manage'): ?>
                <!-- 玩家管理頁面 -->
                <h2>玩家管理</h2>
                <p style="color: #666; margin-bottom: 20px;">在此頁面可以編輯或刪除玩家資料。請謹慎操作，刪除後無法復原。</p>

                <?php
                // 處理搜尋
                $searchQuery = isset($_GET['search']) ? trim($_GET['search']) : '';

                // 取得要編輯的玩家ID
                $editPlayerId = isset($_GET['edit']) ? intval($_GET['edit']) : 0;

                try {
                    if (!empty($searchQuery)) {
                        $managePlayers = searchPlayersByNameOrId('%' . $searchQuery . '%');
                    } else {
                        $managePlayers = getAllPlayers();
                    }
                } catch (Exception $e) {
                    $managePlayers = [];
                    echo "<div class='result-container result-error'>載入玩家資料失敗：" . htmlspecialchars($e->getMessage()) . "</div>";
                }
                ?>

                <!-- 搜尋框 -->
                <div style="margin-bottom: 20px;">
                    <form method="GET" style="display: flex; gap: 10px; align-items: center;">
                        <input type="hidden" name="action" value="manage">
                        <input type="text" name="search" placeholder="搜尋玩家姓名或ID..."
                            value="<?php echo htmlspecialchars($searchQuery); ?>"
                            style="flex: 1; padding: 10px; border: 2px solid #e0e0e0; border-radius: 8px;">
                        <button type="submit"
                            style="padding: 10px 20px; background: #4CAF50; color: white; border: none; border-radius: 8px; cursor: pointer;">
                            搜尋
                        </button>
                        <?php if (!empty($searchQuery)): ?>
                            <a href="?action=manage"
                                style="padding: 10px 15px; background: #666; color: white; text-decoration: none; border-radius: 8px;">
                                清除
                            </a>
                        <?php endif; ?>
                    </form>
                </div>

                <?php if (!empty($searchQuery)): ?>
                    <div style="background: #e8f5e8; color: #2e7d32; padding: 10px; border-radius: 8px; margin-bottom: 20px;">
                        搜尋「<?php echo htmlspecialchars($searchQuery); ?>」找到 <?php echo count($managePlayers); ?> 筆結果
                    </div>
                <?php endif; ?>

                <!-- 玩家列表 -->
                <?php if (count($managePlayers) > 0): ?>
                    <table class="manage-table">
                        <thead>
                            <tr>
                                <th>名次</th>
                                <th>姓名</th>
                                <th>Pokerfans ID</th>
                                <th>積分</th>
                                <th>場次</th>
                                <th>操作</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($managePlayers as $player): ?>
                                <?php if ($editPlayerId === $player['id']): ?>
                                    <!-- 編輯模式 -->
                                    <tr style="background-color: #e3f2fd;">
                                        <td>
                                            <?php
                                            switch ($player['rank_position']) {
                                                case 1:
                                                    echo '🥇';
                                                    break;
                                                case 2:
                                                    echo '🥈';
                                                    break;
                                                case 3:
                                                    echo '🥉';
                                                    break;
                                                default:
                                                    echo '';
                                            }
                                            ?>
                                            <?php echo $player['rank_position']; ?>
                                        </td>
                                        <td colspan="5">
                                            <form method="POST"
                                                action="?action=manage<?php echo !empty($searchQuery) ? '&search=' . urlencode($searchQuery) : ''; ?>">
                                                <input type="hidden" name="player_id" value="<?php echo $player['id']; ?>">
                                                <div
                                                    style="display: grid; grid-template-columns: 1fr 1fr 1fr 2fr; gap: 10px; align-items: center;">
                                                    <input type="text" name="player_name" class="edit-mode-input"
                                                        value="<?php echo htmlspecialchars($player['player_name']); ?>" placeholder="姓名"
                                                        required>
                                                    <input type="text" name="pokerfans_id" class="edit-mode-input"
                                                        value="<?php echo htmlspecialchars($player['pokerfans_id']); ?>"
                                                        placeholder="Pokerfans ID" required>
                                                    <input type="number" step="0.01" name="score" class="edit-mode-input"
                                                        value="<?php echo $player['score']; ?>" placeholder="積分" required>
                                                    <div class="edit-actions">
                                                        <button type="submit" name="update_player" class="save-btn">✓ 儲存</button>
                                                        <a href="?action=manage<?php echo !empty($searchQuery) ? '&search=' . urlencode($searchQuery) : ''; ?>"
                                                            class="cancel-btn">✕ 取消</a>
                                                    </div>
                                                </div>
                                            </form>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <!-- 一般顯示模式 -->
                                    <tr>
                                        <td>
                                            <?php
                                            switch ($player['rank_position']) {
                                                case 1:
                                                    echo '🥇';
                                                    break;
                                                case 2:
                                                    echo '🥈';
                                                    break;
                                                case 3:
                                                    echo '🥉';
                                                    break;
                                                default:
                                                    echo '';
                                            }
                                            ?>
                                            <?php echo $player['rank_position']; ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($player['player_name']); ?></td>
                                        <td><?php echo htmlspecialchars($player['pokerfans_id']); ?></td>
                                        <td><?php echo number_format($player['score'], 2); ?></td>
                                        <td>
                                            <a href="?action=manage_sessions&pokerfans_id=<?php echo urlencode($player['pokerfans_id']); ?>"
                                                style="color: #2196F3; text-decoration: underline; cursor: pointer;">
                                                <?php echo $player['total_session']; ?> 場
                                            </a>
                                        </td>
                                        <td>
                                            <a href="?action=manage&edit=<?php echo $player['id']; ?><?php echo !empty($searchQuery) ? '&search=' . urlencode($searchQuery) : ''; ?>"
                                                class="edit-btn">編輯</a>
                                            <a href="?action=manage&delete=<?php echo urlencode($player['pokerfans_id']); ?><?php echo !empty($searchQuery) ? '&search=' . urlencode($searchQuery) : ''; ?>"
                                                class="delete-btn"
                                                onclick="return confirm('確定要刪除玩家「<?php echo htmlspecialchars($player['player_name']); ?>」嗎？\n\n此操作無法復原！');">
                                                刪除
                                            </a>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <div style="margin-top: 20px; text-align: center; color: #666;">
                        共 <?php echo count($managePlayers); ?> 筆資料
                    </div>
                <?php else: ?>
                    <div style="text-align: center; padding: 40px; color: #666;">
                        <?php if (!empty($searchQuery)): ?>
                            找不到符合「<?php echo htmlspecialchars($searchQuery); ?>」的玩家
                        <?php else: ?>
                            目前沒有玩家資料
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

            <?php elseif ($currentAction === 'manage_sessions'): ?>
                <?php
                // 取得玩家資訊
                $pokerfansId = $_GET['pokerfans_id'] ?? '';

                if (empty($pokerfansId)) {
                    echo "<div class='result-container result-error'>缺少玩家 ID</div>";
                    echo "<a href='?action=manage' style='display: inline-block; margin: 20px; padding: 10px 20px; background: #666; color: white; text-decoration: none; border-radius: 8px;'>返回玩家管理</a>";
                } else {
                    try {
                        $player = getPlayerById($pokerfansId);

                        if (!$player) {
                            echo "<div class='result-container result-error'>找不到該玩家</div>";
                            echo "<a href='?action=manage' style='display: inline-block; margin: 20px; padding: 10px 20px; background: #666; color: white; text-decoration: none; border-radius: 8px;'>返回玩家管理</a>";
                        } else {
                            // 處理刪除場次
                            if (isset($_GET['delete_session'])) {
                                $sessionId = intval($_GET['delete_session']);
                                try {
                                    if (deleteGameSession($sessionId)) {
                                        echo "<script>alert('場次已刪除'); window.location.href='?action=manage_sessions&pokerfans_id={$pokerfansId}';</script>";
                                    }
                                } catch (Exception $e) {
                                    echo "<div class='result-container result-error'>刪除失敗：" . htmlspecialchars($e->getMessage()) . "</div>";
                                }
                            }

                            // 處理編輯場次
                            $editSessionId = $_GET['edit'] ?? null;
                            $editingSession = null;

                            if ($editSessionId) {
                                $stmt = $pdo->prepare("SELECT * FROM game_sessions WHERE id = :id AND pokerfans_id = :pokerfans_id");
                                $stmt->execute([':id' => $editSessionId, ':pokerfans_id' => $pokerfansId]);
                                $editingSession = $stmt->fetch(PDO::FETCH_ASSOC);
                            }

                            // 處理更新場次
                            if (isset($_POST['update_session'])) {
                                $sessionId = intval($_POST['session_id']);
                                $sessionDate = $_POST['session_date'];
                                $tournamentName = trim($_POST['tournament_name']);
                                $rankInfo = trim($_POST['rank_info']);
                                $prizeMoney = floatval($_POST['prize_money']);
                                $koScore = floatval($_POST['ko_score']);

                                try {
                                    $stmt = $pdo->prepare("
                            UPDATE game_sessions 
                            SET session_date = :date, 
                                tournament_name = :tournament, 
                                rank_info = :rank, 
                                prize_money = :prize, 
                                ko_score = :ko 
                            WHERE id = :id AND pokerfans_id = :pokerfans_id
                        ");

                                    $result = $stmt->execute([
                                        ':date' => $sessionDate,
                                        ':tournament' => $tournamentName,
                                        ':rank' => $rankInfo,
                                        ':prize' => $prizeMoney,
                                        ':ko' => $koScore,
                                        ':id' => $sessionId,
                                        ':pokerfans_id' => $pokerfansId
                                    ]);

                                    if ($result) {
                                        updatePlayerStatsFromSessions($pokerfansId);
                                        echo "<script>alert('場次更新成功'); window.location.href='?action=manage_sessions&pokerfans_id={$pokerfansId}';</script>";
                                    }
                                } catch (Exception $e) {
                                    echo "<div class='result-container result-error'>更新失敗：" . htmlspecialchars($e->getMessage()) . "</div>";
                                }
                            }

                            // 取得玩家所有場次
                            $sessions = getPlayerSessions($pokerfansId);
                            ?>

                            <div style="margin-bottom: 20px;">
                                <a href="?action=manage"
                                    style="display: inline-block; padding: 10px 20px; background: #666; color: white; text-decoration: none; border-radius: 8px;">
                                    ← 返回玩家管理
                                </a>
                            </div>

                            <h2><?php echo htmlspecialchars($player['player_name']); ?> 的場次管理</h2>
                            <p style="color: #666; margin-bottom: 20px;">
                                Pokerfans ID: <?php echo htmlspecialchars($pokerfansId); ?> |
                                總積分: <?php echo $player['score']; ?> |
                                總場次: <?php echo $player['total_session']; ?>
                            </p>

                            <?php if ($editingSession): ?>
                                <!-- 編輯表單 -->
                                <div class="form-container" style="margin-bottom: 30px;">
                                    <h3 class="form-title">編輯場次</h3>
                                    <form method="POST">
                                        <input type="hidden" name="session_id" value="<?php echo $editingSession['id']; ?>">

                                        <div class="form-row">
                                            <div class="form-group">
                                                <label class="form-label">場次日期</label>
                                                <input type="date" name="session_date" class="form-input"
                                                    value="<?php echo $editingSession['session_date']; ?>" required>
                                            </div>
                                            <div class="form-group">
                                                <label class="form-label">賽事名稱</label>
                                                <input type="text" name="tournament_name" class="form-input"
                                                    value="<?php echo htmlspecialchars($editingSession['tournament_name']); ?>" required>
                                            </div>
                                        </div>

                                        <div class="form-row">
                                            <div class="form-group">
                                                <label class="form-label">排名資訊</label>
                                                <input type="text" name="rank_info" class="form-input"
                                                    value="<?php echo htmlspecialchars($editingSession['rank_info']); ?>" required>
                                            </div>
                                            <div class="form-group">
                                                <label class="form-label">獎金</label>
                                                <input type="number" step="0.01" name="prize_money" class="form-input"
                                                    value="<?php echo $editingSession['prize_money']; ?>">
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label">KO積分</label>
                                            <input type="number" step="0.01" name="ko_score" class="form-input"
                                                value="<?php echo $editingSession['ko_score']; ?>" required>
                                        </div>

                                        <button type="submit" name="update_session" class="submit-button">更新場次</button>
                                        <a href="?action=manage_sessions&pokerfans_id=<?php echo urlencode($pokerfansId); ?>"
                                            style="display: block; text-align: center; margin-top: 10px; color: #666; text-decoration: none;">取消</a>
                                    </form>
                                </div>
                            <?php endif; ?>

                            <!-- 場次列表 -->
                            <?php if (count($sessions) > 0): ?>
                                <table class="manage-table">
                                    <thead>
                                        <tr>
                                            <th>日期</th>
                                            <th>賽事名稱</th>
                                            <th>排名</th>
                                            <th>獎金</th>
                                            <th>KO積分</th>
                                            <th>操作</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($sessions as $session): ?>
                                            <tr>
                                                <td><?php echo $session['date']; ?></td>
                                                <td><?php echo htmlspecialchars($session['tournament_name']); ?></td>
                                                <td style="color: #2196F3;"><?php echo htmlspecialchars($session['rank_info']); ?></td>
                                                <td style="color: #4CAF50;"><?php echo $session['prize']; ?></td>
                                                <td style="color: #ff9800; font-weight: bold;"><?php echo $session['ko_score']; ?></td>
                                                <td>
                                                    <a href="?action=manage_sessions&pokerfans_id=<?php echo urlencode($pokerfansId); ?>&edit=<?php echo $session['id']; ?>"
                                                        style="color: #2196F3; text-decoration: none; margin-right: 10px;">編輯</a>
                                                    <a href="?action=manage_sessions&pokerfans_id=<?php echo urlencode($pokerfansId); ?>&delete_session=<?php echo $session['id']; ?>"
                                                        class="delete-btn" onclick="return confirm('確定要刪除這筆場次記錄嗎？');">刪除</a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            <?php else: ?>
                                <p style="text-align: center; color: #666; padding: 40px;">該玩家目前沒有場次記錄</p>
                            <?php endif; ?>

                        <?php } ?>
                    <?php } catch (Exception $e) {
                        echo "<div class='result-container result-error'>載入失敗：" . htmlspecialchars($e->getMessage()) . "</div>";
                    } ?>
                <?php } ?>

            <?php elseif ($currentAction === 'session'): ?>
                <?php
                $sessionResult = "";

                if (isset($_POST['addSession'])) {
                    $pokerfansId = trim($_POST['pokerfansId'] ?? '');
                    $playerId = intval($_POST['playerId'] ?? 0);

                    if (empty($pokerfansId) || empty($playerId)) {
                        $sessionResult = "❌ 請先驗證 Pokerfans ID！";
                    } else {
                        try {
                            $result = addGameSession(
                                $playerId,
                                $pokerfansId,
                                $_POST['sessionDate'],
                                trim($_POST['tournamentName']),
                                trim($_POST['rankInfo']),
                                floatval($_POST['prizeMoney'] ?? 0),
                                floatval($_POST['koScore'] ?? 0)
                            );

                            if ($result) {
                                // 新增成功，重新導向並顯示成功訊息
                                header("Location: ?action=session&success=1");
                                exit;
                            } else {
                                $sessionResult = "❌ 新增失敗，請稍後再試";
                            }
                        } catch (Exception $e) {
                            $sessionResult = "❌ 錯誤：" . $e->getMessage();
                        }
                    }
                }

                // 檢查是否有成功訊息
                if (isset($_GET['success']) && $_GET['success'] == '1') {
                    $sessionResult = "✅ 新增成功！";
                }
                ?>
                <!-- 新增場次頁面 -->
                <h2>新增場次</h2>

                <div class="form-container">
                    <h2 class="form-title">新增場次記錄</h2>

                    <?php if (!empty($sessionResult)): ?>
                        <div
                            class="result-container <?php echo strpos($sessionResult, '✅') !== false ? 'result-success' : 'result-error'; ?>">
                            <?php echo $sessionResult; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="?action=session" id="sessionForm">
                        <div class="form-group">
                            <label class="form-label">Pokerfans ID *</label>
                            <div style="display: flex; gap: 10px;">
                                <input type="text" id="pokerfansId" name="pokerfansId" class="form-input"
                                    placeholder="輸入 Pokerfans ID" required
                                    value="<?php echo isset($_POST['pokerfansId']) ? htmlspecialchars($_POST['pokerfansId']) : ''; ?>">
                                <button type="button" class="verify-button" onclick="verifyPlayer()">驗證</button>
                            </div>
                            <input type="hidden" id="playerId" name="playerId" value="">
                            <div id="playerInfoBox" class="player-info-box"></div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">場次日期 *</label>
                                <input type="date" name="sessionDate" class="form-input" required
                                    value="<?php echo isset($_POST['sessionDate']) ? $_POST['sessionDate'] : date('Y-m-d'); ?>">
                            </div>

                            <div class="form-group">
                                <label class="form-label">賽事名稱 *</label>
                                <input type="text" name="tournamentName" class="form-input" placeholder="例：3400-4" required
                                    value="<?php echo isset($_POST['tournamentName']) ? htmlspecialchars($_POST['tournamentName']) : ''; ?>">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">排名資訊 *</label>
                                <input type="text" name="rankInfo" class="form-input" placeholder="例：1/12" required
                                    value="<?php echo isset($_POST['rankInfo']) ? htmlspecialchars($_POST['rankInfo']) : ''; ?>">
                            </div>

                            <div class="form-group">
                                <label class="form-label">獎金</label>
                                <input type="number" step="0.01" name="prizeMoney" class="form-input" placeholder="0.00"
                                    value="<?php echo isset($_POST['prizeMoney']) ? $_POST['prizeMoney'] : '0'; ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">積分 *</label>
                            <input type="number" step="0.01" name="koScore" class="form-input" placeholder="0.00" required
                                value="<?php echo isset($_POST['koScore']) ? $_POST['koScore'] : '0'; ?>">
                        </div>

                        <button type="submit" name="addSession" class="submit-button">
                            提交場次記錄
                        </button>
                    </form>
                </div>

                <!-- 最近新增的場次列表 -->
                <div style="max-width: 900px; margin: 30px auto;">
                    <h3 style="text-align: center; margin-bottom: 20px;">最近新增的場次</h3>

                    <?php
                    try {
                        $stmt = $pdo->query("
                SELECT 
                    gs.id,
                    p.player_name,
                    gs.pokerfans_id,
                    DATE_FORMAT(gs.session_date, '%Y-%m-%d') as session_date,
                    gs.tournament_name,
                    gs.rank_info,
                    gs.prize_money,
                    gs.ko_score,
                    DATE_FORMAT(gs.created_at, '%Y-%m-%d %H:%i') as created_at
                FROM game_sessions gs
                JOIN players p ON gs.player_id = p.id
                ORDER BY gs.created_at DESC
                LIMIT 10
            ");
                        $recentSessions = $stmt->fetchAll(PDO::FETCH_ASSOC);

                        if (count($recentSessions) > 0): ?>
                            <table class="manage-table">
                                <thead>
                                    <tr>
                                        <th>玩家</th>
                                        <th>日期</th>
                                        <th>賽事</th>
                                        <th>排名</th>
                                        <th>獎金</th>
                                        <th>積分</th>
                                        <th>操作</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentSessions as $session): ?>
                                        <tr>
                                            <td>
                                                <strong><?php echo htmlspecialchars($session['player_name']); ?></strong><br>
                                                <small
                                                    style="color: #666;"><?php echo htmlspecialchars($session['pokerfans_id']); ?></small>
                                            </td>
                                            <td><?php echo $session['session_date']; ?></td>
                                            <td><?php echo htmlspecialchars($session['tournament_name']); ?></td>
                                            <td style="color: #2196F3;"><?php echo htmlspecialchars($session['rank_info']); ?></td>
                                            <td style="color: #4CAF50;">$<?php echo number_format($session['prize_money'], 0); ?></td>
                                            <td style="color: #ff9800; font-weight: bold;"><?php echo $session['ko_score']; ?></td>
                                            <td>
                                                <a href="?action=session&delete_session=<?php echo $session['id']; ?>"
                                                    onclick="return confirm('確定要刪除這筆場次記錄嗎？')" class="delete-btn">
                                                    刪除
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <p style="text-align: center; color: #666; padding: 20px;">目前沒有場次記錄</p>
                        <?php endif;

                    } catch (Exception $e) {
                        echo '<p style="text-align: center; color: #f44336;">載入場次記錄失敗</p>';
                    }
                    ?>
                </div>

                <?php
                // 處理刪除場次
                if (isset($_GET['delete_session'])) {
                    $sessionId = intval($_GET['delete_session']);
                    try {
                        if (deleteGameSession($sessionId)) {
                            echo '<script>alert("場次記錄已刪除"); window.location.href="?action=session";</script>';
                        } else {
                            echo '<script>alert("刪除失敗");</script>';
                        }
                    } catch (Exception $e) {
                        echo '<script>alert("刪除失敗: ' . $e->getMessage() . '");</script>';
                    }
                }
                ?>

            <?php endif; ?>
        </div>
    </div>
</body>

</html>