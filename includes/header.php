<?php
// includes/header.php - 頁面頭部和 CSS（全新風格版本）
$clubName = "學生聯盟積分排行榜";
?>
<!DOCTYPE html>
<html lang="zh-TW">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $clubName; ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Microsoft JhengHei', 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #5B2C83 0%, #3B1A5C 100%);
            min-height: 100vh;
            color: #fff;
            position: relative;
        }

        /* 添加左上角的漸層光暈效果 */
        body::before {
            content: '';
            position: fixed;
            top: -200px;
            left: -200px;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(255, 77, 109, 0.4) 0%, rgba(237, 33, 124, 0.3) 30%, transparent 70%);
            pointer-events: none;
            z-index: 0;
        }

        body::after {
            content: '';
            position: fixed;
            top: -150px;
            left: -150px;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(255, 149, 0, 0.25) 0%, transparent 60%);
            pointer-events: none;
            z-index: 0;
        }

        .header-container {
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(10px);
            padding: 30px 20px;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4);
            position: relative;
            z-index: 1;
        }

        .title-wrapper {
            display: flex;
            flex-direction: row;
            /* 確保是水平排列 */
            align-items: center;
            justify-content: center;
            gap: 40px;
            max-width: 1000px;
            margin: 0 auto;
        }

        .title-logo {
            height: 150px;
            /* 增加標誌大小 */
            width: auto;
            object-fit: contain;
            flex-shrink: 0;
            /* 防止標誌被壓縮 */
        }

        .title {
            font-size: 30px;
            font-weight: 900;
            color: #ffffff;
            letter-spacing: 3px;
            margin: 0;
            text-align: center;
            white-space: nowrap;
        }

        /* 管理員登入連結 */
        .admin-link {
            position: absolute;
            top: 20px;
            right: 20px;
            padding: 10px 20px;
            background-color: rgba(255, 255, 255, 0.2);
            color: #fff;
            text-decoration: none;
            font-size: 18px;
            border-radius: 8px;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .admin-link:hover {
            background-color: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
        }

        /* 按鈕容器 */
        .button-container {
            display: flex;
            justify-content: center;
            gap: 20px;
            padding: 30px 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        /* 主要導航按鈕樣式 */
        .nav-button {
            padding: 15px 40px;
            border: none;
            border-radius: 12px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            min-width: 150px;
            text-align: center;
            background: rgba(255, 255, 255, 0.95);
            color: #5B2C83;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            position: relative;
            z-index: 1;
        }

        .nav-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
            background: #ffffff;
        }

        /* 表單相關樣式 */
        .form-container {
            max-width: 600px;
            margin: 30px auto;
            padding: 40px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
        }

        .form-title {
            text-align: center;
            margin-bottom: 30px;
            font-size: 28px;
            font-weight: bold;
            color: #667eea;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
            font-size: 16px;
        }

        .form-input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 16px;
            font-family: 'Microsoft JhengHei', Arial, sans-serif;
            outline: none;
            transition: all 0.3s ease;
            box-sizing: border-box;
            background: #fff;
        }

        .form-input:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .submit-button {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .submit-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }

        .back-button {
            display: inline-block;
            margin: 20px auto;
            padding: 12px 30px;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-size: 16px;
            text-align: center;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }

        .back-button:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
        }

        .back-container {
            text-align: center;
        }

        /* 結果顯示樣式 */
        .result-container {
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            font-weight: bold;
            backdrop-filter: blur(10px);
        }

        .result-success {
            background-color: rgba(76, 175, 80, 0.9);
            color: white;
            box-shadow: 0 4px 15px rgba(76, 175, 80, 0.3);
        }

        .result-error {
            background-color: rgba(244, 67, 54, 0.9);
            color: white;
            box-shadow: 0 4px 15px rgba(244, 67, 54, 0.3);
        }

        /* 響應式設計 */
        @media (max-width: 768px) {
            .header-container {
                padding: 20px;
            }

            .title {
                font-size: 24px;
            }

            .admin-link {
                position: static;
                margin-top: 15px;
                display: inline-block;
            }

            .button-container {
                flex-direction: column;
                align-items: center;
            }

            .nav-button {
                width: 80%;
                max-width: 300px;
            }

            .form-container {
                padding: 25px;
                margin: 20px;
            }
        }
    </style>
</head>

<!-- 標題區域 -->
<!-- <div class="header-container">
    <img src="image/LOGO.png" alt="Logo" class="title-logo">
    <h1 class="title"><?php echo $clubName; ?></h1>
    <img src="image/LOGO.png" alt="Logo" class="title-logo">
    <a href="admin/admin_login.php" class="admin-link" title="管理員登入">⚙️</a>
</div> -->

<!-- 標題區域 -->
<div class="header-container">
    <div class="title-wrapper">
        <img src="image/LOGO_new.png" alt="LOGO" class="title-logo">
        <h1 class="title"><?php echo $clubName; ?></h1>
        <img src="image/LOGO_new.png" alt="LOGO" class="title-logo">
    </div>
    <a href="admin/admin_login.php" class="admin-link" title="管理員登入">⚙️</a>
</div>