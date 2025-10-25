<?php
// config/database.php - 資料庫連接和函數（修正排名計算）

// 資料庫配置
$host = 'localhost';
$dbname = 'if0_39985488_ncku_poker_club';
$username = 'root';
$password = '';

// $host = 'sql311.infinityfree.com';
// $dbname = 'if0_39985488_ncku_poker_club';
// $username = 'if0_39985488';
// $password = 'Kuan1227';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("資料庫連接失敗: " . $e->getMessage());
}

// 測試資料庫連接
function testDatabaseConnection()
{
    global $pdo;
    try {
        $stmt = $pdo->query("SELECT 1");
        return true;
    } catch (Exception $e) {
        return false;
    }
}

// 取得所有玩家並計算排名（只按積分排序）
function getPlayerRankings($pdo, $limit = null)
{
    $sql = "SELECT 
                ROW_NUMBER() OVER (ORDER BY score DESC) as rank_position,
                id,
                player_name,
                pokerfans_id,
                score,
                total_session
            FROM players
            ORDER BY score DESC";

    if ($limit) {
        $sql .= " LIMIT " . intval($limit);
    }

    return $pdo->query($sql)->fetchAll(); // 返回陣列(二維)
}

function getAllPlayers()
{
    global $pdo;

    try {
        $rankings = getPlayerRankings($pdo);

        // 計算排名和添加排名圖標
        $rankedPlayers = [];

        foreach ($rankings as $player) {
            // $icon = getRankIcon($player);
            // $player['icon'] = $icon;
            $rankedPlayers[] = $player;
        }

        return $rankedPlayers;

    } catch (Exception $e) {
        error_log("Get all players error: " . $e->getMessage());
        throw new Exception("無法載入玩家資料: " . $e->getMessage());
    }
}

