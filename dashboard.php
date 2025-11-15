<?php
require 'auth_check.php';
require 'db.php';

$user_id = $_SESSION['user_id'];

// Lấy thống kê
$count_all = $pdo->prepare("SELECT COUNT(*) FROM tasks WHERE user_id=?");
$count_all->execute([$user_id]);
$total_tasks = $count_all->fetchColumn();

$count_doing = $pdo->prepare("SELECT COUNT(*) FROM tasks WHERE user_id=? AND status='Đang làm'");
$count_doing->execute([$user_id]);
$doing_tasks = $count_doing->fetchColumn();

$count_done = $pdo->prepare("SELECT COUNT(*) FROM tasks WHERE user_id=? AND status='Hoàn thành'");
$count_done->execute([$user_id]);
$done_tasks = $count_done->fetchColumn();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: "Inter", sans-serif;
            background: linear-gradient(135deg, #8b74ff, #6a5af9);
            height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            background: #fff;
            padding: 40px 45px;
            width: 500px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0px 12px 30px rgba(0, 0, 0, 0.18);
            animation: fadeIn 0.6s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(25px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        h2 {
            color: #6a5af9;
            font-size: 30px;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .username {
            font-size: 18px;
            margin-bottom: 25px;
            color: #444;
        }

        .stats {
            display: flex;
            justify-content: space-between;
            margin: 25px 0 30px;
        }

        .box {
            width: 30%;
            padding: 15px 10px;
            background: #f7f7ff;
            border-radius: 14px;
            box-shadow: 0 4px 10px rgba(0,0,150,0.05);
        }

        .box h3 {
            margin: 0;
            color: #6a5af9;
            font-size: 24px;
        }

        .box p {
            margin: 4px 0 0;
            font-size: 14px;
            color: #555;
        }

        .btn {
            display: block;
            width: 100%;
            padding: 14px;
            margin: 12px 0;
            border-radius: 10px;
            border: none;
            background: #6a5af9;
            color: #fff;
            font-size: 17px;
            cursor: pointer;
            transition: 0.25s;
            text-decoration: none;
            font-weight: 500;
        }

        .btn:hover {
            background: #5948dd;
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(106, 90, 249, 0.3);
        }

        .btn-logout {
            background: #ff5a5a;
        }

        .btn-logout:hover {
            background: #e04949;
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(255, 90, 90, 0.3);
        }
    </style>
</head>

<body>

<div class="container">
    <h2>📊 Dashboard</h2>

    <div class="username">
        Xin chào, <strong><?= $_SESSION["username"]; ?></strong> 👋
    </div>

    <!-- Thống kê -->
    <div class="stats">
        <div class="box">
            <h3><?= $total_tasks ?></h3>
            <p>Tổng việc</p>
        </div>
        <div class="box">
            <h3><?= $doing_tasks ?></h3>
            <p>Đang làm</p>
        </div>
        <div class="box">
            <h3><?= $done_tasks ?></h3>
            <p>Hoàn thành</p>
        </div>
    </div>

    <!-- Nút chức năng -->
    <a class="btn" href="tasks.php">📋 Quản lý công việc</a>
    <a class="btn" href="add_task.php">➕ Thêm công việc</a>
    <a class="btn btn-logout" href="logout.php">🚪 Đăng xuất</a>
</div>

</body>
</html>
