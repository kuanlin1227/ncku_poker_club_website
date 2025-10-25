<?php
// handlers/search_handler.php - 處理搜尋邏輯

$searchResult = "";
$tableSearchQuery = "";
$filteredData = [];

// 處理一般搜尋
if (isset($_POST['search']) && isset($_POST['searchQuery'])) {
    $searchQuery = htmlspecialchars($_POST['searchQuery']);
    $searchType = htmlspecialchars($_POST['searchType']);

    // 這裡可以加入更多搜尋邏輯
    $searchResult = "搜尋結果：在 {$searchType} 中找到 '{$searchQuery}' 的相關資料";
}

// 處理表格搜尋
if (isset($_GET['tableSearch']) || isset($_POST['tableSearch'])) {
    $tableSearchQuery = isset($_GET['tableSearch']) ? trim(htmlspecialchars($_GET['tableSearch'])) : trim(htmlspecialchars($_POST['tableSearch']));

    // 從資料庫搜尋
    if (!empty($tableSearchQuery)) {
        try {
            $filteredData = searchPlayersByNameOrId($tableSearchQuery);
        } catch (Exception $e) {
            error_log("Search failed: " . $e->getMessage());
            $filteredData = [];
        }
    } else {
        try {
            $filteredData = getAllPlayers();
        } catch (Exception $e) {
            error_log("Get all players failed: " . $e->getMessage());
            $filteredData = [];
        }
    }
} else {
    // 預設載入所有玩家資料
    try {
        $filteredData = getAllPlayers();
    } catch (Exception $e) {
        error_log("Get all players failed: " . $e->getMessage());
        $filteredData = [];
    }
}

// 為了向後相容，保留 $rankingData 變數
$rankingData = $filteredData;
?>