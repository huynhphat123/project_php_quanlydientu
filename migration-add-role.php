<?php
require_once 'files/functions.php';

global $conn;

// Kiểm tra xem cột role đã tồn tại chưa
$result = $conn->query("SHOW COLUMNS FROM users LIKE 'role'");

if ($result->num_rows == 0) {
    // Thêm cột role nếu chưa tồn tại
    $sql = "ALTER TABLE users ADD COLUMN role VARCHAR(20) DEFAULT NULL";
    if ($conn->query($sql)) {
        echo "✓ Thêm cột 'role' vào bảng users thành công!<br>";
        echo "<a href='index.php'>Quay lại trang chủ</a>";
    } else {
        echo "✗ Lỗi: " . $conn->error;
    }
} else {
    echo "Cột 'role' đã tồn tại trong bảng users.<br>";
    echo "<a href='index.php'>Quay lại trang chủ</a>";
}
?>
