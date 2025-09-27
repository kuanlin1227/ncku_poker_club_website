<?php
// api/get_player.php - 取得玩家資料 API
header('Content-Type: application/json; charset=utf-8');
require_once '../config/database.php';

try {
    $pokerfansId = $_GET['pokerfans_id'] ?? '';

    if (empty($pokerfansId)) {
        throw new Exception('缺少 Pokerfans ID');
    }

    $player = getPlayerById($pokerfansId);

    if ($player) {
        echo json_encode([
            'success' => true,
            'player' => $player
        ], JSON_UNESCAPED_UNICODE);
    } else {
        throw new Exception('找不到該玩家');
    }

} catch (Exception $e) {
    http_response_code(404);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
?>