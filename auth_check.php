<?php
session_start();

// Nếu người dùng chưa đăng nhập → chuyển về login.php
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
?>
