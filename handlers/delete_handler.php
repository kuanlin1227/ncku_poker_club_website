<?php
// handlers/delete_handler.php - 處理刪除玩家邏輯（修改後台版本）

$deleteResult = "";

// 處理刪除確認
if (isset($_POST['confirmDelete']) && isset($_POST['deleteId'])) {
    $playerId = intval($_POST['deleteId']);
    $currentAction = isset($_POST['currentAction']) ? $_POST['currentAction'] : 'manage';
    $returnSearch = isset($_POST['returnSearch']) ? $_POST['returnSearch'] : '';

    try {
        $result = deletePlayer($playerId);

        if ($result) {
            $deleteResult = "玩家已成功刪除！";

            // 根據來源頁面決定重導向位置
            if ($currentAction === 'manage') {
                // 後台管理頁面
                $redirectUrl = "admin_panel.php?action=manage&deleted=1";
                if (!empty($returnSearch)) {
                    $redirectUrl .= "&search=" . urlencode($returnSearch);
                }
            } else {
                // 其他頁面（前台等）
                $redirectUrl = "index.php?deleted=1";
            }

            header("Location: " . $redirectUrl);
            exit;
        } else {
            $deleteResult = "刪除失敗，請稍後再試。";
        }
    } catch (Exception $e) {
        $deleteResult = "刪除失敗：" . $e->getMessage();
    }
}

// 處理刪除請求（顯示確認對話框）
$showDeleteConfirm = false;
$playerToDelete = null;

if (isset($_GET['delete'])) {
    $playerId = intval($_GET['delete']);

    try {
        $playerToDelete = getPlayerById($playerId);
        if ($playerToDelete) {
            $showDeleteConfirm = true;
        } else {
            $deleteResult = "找不到要刪除的玩家！";
        }
    } catch (Exception $e) {
        $deleteResult = "查詢玩家資料失敗：" . $e->getMessage();
    }
}

// 檢查是否有刪除成功的訊息
if (isset($_GET['deleted']) && $_GET['deleted'] == '1') {
    $deleteResult = "玩家已成功刪除！";
}
?>