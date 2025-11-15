<?php
session_start();
require 'db.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Kiểm tra dữ liệu rỗng
    if (empty($username) || empty($password)) {
        $errors[] = "Tên đăng nhập và mật khẩu không được để trống.";
    }

    // Kiểm tra username/email đã tồn tại chưa
    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);

        if ($stmt->rowCount() > 0) {
            $errors[] = "Tên đăng nhập hoặc email đã tồn tại!";
        }
    }

    // Nếu không có lỗi → tiến hành đăng ký
    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("INSERT INTO users (username, password, email) VALUES (?, ?, ?)");
        $stmt->execute([$username, $hashedPassword, $email]);

        // Chuyển về trang đăng nhập
        header("Location: login.php?registered=1");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký tài khoản</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #6a5af9, #8b74ff);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .register-container {
            background: #fff;
            padding: 30px 35px;
            width: 400px;
            border-radius: 14px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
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
        }

        .error-box {
            background: #ffe0e0;
            border-left: 4px solid #ff4d4d;
            padding: 10px 12px;
            margin-bottom: 15px;
            color: #d80000;
            border-radius: 6px;
            font-size: 14px;
        }

        .input-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 15px;
        }

        input:focus {
            border-color: #6a5af9;
            outline: none;
            box-shadow: 0 0 4px rgba(106, 90, 249, 0.4);
        }

        button {
            width: 100%;
            padding: 12px;
            background: #6a5af9;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            transition: 0.25s;
        }

        button:hover {
            background: #5848d6;
        }

        .login-link {
            text-align: center;
            margin-top: 12px;
        }

        .login-link a {
            color: #6a5af9;
            font-weight: bold;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

<div class="register-container">

    <h2>Đăng ký tài khoản</h2>

    <?php if (!empty($errors)): ?>
        <div class="error-box">
            <?php foreach ($errors as $error) echo "• $error<br>"; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="register.php">

        <div class="input-group">
            <label for="username">Tên đăng nhập</label>
            <input type="text" name="username" required value="<?= htmlspecialchars($username ?? '') ?>">
        </div>

        <div class="input-group">
            <label for="email">Email (không bắt buộc)</label>
            <input type="email" name="email" value="<?= htmlspecialchars($email ?? '') ?>">
        </div>

        <div class="input-group">
            <label for="password">Mật khẩu</label>
            <input type="password" name="password" required>
        </div>

        <button type="submit">Tạo tài khoản</button>

        <div class="login-link">
            <p>Đã có tài khoản? <a href="login.php">Đăng nhập ngay</a></p>
        </div>

    </form>
</div>

</body>
</html>
