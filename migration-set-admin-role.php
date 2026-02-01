<?php
require_once 'files/functions.php';

global $conn;

// Cập nhật tất cả accounts có is_admin = 1 thành role = 'admin'
$sql = "UPDATE users SET role = 'admin' WHERE is_admin = 1";
if ($conn->query($sql)) {
    echo "✓ Cập nhật tất cả admin accounts thành role = 'admin' thành công!<br>";
} else {
    echo "✗ Lỗi: " . $conn->error . "<br>";
}

// Hiển thị danh sách admin vừa được cập nhật
echo "<h3>Danh sách admin hiện tại:</h3>";
$result = $conn->query("SELECT id, email, first_name, role FROM users WHERE role = 'admin'");
echo "<table border='1' cellpadding='10'>";
echo "<tr><th>ID</th><th>Email</th><th>Tên</th><th>Role</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['id'] . "</td>";
    echo "<td>" . $row['email'] . "</td>";
    echo "<td>" . $row['first_name'] . "</td>";
    echo "<td>" . $row['role'] . "</td>";
    echo "</tr>";
}
echo "</table>";

echo "<br><a href='index.php'>Quay lại trang chủ</a>";
?>
