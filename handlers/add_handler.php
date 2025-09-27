<?php
// handlers/add_handler.php - 簡化的處理新增玩家邏輯

$addResult = "";

if (isset($_POST['addPlayer'])) {
    $playerName = trim(htmlspecialchars($_POST['playerName']));
    $playerScore = floatval($_POST['playerScore']);

    // 驗證輸入
    if (empty($playerName) || empty($_POST['playerScore'])) {
        $addResult = "請填寫所有欄位！";
    } elseif ($playerScore < 0) {
        $addResult = "積分不能為負數！";
    } elseif (strlen($playerName) > 100) {
        $addResult = "姓名長度不能超過 100 個字元！";
    } else {
        try {
            // 傳遞空字串作為 pokerId 參數（函數會忽略它）
            $result = addPlayer($playerName, '', $playerScore);

            if ($result) {
                $addResult = "成功新增玩家：{$playerName} (積分: {$playerScore})";
                // 清空表單
                $_POST = [];
            } else {
                $addResult = "新增失敗，請稍後再試。";
            }
        } catch (Exception $e) {
            $addResult = "新增失敗：" . $e->getMessage();
        }
    }
}
?>