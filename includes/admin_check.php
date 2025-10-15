<?php
// includes/admin_check.php - 管理員權限檢查
function requireAdmin()
{
    session_start();

    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        header('Location: admin/admin_login.php');
        exit;
    }
}

function isAdmin()
{
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }

    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}
?>