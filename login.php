<?php
session_start();
require 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user["password"])) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["username"] = $user["username"];

        header("Location: dashboard.php");
        exit;
    } else {
        $message = "❌ Tên đăng nhập hoặc mật khẩu không đúng!";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập</title>

    <style>
        body {
            font-family: "Inter", sans-serif;
            background: linear-gradient(135deg, #8b74ff, #6a5af9);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .login-container {
            background: #ffffff;
            padding: 35px 40px;
            width: 400px;
            border-radius: 18px;
            box-shadow: 0 12px 28px rgba(0,0,0,0.18);
            animation: fadeIn 0.6s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h2 {
            text-align: center;
            margin-bottom: 18px;
            color: #6a5af9;
            font-size: 26px;
        }

        .alert {
            padding: 12px 14px;
            background: #ffe2e2;
            border: 1px solid #ff9b9b;
            color: #c62828;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 14px;
            animation: shake 0.3s ease;
        }

        @keyframes shake {
            0% { transform: translateX(0px); }
            25% { transform: translateX(-3px); }
            50% { transform: translateX(3px); }
            75% { transform: translateX(-3px); }
            100% { transform: translateX(0px); }
        }

        .input-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 6px;
        }

        input {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 15px;
        }

        input:focus {
            border-color: #6a5af9;
            outline: none;
            box-shadow: 0 0 6px rgba(106, 90, 249, 0.4);
        }

        button {
            width: 100%;
            padding: 13px;
            background: #6a5af9;
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 16px;
            transition: 0.25s;
            margin-top: 5px;
        }

        button:hover {
            background: #5848d6;
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(88, 72, 214, 0.3);
        }

        .register-box {
            text-align: center;
            margin-top: 18px;
            font-size: 14px;
        }

        .register-box a {
            color: #6a5af9;
            font-weight: bold;
            text-decoration: none;
        }

        .register-box a:hover {
            text-decoration: underline;
        }

    </style>
</head>

<body>

<div class="login-container">

    <h2>🔐 Đăng nhập</h2>

    <?php if (!empty($message)): ?>
        <div class="alert">
            <?= $message ?><br>
            <small>Nếu bạn chưa có tài khoản, hãy <a href="register.php" style="color:#c62828; font-weight:bold;">đăng ký ngay</a>.</small>
        </div>
    <?php endif; ?>

    <form method="POST">

        <div class="input-group">
            <label for="username">Tên đăng nhập</label>
            <input type="text" name="username" required autocomplete="off">
        </div>

        <div class="input-group">
            <label for="password">Mật khẩu</label>
            <input type="password" name="password" required>
        </div>

        <button type="submit">Đăng nhập</button>

        <div class="register-box">
            <p>Chưa có tài khoản? <a href="register.php">Đăng ký ngay</a></p>
        </div>

    </form>
</div>

</body>
</html>
