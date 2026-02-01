<?php
require_once 'files/functions.php';

echo "<h2>DEBUG LOGIN FLOW</h2>";

// Kiểm tra SESSION
echo "<h3>SESSION hiện tại:</h3>";
if (isset($_SESSION['user'])) {
    echo "<pre>";
    print_r($_SESSION['user']);
    echo "</pre>";
    echo "<strong>is_admin() = " . (is_admin() ? 'TRUE' : 'FALSE') . "</strong><br>";
} else {
    echo "Chưa có SESSION user. Vui lòng đăng nhập.<br>";
}

// Kiểm tra login logic
echo "<h3>Test login logic:</h3>";
$test_email = 'admin@example.com'; // Thay bằng email admin thực tế
echo "Kiểm tra tài khoản: <strong>$test_email</strong><br>";

global $conn;
$sql = "SELECT id, email, first_name, role, is_admin FROM users WHERE email = '$test_email'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    echo "<pre>";
    print_r($user);
    echo "</pre>";
    
    echo "<strong>Điều kiện check:</strong><br>";
    echo "isset(role)? " . (isset($user['role']) ? 'YES' : 'NO') . "<br>";
    echo "role === 'admin'? " . (($user['role'] ?? null) === 'admin' ? 'YES' : 'NO') . "<br>";
    echo "<strong>Kết quả: Nên redirect tới admin-dashboard.php</strong>";
} else {
    echo "Không tìm thấy tài khoản: $test_email<br>";
    echo "Danh sách tất cả users:<br>";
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
}

echo "<h3>Kiểm tra admin-dashboard.php:</h3>";
if (file_exists('admin-dashboard.php')) {
    echo "✓ File admin-dashboard.php tồn tại<br>";
} else {
    echo "✗ File admin-dashboard.php không tồn tại!<br>";
}

echo "<br><a href='index.php'>Quay lại trang chủ</a>";
?>
