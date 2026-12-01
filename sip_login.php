<?php
session_start();

$error = '';
$username = '';

// 處理登出
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_unset();
    session_destroy();
    header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
    exit;
}

// 處理登入表單送出
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = '請輸入帳號與密碼。';
    } else {
        // 預設測試帳號驗證 (實務請改為資料庫 PDO 查詢與 password_verify)
        $demo_users = [
            'student123' => 'password123',
            'admin'      => '123456'
        ];

        if (isset($demo_users[$username]) && $demo_users[$username] === $password) {
            $_SESSION['sip_user'] = $username;
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;
        } else {
            $error = '帳號或密碼錯誤，請重新輸入。';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIP學生資訊系統</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: #e9e9eb;
            font-family: "Microsoft JhengHei", "PingFang TC", "Noto Sans TC", sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 36px 20px;
            color: #333;
        }

        /* 多層堆疊紙張外框 */
        .stack-wrapper {
            position: relative;
            width: 100%;
            max-width: 350px;
        }

        /* 背後第一層傾斜紙張 */
        .stack-wrapper::before {
            content: "";
            position: absolute;
            top: 2px;
            left: 2px;
            width: 100%;
            height: 100%;
            background-color: #ffffff;
            border: 1px solid #d4d4d6;
            transform: rotate(-1.5deg);
            z-index: 1;
        }

        /* 背後第二層傾斜紙張 */
        .stack-wrapper::after {
            content: "";
            position: absolute;
            top: 4px;
            left: -2px;
            width: 100%;
            height: 100%;
            background-color: #ffffff;
            border: 1px solid #d4d4d6;
            transform: rotate(1.8deg);
            z-index: 2;
        }

        /* 最上層主白色卡片 */
        .login-card {
            position: relative;
            z-index: 3;
            background-color: #ffffff;
            border: 1px solid #d6d6d8;
            padding: 38px 36px 34px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
        }

        /* 校徽 Logo 區塊 */
        .logo-box {
            text-align: center;
            margin-bottom: 14px;
        }

        .logo-box svg {
            width: 68px;
            height: 68px;
            display: inline-block;
        }

        /* 系統標題 */
        .system-title {
            text-align: center;
            font-size: 16px;
            font-weight: 400;
            color: #4a4a4a;
            letter-spacing: 0.5px;
            margin-bottom: 32px;
        }

        /* 表單欄位 */
        .form-group {
            margin-bottom: 24px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            color: #333333;
            margin-bottom: 8px;
        }

        .form-group input {
            width: 100%;
            height: 40px;
            padding: 0 12px;
            border: 1px solid #cccccc;
            background-color: #fafafa;
            font-size: 14px;
            color: #333333;
            text-align: center;
            outline: none;
            transition: border-color 0.2s, background-color 0.2s;
        }

        .form-group input::placeholder {
            color: #888888;
        }

        .form-group input:focus {
            border-color: #666666;
            background-color: #ffffff;
        }

        /* 錯誤訊息提示 */
        .error-msg {
            color: #c0392b;
            font-size: 13px;
            text-align: center;
            margin-bottom: 14px;
            background-color: #fdf2f2;
            border: 1px solid #f5c6cb;
            padding: 8px 10px;
        }

        /* 登入按鈕 */
        .btn-login {
            width: 100%;
            height: 44px;
            background-color: #000000;
            color: #ffffff;
            border: none;
            font-size: 15px;
            letter-spacing: 2px;
            cursor: pointer;
            margin-top: 2px;
            margin-bottom: 28px;
            transition: background-color 0.2s;
        }

        .btn-login:hover {
            background-color: #222222;
        }

        /* 底部深藍色說明文字 */
        .notice-text {
            text-align: center;
            color: #1616b8;
            font-size: 13.5px;
            line-height: 1.65;
            margin-bottom: 10px;
        }

        /* 底部橘褐色連結列 */
        .footer-links {
            text-align: center;
            font-size: 13.5px;
            color: #b85d19;
        }

        .footer-links a {
            color: #b85d19;
            text-decoration: none;
            padding: 0 4px;
        }

        .footer-links a:hover {
            text-decoration: underline;
        }

        .footer-links span {
            color: #777777;
        }

        /* 已登入狀態區塊 */
        .logged-in-box {
            text-align: center;
            padding: 20px 0 10px;
        }

        .logged-in-box p {
            font-size: 15px;
            color: #333333;
            margin-bottom: 24px;
            line-height: 1.6;
        }

        .btn-logout {
            display: inline-block;
            width: 100%;
            height: 44px;
            line-height: 44px;
            background-color: #000000;
            color: #ffffff;
            text-decoration: none;
            font-size: 15px;
            letter-spacing: 2px;
        }

        .btn-logout:hover {
            background-color: #222222;
        }
    </style>
</head>
<body>

<div class="stack-wrapper">
    <div class="login-card">
        <!-- 綠色幾何校徽 SVG -->
        <div class="logo-box">
            <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                <g fill="none" stroke="#188c79" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round">
                    <!-- 外雙圓框 -->
                    <circle cx="50" cy="50" r="44" />
                    <circle cx="50" cy="50" r="37.5" />
                    <!-- 上方左右對稱幾何紋路 -->
                    <path d="M50 13 V42" />
                    <path d="M23 36 C28 24, 38 20, 44 20 V38 H26" />
                    <path d="M77 36 C72 24, 62 20, 56 20 V38 H74" />
                    <!-- 中間轉折線條 -->
                    <path d="M14 52 H34 L44 62 V85" />
                    <path d="M86 52 H66 L56 62 V85" />
                    <!-- 下方左右內圈弧線 -->
                    <path d="M20 62 H34 V78 C26 74, 21 68, 20 62 Z" />
                    <path d="M80 62 H66 V78 C74 74, 79 68, 80 62 Z" />
                </g>
            </svg>
        </div>

        <h1 class="system-title">SIP學生資訊系統</h1>

        <?php if (isset($_SESSION['sip_user'])): ?>
            <div class="logged-in-box">
                <p>歡迎登入，<strong><?php echo htmlspecialchars($_SESSION['sip_user'], ENT_QUOTES, 'UTF-8'); ?></strong>！<br>您已成功進入 SIP 學生資訊系統。</p>
                <a href="?action=logout" class="btn-logout">登出</a>
            </div>
        <?php else: ?>
            <?php if ($error !== ''): ?>
                <div class="error-msg"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">帳號</label>
                    <input type="text" id="username" name="username" placeholder="帳號" value="<?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>

                <div class="form-group">
                    <label for="password">密碼</label>
                    <input type="password" id="password" name="password" placeholder="密碼" required>
                </div>

                <button type="submit" class="btn-login">登入</button>
            </form>

            <div class="notice-text">
                請使用健行 Email 帳號(學號) 密碼登<br>
                入。<br>
                如有SIP系統之相關問題,請洽分機<br>
                3827。
            </div>

            <div class="footer-links">
                <a href="#intro">系統簡介</a><span>|</span><a href="#forgot">忘記密碼</a><span>|</span><a href="#popup">解除快顯封鎖</a>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
