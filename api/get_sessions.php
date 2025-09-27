<?php
// api/get_sessions.php - 取得玩家場次資料 API
header('Content-Type: application/json; charset=utf-8');
require_once '../config/database.php';

try {
    $pokerfansId = $_GET['pokerfans_id'] ?? '';

    if (empty($pokerfansId)) {
        throw new Exception('缺少 Pokerfans ID');
    }

    $player = getPlayerById($pokerfansId);

    if (!$player) {
        throw new Exception('找不到該玩家');
    }

    $sessions = getPlayerSessions($pokerfansId);

    echo json_encode([
        'success' => true,
        'player' => [
            'name' => $player['player_name'],
            'pokerfans_id' => $player['pokerfans_id'],
            'score' => $player['score'],
            'total_session' => $player['total_session']
        ],
        'sessions' => $sessions
    ], JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
?>