// 取得排名圖標
function getRankIcon($player)
{
    switch ($player['rank_position']) {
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

// 根據姓名搜尋玩家
function searchPlayersByNameOrId($searchQuery)
{
    global $pdo;

    try {
        $stmt = $pdo->prepare("
            SELECT 
                ROW_NUMBER() OVER (ORDER BY score DESC) as rank_position,
                id, 
                player_name, 
                pokerfans_id,
                score,
                total_session
            FROM players 
            WHERE player_name LIKE :search 
            OR pokerfans_id LIKE :search
            ORDER BY score DESC, player_name ASC
        ");
        $stmt->execute([':search' => $searchQuery]);
        $players = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // 添加排名圖標
        $rankedPlayers = [];
        foreach ($players as $player) {
            // $player['icon'] = getRankIcon($player);
            $rankedPlayers[] = $player;
        }

        return $rankedPlayers;

    } catch (Exception $e) {
        error_log("Search players error: " . $e->getMessage());
        throw new Exception("搜尋失敗: " . $e->getMessage());
    }
}

// 根據 ID 取得玩家資料
function getPlayerById($playerId)
{
    global $pdo;

    try {
        $stmt = $pdo->prepare("
            SELECT 
                id, 
                player_name, 
                pokerfans_id, 
                score, 
                total_session 
            FROM players 
            WHERE pokerfans_id = :pokerfans_id
        ");
        $stmt->execute([':pokerfans_id' => $playerId]);
        $player = $stmt->fetch(PDO::FETCH_ASSOC);

        return $player;
    } catch (Exception $e) {
        error_log("Get player by ID error: " . $e->getMessage());
        throw new Exception("查詢玩家資料失敗");
    }
}

// 調整玩家積分
function adjustPlayerScore($playerName, $adjustment)
{
    global $pdo;

    try {
        // 先查找玩家
        $findStmt = $pdo->prepare("SELECT id, player_name, score FROM players WHERE player_name = :name");
        $findStmt->execute([':name' => $playerName]);
        $player = $findStmt->fetch(PDO::FETCH_ASSOC);

        if (!$player) {
            throw new Exception("找不到玩家「{$playerName}」");
        }

        $oldScore = $player['score'];
        $newScore = $oldScore + $adjustment;

        // 更新積分
        $updateStmt = $pdo->prepare("
            UPDATE players 
            SET score = :new_score 
            WHERE id = :id
        ");

        $result = $updateStmt->execute([
            ':new_score' => $newScore,
            ':id' => $player['id']
        ]);

        if ($result) {
            return [
                'name' => $player['player_name'],
                'old_score' => $oldScore,
                'new_score' => $newScore
            ];
        }

        return false;

    } catch (Exception $e) {
        error_log("Adjust score error: " . $e->getMessage());
        throw new Exception($e->getMessage());
    }
}

// 更新玩家場次
function updatePlayerSession($playerId, $sessionIncrement = 1)
{
    global $pdo;

    try {
        $stmt = $pdo->prepare("
            UPDATE players 
            SET total_session = total_session + :increment 
            WHERE pokerfans_id = :pokerfans_id
        ");

        $result = $stmt->execute([
            ':increment' => $sessionIncrement,
            ':pokerfans_id' => $playerId
        ]);

        return $result;

    } catch (Exception $e) {
        error_log("Update player session error: " . $e->getMessage());
        throw new Exception("更新場次失敗");
    }
}


// // 根據 Pokerfans ID 取得玩家資料
// function getPlayerByPokerfansId($pokerfansId)
// {
//     global $pdo;

//     try {
//         $stmt = $pdo->prepare("
//             SELECT 
//                 ROW_NUMBER() OVER (ORDER BY score DESC) as rank_position,
//                 id,
//                 player_name,
//                 pokerfans_id,
//                 score,
//                 total_session
//             FROM (
//                 SELECT * FROM players
//             ) ranked_players
//             WHERE pokerfans_id = :pokerfans_id
//         ");
//         $stmt->execute([':pokerfans_id' => $pokerfansId]);
//         $player = $stmt->fetch(PDO::FETCH_ASSOC);

//         // if ($player) {
//         //     $player['icon'] = getRankIcon($player);
//         // }

//         return $player;
//     } catch (Exception $e) {
//         error_log("Get player by Pokerfans ID error: " . $e->getMessage());
//         throw new Exception("查詢玩家資料失敗");
//     }
// }

// 新增玩家
function addPlayer($playerName, $pokerfansId, $score = 0.00, $totalSession = 0)
{
    global $pdo;

    try {
        $stmt = $pdo->prepare("
            INSERT INTO players (player_name, pokerfans_id, score, total_session) 
            VALUES (:player_name, :pokerfans_id, :score, :total_session)
        ");

        $result = $stmt->execute([
            ':player_name' => $playerName,
            ':pokerfans_id' => $pokerfansId,
            ':score' => $score,
            ':total_session' => $totalSession
        ]);

        if ($result) {
            return $pdo->lastInsertId(); // 回傳新增玩家的 id
        }

        return false;

    } catch (Exception $e) {
        error_log("Add player error: " . $e->getMessage());
        throw new Exception("新增玩家失敗: " . $e->getMessage());
    }
}

// 刪除玩家
function deletePlayer($playerId)
{
    global $pdo;

    try {
        $stmt = $pdo->prepare("DELETE FROM players WHERE pokerfans_id = :pokerfans_id");
        $result = $stmt->execute([':pokerfans_id' => $playerId]);
        return $result && $stmt->rowCount() > 0;
    } catch (Exception $e) {
        error_log("Delete player error: " . $e->getMessage());
        throw new Exception("刪除玩家失敗");
    }
}


// 創建資料表（如果不存在）
function createTablesIfNotExists()
{
    global $pdo;

    try {
        $sql = "
        CREATE TABLE IF NOT EXISTS players (
            id INT AUTO_INCREMENT PRIMARY KEY,
            player_name VARCHAR(100) NOT NULL COMMENT '玩家姓名',
            pokerfans_id VARCHAR(50) UNIQUE NOT NULL COMMENT 'Pokerfans ID',
            score DECIMAL(10,2) DEFAULT 0.00 COMMENT '積分',
            total_session INT DEFAULT 0 COMMENT '場次',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT '建立時間',
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新時間'
        ) ENGINE=InnoDB COMMENT='玩家資料表';
        ";

        $pdo->exec($sql);
        return true;
    } catch (Exception $e) {
        error_log("Create tables error: " . $e->getMessage());
        return false;
    }
}

// 初始化資料庫
// createTablesIfNotExists();

// $searchResults = searchPlayersByName('王小明');
// echo $searchResults[0]['player_name'] . " - " . $searchResults[0]['score'] . " - Rank: " . $searchResults[0]['rank_position'] . "<br>";
// $player_score = adjustPlayerScore('王小明', 50); // 測試調整積分
// $player_score = adjustPlayerScore('李四', 500); // 測試調整積分
// $player_id = getPlayerById("342127");
// echo $player_id['player_name'] . " - " . $player_id['score'];
// addPlayer('張三', '342129', 350.00, 2); // 測試新增玩家
// deletePlayer("342127");
// updatePlayerSession("342128", 5); // 測試更新場次

// $ranking = getAllPlayers();
// foreach ($ranking as $rankings) {
//     echo $rankings['player_name'] . " - " . $rankings['pokerfans_id'] . " - " . $rankings['score'] . " - " . $rankings['total_session'] . " - Rank: " . $rankings['rank_position'] . "<br>";
// }


// ============ 新增場次相關函數 ============

/**
 * 取得玩家所有場次記錄
 */
function getPlayerSessions($pokerfansId)
{
    global $pdo;

    try {
        $stmt = $pdo->prepare("
            SELECT 
                id,
                DATE_FORMAT(session_date, '%m/%d') as date,
                tournament_name,
                rank_info,
                CONCAT('$', FORMAT(prize_money, 0)) as prize,
                prize_money,
                ko_score
            FROM game_sessions
            WHERE pokerfans_id = :pokerfans_id
            ORDER BY session_date DESC, id DESC
        ");

        $stmt->execute([':pokerfans_id' => $pokerfansId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);

    } catch (Exception $e) {
        error_log("Get player sessions error: " . $e->getMessage());
        throw new Exception("無法載入場次資料");
    }
}

/**
 * 新增場次記錄
 */
function addGameSession($playerId, $pokerfansId, $sessionDate, $tournamentName, $rankInfo, $prizeMoney, $koScore)
{
    global $pdo;

    try {
        $stmt = $pdo->prepare("
            INSERT INTO game_sessions 
            (player_id, pokerfans_id, session_date, tournament_name, rank_info, prize_money, ko_score) 
            VALUES (:player_id, :pokerfans_id, :session_date, :tournament_name, :rank_info, :prize_money, :ko_score)
        ");

        $result = $stmt->execute([
            ':player_id' => $playerId,
            ':pokerfans_id' => $pokerfansId,
            ':session_date' => $sessionDate,
            ':tournament_name' => $tournamentName,
            ':rank_info' => $rankInfo,
            ':prize_money' => $prizeMoney,
            ':ko_score' => $koScore
        ]);

        if ($result) {
            $sessionId = $pdo->lastInsertId();

            // 更新玩家統計
            try {
                updatePlayerStatsFromSessions($pokerfansId);
            } catch (Exception $e) {
                error_log("Update stats error: " . $e->getMessage());
            }

            return $sessionId;
        }

        return false;

    } catch (Exception $e) {
        error_log("Add game session error: " . $e->getMessage());
        return false; // 返回 false 而不是拋出異常
    }
}

/**
 * 從場次記錄更新玩家統計資料
 */
function updatePlayerStatsFromSessions($pokerfansId)
{
    global $pdo;

    try {
        // 計算總積分和場次
        $stmt = $pdo->prepare("
            SELECT 
                COUNT(*) as total_sessions,
                COALESCE(SUM(ko_score), 0) as total_score
            FROM game_sessions
            WHERE pokerfans_id = :pokerfans_id
        ");

        $stmt->execute([':pokerfans_id' => $pokerfansId]);
        $stats = $stmt->fetch(PDO::FETCH_ASSOC);

        // 更新玩家資料
        $updateStmt = $pdo->prepare("
            UPDATE players 
            SET score = :score, 
                total_session = :total_session
            WHERE pokerfans_id = :pokerfans_id
        ");

        return $updateStmt->execute([
            ':score' => $stats['total_score'],
            ':total_session' => $stats['total_sessions'],
            ':pokerfans_id' => $pokerfansId
        ]);

    } catch (Exception $e) {
        error_log("Update player stats error: " . $e->getMessage());
        throw new Exception("更新統計資料失敗");
    }
}

/**
 * 刪除場次記錄
 */
function deleteGameSession($sessionId)
{
    global $pdo;

    try {
        // 先取得 pokerfans_id
        $stmt = $pdo->prepare("SELECT pokerfans_id FROM game_sessions WHERE id = :id");
        $stmt->execute([':id' => $sessionId]);
        $session = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($session) {
            // 刪除場次
            $deleteStmt = $pdo->prepare("DELETE FROM game_sessions WHERE id = :id");
            $result = $deleteStmt->execute([':id' => $sessionId]);

            if ($result) {
                // 更新玩家統計
                updatePlayerStatsFromSessions($session['pokerfans_id']);
                return true;
            }
        }

        return false;

    } catch (Exception $e) {
        error_log("Delete game session error: " . $e->getMessage());
        throw new Exception("刪除場次失敗");
    }
}
?>