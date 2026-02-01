<?php
require_once 'files/functions.php';
global $conn;

// Tìm tất cả admin accounts
$result = $conn->query("SELECT id, email, first_name, role, is_admin FROM users WHERE role = 'admin' OR is_admin = 1");

echo "<h2>Admin Accounts:</h2>";
if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>ID</th><th>Email</th><th>Tên</th><th>Role</th><th>is_admin</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['email'] . "</td>";
        echo "<td>" . $row['first_name'] . "</td>";
        echo "<td><strong>" . ($row['role'] ?? 'NULL') . "</strong></td>";
        echo "<td>" . ($row['is_admin'] ?? 'NULL') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    echo "<br>✓ Dùng email trên để đăng nhập test!";
} else {
    echo "❌ Không tìm thấy admin account!<br>";
    echo "<strong>Hãy chạy:</strong> http://localhost/manager_clothes/migration-set-admin-role.php";
}
?>
