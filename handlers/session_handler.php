<?php
// handlers/session_handler.php - 處理場次相關邏輯（修正版）

$sessionResult = "";

// 處理新增場次
if (isset($_POST['addSession'])) {
    $pokerfansId = trim($_POST['pokerfansId'] ?? '');
    $playerId = intval($_POST['playerId'] ?? 0);
    $sessionDate = $_POST['sessionDate'] ?? '';
    $tournamentName = trim($_POST['tournamentName'] ?? '');
    $rankInfo = trim($_POST['rankInfo'] ?? '');
    $prizeMoney = floatval($_POST['prizeMoney'] ?? 0);
    $koScore = floatval($_POST['koScore'] ?? 0);

    // 驗證輸入
    if (empty($pokerfansId)) {
        $sessionResult = "❌ 請輸入 Pokerfans ID！";
    } elseif (empty($playerId)) {
        $sessionResult = "❌ 請先驗證玩家！";
    } elseif (empty($sessionDate)) {
        $sessionResult = "❌ 請選擇場次日期！";
    } elseif (empty($tournamentName)) {
        $sessionResult = "❌ 請輸入賽事名稱！";
    } elseif (empty($rankInfo)) {
        $sessionResult = "❌ 請輸入排名資訊！";
    } else {
        try {
            // 再次驗證玩家是否存在
            $player = getPlayerById($pokerfansId);

            if (!$player) {
                $sessionResult = "❌ 找不到該 Pokerfans ID 的玩家！";
            } else {
                // 新增場次
                $result = addGameSession(
                    $playerId,
                    $pokerfansId,
                    $sessionDate,
                    $tournamentName,
                    $rankInfo,
                    $prizeMoney,
                    $koScore
                );

                if ($result) {
                    $sessionResult = "✅ 成功新增場次記錄！玩家：{$player['player_name']}，積分：{$koScore}";

                    // 清空 POST 資料以重置表單
                    $_POST = [];

                    // 重新導向以避免重複提交
                    header("Location: ?action=session&success=1");
                    exit;
                } else {
                    $sessionResult = "❌ 新增場次失敗，請稍後再試。";
                }
            }
        } catch (Exception $e) {
            $sessionResult = "❌ " . $e->getMessage();
            error_log("Add session error: " . $e->getMessage());
        }
    }
}

// 顯示成功訊息（從重新導向返回時）
if (isset($_GET['success']) && $_GET['success'] == '1') {
    $sessionResult = "✅ 場次新增成功！";
}
?>