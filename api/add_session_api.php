<?php
// api/add_session_api.php - 新增場次 API
header('Content-Type: application/json; charset=utf-8');
require_once '../config/database.php';

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('僅支援 POST 請求');
    }

    $playerId = $_POST['player_id'] ?? '';
    $pokerfansId = $_POST['pokerfans_id'] ?? '';
    $sessionDate = $_POST['session_date'] ?? '';
    $tournamentName = $_POST['tournament_name'] ?? '';
    $rankInfo = $_POST['rank_info'] ?? '';
    $prizeMoney = $_POST['prize_money'] ?? 0;
    $koScore = $_POST['ko_score'] ?? 0;

    if (empty($playerId) || empty($pokerfansId) || empty($sessionDate) || empty($tournamentName) || empty($rankInfo)) {
        throw new Exception('請填寫所有必填欄位');
    }

    $sessionId = addGameSession(
        $playerId,
        $pokerfansId,
        $sessionDate,
        $tournamentName,
        $rankInfo,
        $prizeMoney,
        $koScore
    );

    if ($sessionId) {
        echo json_encode([
            'success' => true,
            'message' => '場次新增成功',
            'session_id' => $sessionId
        ], JSON_UNESCAPED_UNICODE);
    } else {
        throw new Exception('新增場次失敗');
    }

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
?>