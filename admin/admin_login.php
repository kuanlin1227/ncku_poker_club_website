<?php
// admin_login.php - 管理員登入頁面
session_start();

// 管理員帳號設定
$admin_username = 'jason30567';
$admin_password = 'aaa888'; // 請改成你想要的密碼

$error = '';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username === $admin_username && $password === $admin_password) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $username;
        header('Location: admin_panel.php');
        exit;
    } else {
        $error = '帳號或密碼錯誤！';
    }
}

// 在登入成功後記錄
$log_entry = date('Y-m-d H:i:s') . " - Admin login from " . $_SERVER['REMOTE_ADDR'] . "\n";
file_put_contents('admin_logs.txt', $log_entry, FILE_APPEND);
?>

<!DOCTYPE html>
<html lang="zh-TW">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>管理員登入 - 學生聯盟積分排行榜</title>
    <style>
        body {
            font-family: 'Microsoft JhengHei', Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }

        .login-container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            text-align: center;
            max-width: 400px;
            width: 90%;
        }

        .logo {
            font-size: 48px;
            margin-bottom: 10px;
        }

        h1 {
            color: #333;
            margin-bottom: 10px;
            font-size: 24px;
        }

        .subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 16px;
        }

        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
        }

        .form-input {
            width: 100%;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s ease;
            box-sizing: border-box;
        }

        .form-input:focus {
            outline: none;
            border-color: #4CAF50;
            box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.1);
        }

        .login-button {
            width: 100%;
            padding: 15px;
            background: #4CAF50;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .login-button:hover {
            background: #45a049;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .error {
            color: #f44336;
            background: #ffeaea;
            padding: 10px;
            border-radius: 5px;
            margin: 15px 0;
        }

        .back-link {
            margin-top: 20px;
            display: block;
            color: #666;
            text-decoration: none;
            font-size: 14px;
        }

        .back-link:hover {
            color: #4CAF50;
        }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="logo">🃏</div>
        <h1>管理員登入</h1>
        <div class="subtitle">學生聯盟積分排行榜後台系統</div>

        <?php if ($error): ?>
            <div class="error">❌ <?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label class="form-label" for="username">管理員帳號</label>
                <input type="text" id="username" name="username" class="form-input" placeholder="請輸入管理員帳號" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="password">密碼</label>
                <input type="password" id="password" name="password" class="form-input" placeholder="請輸入密碼" required>
            </div>

            <button type="submit" name="login" class="login-button">
                🔓 登入後台
            </button>
        </form>

        <a href="../index.php" class="back-link">← 返回前台</a>
    </div>
</body>

</html>