<?php
require 'auth_check.php';
require 'db.php';

// Lấy ID task từ URL
if (!isset($_GET['id'])) {
    header("Location: tasks.php");
    exit();
}

$task_id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];

// Lấy dữ liệu task từ DB
$stmt = $pdo->prepare("SELECT * FROM tasks WHERE id = ? AND user_id = ?");
$stmt->execute([$task_id, $user_id]);
$task = $stmt->fetch();

if (!$task) {
    die("❌ Không tìm thấy công việc hoặc bạn không có quyền sửa!");
}

$error = "";

// Xử lý khi cập nhật
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim($_POST["title"]);
    $description = trim($_POST["description"]);
    $start_date = $_POST["start_date"] ?: null;
    $due_date   = $_POST["due_date"] ?: null;

    // Nhận trạng thái tiếng Việt
    $inputStatus = $_POST["status"];

    // Map tiếng Việt -> DB
    $map = [
        "Chưa làm"   => "pending",
        "Đang làm"   => "in_progress",
        "Hoàn thành" => "completed"
    ];
    $status = $map[$inputStatus] ?? "pending";

    if ($title === "") {
        $error = "Tiêu đề không được để trống!";
    } else {
        $update = $pdo->prepare("
            UPDATE tasks 
            SET title=?, description=?, start_date=?, due_date=?, status=? 
            WHERE id=? AND user_id=?
        ");

        $update->execute([$title, $description, $start_date, $due_date, $status, $task_id, $user_id]);

        header("Location: tasks.php");
        exit();
    }
}

// Map DB -> tiếng Việt để hiển thị trong form
$reverseStatus = [
    "pending"      => "Chưa làm",
    "in_progress"  => "Đang làm",
    "completed"    => "Hoàn thành"
];

$currentStatus = $reverseStatus[$task["status"]] ?? "Chưa làm";

?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sửa Công Việc</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
    body {
        font-family: "Segoe UI", sans-serif;
        background: #f5f6ff;
        margin: 0;
        padding: 40px 15px;
    }

    .container {
        max-width: 580px;
        background: white;
        margin: auto;
        padding: 35px;
        border-radius: 18px;
        box-shadow: 0 8px 22px rgba(0,0,0,0.12);
        animation: fadeIn .4s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px);}
        to   { opacity: 1; transform: translateY(0);}
    }

    h2 {
        text-align: center;
        font-size: 26px;
        color: #6a5af9;
        margin-bottom: 25px;
        font-weight: bold;
    }

    label {
        font-weight: 600;
        margin-top: 15px;
        display: block;
        color: #333;
    }

    input, textarea, select {
        width: 100%;
        padding: 13px;
        margin-top: 6px;
        border-radius: 10px;
        border: 1px solid #ccc;
        font-size: 15px;
        transition: 0.25s;
        font-family: inherit;
    }

    input:focus, textarea:focus, select:focus {
        border-color: #6a5af9;
        box-shadow: 0 0 0 3px rgba(106,90,249,0.25);
        outline: none;
    }

    textarea {
        height: 110px;
        resize: vertical;
    }

    .btn {
        width: 100%;
        padding: 14px;
        margin-top: 25px;
        background: #6a5af9;
        color: white;
        border: none;
        font-size: 17px;
        border-radius: 12px;
        cursor: pointer;
        font-weight: bold;
        transition: 0.25s;
    }

    .btn:hover {
        background: #5849e8;
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(106,90,249,0.4);
    }

    .error {
        color: #ff5252;
        background: #ffe8e8;
        padding: 10px;
        border-radius: 10px;
        margin-bottom: 15px;
        border-left: 4px solid #ff3b3b;
    }

    .back {
        display: block;
        text-align: center;
        margin-top: 18px;
        font-weight: 600;
        text-decoration: none;
        color: #6a5af9;
        font-size: 15px;
        transition: 0.2s;
    }

    .back:hover {
        text-decoration: underline;
    }
</style>
</head>

<body>

<div class="container">
    <h2><i class="fa-solid fa-pen-to-square"></i> Sửa Công Việc</h2>

    <?php if ($error): ?>
        <p class="error"><i class="fa-solid fa-circle-exclamation"></i> <?= $error ?></p>
    <?php endif; ?>

    <form method="POST">

        <label><i class="fa-solid fa-heading"></i> Tiêu đề:</label>
        <input type="text" name="title" value="<?= htmlspecialchars($task['title']) ?>">

        <label><i class="fa-solid fa-align-left"></i> Mô tả:</label>
        <textarea name="description"><?= htmlspecialchars($task['description']) ?></textarea>

        <label><i class="fa-solid fa-calendar-day"></i> Ngày bắt đầu:</label>
        <input type="date" name="start_date" value="<?= $task['start_date'] ?>">

        <label><i class="fa-solid fa-calendar-check"></i> Hạn hoàn thành:</label>
        <input type="date" name="due_date" value="<?= $task['due_date'] ?>">

        <label><i class="fa-solid fa-flag"></i> Trạng thái:</label>
        <select name="status">
            <option <?= $currentStatus == 'Chưa làm' ? 'selected':'' ?>>Chưa làm</option>
            <option <?= $currentStatus == 'Đang làm' ? 'selected':'' ?>>Đang làm</option>
            <option <?= $currentStatus == 'Hoàn thành' ? 'selected':'' ?>>Hoàn thành</option>
        </select>

        <button class="btn" type="submit">
            <i class="fa-solid fa-check"></i> Cập Nhật Công Việc
        </button>
    </form>

    <a class="back" href="tasks.php">⬅ Quay lại danh sách</a>
</div>

</body>
</html>
