<?php
// index.php - 修改後的前台（移除所有刪除功能）
session_start();

// 引入設定檔案
require_once 'config/database.php';

// 檢查資料庫連接
if (!testDatabaseConnection()) {
    die("資料庫連接失敗");
}

// 只保留搜尋處理邏輯（移除刪除相關的引入）
require_once 'handlers/search_handler.php';

// 頁面狀態控制變數
$showTable = true; // 前台只顯示表格

// 引入頁面頭部
include 'includes/header.php';
?>

<body>
    <!-- 前台標題 -->
    <!-- <div class="header-container">
        <div class="left-logo">
            <img src="poker-club-logo.png" alt="競技撲克社標誌">
        </div>
        <h1 class="title">學生聯盟積分排行榜</h1>
        <div class="right-logo">
            <img src="ncku-logo.png" alt="成功大學標誌">
        </div>
    </div> -->

    <!-- 前台導航（移除管理員登入按鈕） -->
    <!-- <div class="button-container">
        <a href="index.php" class="nav-button button-left">
            📊 排行榜
        </a>
        <a href="index.php" class="nav-button button-right">
            🔍 搜尋玩家
        </a>
    </div> -->

    <!-- 排行榜表格（已移除刪除功能） -->
    <?php include 'components/ranking_table_frontend.php'; ?>

    <!-- 頁尾 -->
    <?php include 'includes/footer.php'; ?>
</body>

</html>