<?php
// Cấu hình thông tin kết nối CSDL
$host = 'localhost';
$dbname = 'baitap_php';
$username = 'root';
$password = '';

try {
    // Tạo đối tượng PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    
    // Thiết lập chế độ báo lỗi (giúp dễ debug khi có lỗi)
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // (Tùy chọn) Thiết lập chế độ trả kết quả mặc định là mảng liên hợp
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Nếu có lỗi, in ra thông báo
    die("❌ Kết nối CSDL thất bại: " . $e->getMessage());
}
?>
