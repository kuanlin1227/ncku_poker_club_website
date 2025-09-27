<?php
// handlers/score_handler.php - 處理積分調整邏輯

$scoreResult = "";

if (isset($_POST['adjustScore'])) {
    $playerName = trim(htmlspecialchars($_POST['playerName']));
    $scoreAdjustment = floatval($_POST['scoreAdjustment']);

    // 記錄日誌
    error_log("Score adjustment request: Player={$playerName}, Adjustment={$scoreAdjustment}");

    // 驗證輸入
    if (empty($playerName)) {
        $scoreResult = "❌ 請輸入玩家姓名！";
    } elseif (!isset($_POST['scoreAdjustment']) || $_POST['scoreAdjustment'] === '') {
        $scoreResult = "❌ 請輸入積分調整值！";
    } elseif ($scoreAdjustment == 0) {
        $scoreResult = "❌ 積分調整值不能為 0！";
    } elseif (abs($scoreAdjustment) > 10000) {
        $scoreResult = "❌ 積分調整值不能超過 ±10000！";
    } elseif (strlen($playerName) > 100) {
        $scoreResult = "❌ 玩家姓名長度不能超過 100 個字元！";
    } else {
        try {
            // 執行積分調整
            $result = adjustPlayerScore($playerName, $scoreAdjustment);

            if ($result) {
                $adjustmentText = $scoreAdjustment >= 0 ? "+{$scoreAdjustment}" : $scoreAdjustment;
                $scoreResult = "✅ 成功調整 {$result['name']} 的積分：{$adjustmentText}（{$result['old_score']} → {$result['new_score']}）";

                // 記錄成功日誌
                error_log("Score adjustment successful: {$result['name']} from {$result['old_score']} to {$result['new_score']}");

                // 清空表單以避免重複提交
                $_POST = [];
            } else {
                $scoreResult = "❌ 積分調整失敗，請稍後再試。";
                error_log("Score adjustment failed: Unknown error");
            }
        } catch (Exception $e) {
            $scoreResult = "❌ " . $e->getMessage();
            error_log("Score adjustment error: " . $e->getMessage());
        }
    }
}

// 處理頁面重新載入後的清理工作
if (isset($_GET['score_updated']) && $_GET['score_updated'] == '1') {
    $scoreResult = "✅ 積分調整成功！排行榜已更新。";
}
?>