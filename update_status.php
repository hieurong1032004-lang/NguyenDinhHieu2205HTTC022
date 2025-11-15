<?php
require 'auth_check.php';
require 'db.php';

if (!isset($_GET['id']) || !isset($_GET['to'])) {
    die("Thiếu dữ liệu.");
}

$task_id = $_GET['id'];
$new_status = $_GET['to']; // pending → in_progress → completed
$user_id = $_SESSION['user_id'];

// Kiểm tra trạng thái hợp lệ
$valid = ["pending", "in_progress", "completed"];
if (!in_array($new_status, $valid)) {
    die("Trạng thái không hợp lệ.");
}

// Cập nhật
$query = "UPDATE tasks SET status = ? WHERE id = ? AND user_id = ? LIMIT 1";
$stmt = $pdo->prepare($query);
$stmt->execute([$new_status, $task_id, $user_id]);

header("Location: tasks.php");
exit;
