<?php
require 'auth_check.php';
require 'db.php';

$user_id = $_SESSION['user_id'];

$status_filter = $_GET['status'] ?? "all";

$filterMap = [
    "Chưa làm"   => "pending",
    "Đang làm"   => "in_progress",
    "Hoàn thành" => "completed",
];

$filterValue = $filterMap[$status_filter] ?? $status_filter;

$query = "SELECT * FROM tasks WHERE user_id = ?";
$params = [$user_id];

if ($status_filter !== "all") {
    $query .= " AND status = ?";
    $params[] = $filterValue;
}

$query .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);

function convertStatus($status) {
    $map = [
        "pending"        => ["text" => "Chưa làm",   "class" => "pending",   "percent" => 0],
        "in_progress"    => ["text" => "Đang làm",   "class" => "doing",     "percent" => 50],
        "completed"      => ["text" => "Hoàn thành", "class" => "done",      "percent" => 100],
    ];
    return $map[$status] ?? ["text" => "Không rõ", "class" => "", "percent" => 0];
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Danh sách công việc</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
    body {
        font-family: "Segoe UI", sans-serif;
        background: #f5f6ff;
        margin: 0;
    }

    .topbar {
        background: #6a5af9;
        padding: 18px 28px;
        color: #fff;
        font-size: 22px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-weight: bold;
    }

    .topbar a {
        background: rgba(255,255,255,0.2);
        padding: 8px 14px;
        border-radius: 8px;
        color: white;
        text-decoration: none;
        font-weight: normal;
    }

    .container {
        max-width: 1050px;
        margin: 35px auto;
        padding: 15px;
    }

    .filter-box {
        display: flex;
        justify-content: center;
        gap: 15px;
        margin-bottom: 30px;
    }

    .filter-box a {
        padding: 10px 16px;
        text-decoration: none;
        background: #e9e9e9;
        color: #333;
        border-radius: 10px;
        font-size: 14px;
        font-weight: bold;
        transition: 0.25s;
    }

    .filter-active {
        background: #6a5af9 !important;
        color: #fff !important;
        box-shadow: 0 4px 12px rgba(106,90,249,0.4);
    }

    .add-btn {
        display: block;
        width: 240px;
        margin: 0 auto 30px;
        padding: 14px;
        text-align: center;
        background: #6a5af9;
        color: white;
        font-size: 16px;
        text-decoration: none;
        border-radius: 12px;
        transition: 0.25s;
        font-weight: bold;
    }

    .add-btn:hover {
        background: #5849e8;
        transform: translateY(-3px);
        box-shadow: 0 6px 15px rgba(106,90,249,0.4);
    }

    .task-list {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
        gap: 22px;
    }

    .task-card {
        background: white;
        padding: 22px;
        border-radius: 16px;
        box-shadow: 0 6px 18px rgba(0,0,0,0.10);
        transition: 0.25s ease;
        position: relative;
    }

    .task-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 10px 28px rgba(0,0,0,0.18);
    }

    .title {
        font-size: 19px;
        font-weight: bold;
        margin-bottom: 8px;
        color: #333;
    }

    .description {
        font-size: 15px;
        color: #666;
        margin-bottom: 15px;
    }

    .date-box {
        margin-bottom: 12px;
        font-size: 14px;
        color: #444;
    }

    .status-chip {
        display: inline-block;
        padding: 7px 14px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: bold;
        color: white;
        margin-bottom: 12px;
    }

    .pending   { background: #ff9800; }
    .doing     { background: #03a9f4; }
    .done      { background: #4caf50; }

    .progress-bar {
        width: 100%;
        height: 8px;
        background: #e4e4e4;
        border-radius: 6px;
        overflow: hidden;
        margin-bottom: 12px;
    }

    .progress-fill {
        height: 100%;
        background: #6a5af9;
        transition: width .35s ease;
    }

    .actions {
        display: flex;
        gap: 10px;
        margin-top: 10px;
    }

    .btn {
        flex: 1;
        padding: 9px;
        text-align: center;
        border-radius: 8px;
        font-size: 14px;
        text-decoration: none;
        color: white;
        font-weight: bold;
    }

    .btn-start { background: #03a9f4; }
    .btn-done  { background: #4caf50; }
    .edit-btn  { background: #6a5af9; }
    .delete-btn { background: #e53935; }
</style>
</head>
<body>

<div class="topbar">
    <div>📋 Quản lý công việc</div>
    <a href="logout.php">Đăng xuất</a>
</div>

<div class="container">

    <!-- Bộ lọc -->
    <div class="filter-box">
        <a href="tasks.php?status=all" class="<?= $status_filter=='all' ? 'filter-active' : '' ?>">Tất cả</a>
        <a href="tasks.php?status=Chưa làm" class="<?= $status_filter=='Chưa làm' ? 'filter-active' : '' ?>">Chưa làm</a>
        <a href="tasks.php?status=Đang làm" class="<?= $status_filter=='Đang làm' ? 'filter-active' : '' ?>">Đang làm</a>
        <a href="tasks.php?status=Hoàn thành" class="<?= $status_filter=='Hoàn thành' ? 'filter-active' : '' ?>">Hoàn thành</a>
    </div>

    <a class="add-btn" href="add_task.php">+ Thêm công việc mới</a>

    <div class="task-list">

    <?php if (count($tasks) === 0): ?>
        <p style="text-align:center;color:#444;">Không có công việc nào.</p>
    <?php endif; ?>

    <?php foreach ($tasks as $task): 
        $info = convertStatus($task['status']);
    ?>

    <div class="task-card">

        <div class="title"><i class="fa-solid fa-list-check"></i> 
            <?= htmlspecialchars($task['title']) ?>
        </div>

        <div class="description">
            <i class="fa-solid fa-bullseye"></i> 
            <?= nl2br(htmlspecialchars($task['description'])) ?>
        </div>

        <div class="date-box">
            <i class="fa-solid fa-calendar-day"></i> 
            Bắt đầu: <b><?= $task['start_date'] ?: "Không có" ?></b>
        </div>

        <div class="date-box">
            <i class="fa-solid fa-calendar-check"></i> 
            Hạn hoàn thành: <b><?= $task['due_date'] ?: "Không có" ?></b>
        </div>

        <div class="status-chip <?= $info['class'] ?>">
            <?= $info['text'] ?>
        </div>

        <div class="progress-bar">
            <div class="progress-fill" style="width: <?= $info['percent'] ?>%;"></div>
        </div>

        <div class="actions">

            <?php if ($task['status'] == 'pending'): ?>
                <a class="btn btn-start" 
                   href="update_status.php?id=<?= $task['id'] ?>&to=in_progress">
                    🚀 Bắt đầu
                </a>
            <?php endif; ?>

            <?php if ($task['status'] == 'in_progress'): ?>
                <a class="btn btn-done" 
                   href="update_status.php?id=<?= $task['id'] ?>&to=completed">
                    ✅ Hoàn thành
                </a>
            <?php endif; ?>

            <a class="btn edit-btn" href="edit_task.php?id=<?= $task['id'] ?>">✏️ Sửa</a>

            <a class="btn delete-btn" 
               href="delete_task.php?id=<?= $task['id'] ?>"
               onclick="return confirm('Bạn chắc chắn muốn xóa công việc này?');">
                🗑️ Xóa
            </a>

        </div>

    </div>

    <?php endforeach; ?>

    </div>
</div>

</body>
</html>
