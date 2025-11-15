<?php
require 'auth_check.php';
require 'db.php';

// Phải có ID mới xử lý
if (!isset($_GET['id'])) {
    header("Location: tasks.php");
    exit();
}

$task_id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];

// Kiểm tra task có thuộc user không
$stmt = $pdo->prepare("SELECT * FROM tasks WHERE id = ? AND user_id = ?");
$stmt->execute([$task_id, $user_id]);
$task = $stmt->fetch();

if (!$task) {
    die("❌ Không tìm thấy công việc hoặc bạn không có quyền xóa!");
}

// Nếu user chưa confirm thì hỏi lại
if (!isset($_GET['confirm'])) {
    echo "
        <script>
            if (confirm('Bạn có chắc muốn xóa công việc: \"{$task['title']}\" ?')) {
                window.location.href = 'delete_task.php?id={$task_id}&confirm=1';
            } else {
                window.location.href = 'tasks.php';
            }
        </script>
    ";
    exit();
}

// Người dùng đã xác nhận => tiến hành xóa
$delete = $pdo->prepare("DELETE FROM tasks WHERE id = ? AND user_id = ?");
$delete->execute([$task_id, $user_id]);

header("Location: tasks.php?deleted=1");
exit();
?>
