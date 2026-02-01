<?php
require_once 'files/functions.php';

global $conn;

// Kiểm tra cấu trúc bảng users
echo "<h2>Cấu trúc bảng users:</h2>";
$result = $conn->query("DESCRIBE users");
echo "<pre>";
while ($row = $result->fetch_assoc()) {
    echo $row['Field'] . " - " . $row['Type'] . " - " . ($row['Null'] == 'YES' ? 'NULL' : 'NOT NULL') . "\n";
}
echo "</pre>";

// Kiểm tra các admin accounts
echo "<h2>Danh sách accounts:</h2>";
$result = $conn->query("SELECT id, email, first_name, role, is_admin FROM users");
echo "<table border='1' cellpadding='10'>";
echo "<tr><th>ID</th><th>Email</th><th>Tên</th><th>Role</th><th>is_admin</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['id'] . "</td>";
    echo "<td>" . $row['email'] . "</td>";
    echo "<td>" . $row['first_name'] . "</td>";
    echo "<td>" . ($row['role'] ?? 'NULL') . "</td>";
    echo "<td>" . ($row['is_admin'] ?? 'NULL') . "</td>";
    echo "</tr>";
}
echo "</table>";

// Test SESSION
echo "<h2>SESSION hiện tại:</h2>";
if (isset($_SESSION['user'])) {
    echo "<pre>";
    print_r($_SESSION['user']);
    echo "</pre>";
} else {
    echo "Chưa đăng nhập";
}

// Test is_admin function
echo "<h2>Test is_admin():</h2>";
echo "is_admin() = " . (is_admin() ? 'true' : 'false');
?>
