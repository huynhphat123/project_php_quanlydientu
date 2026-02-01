<?php
require_once 'files/functions.php';

global $conn;

echo "<h2>🔍 FULL DATABASE & CODE REVIEW</h2>";

// 1. Kiểm tra bảng users structure
echo "<h3>1️⃣ Cấu trúc bảng USERS:</h3>";
$result = $conn->query("DESCRIBE users");
echo "<table border='1' cellpadding='10'>";
while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['Field'] . "</td>";
    echo "<td>" . $row['Type'] . "</td>";
    echo "<td>" . ($row['Null'] == 'YES' ? 'NULL' : 'NOT NULL') . "</td>";
    echo "<td>" . ($row['Default'] ?? '-') . "</td>";
    echo "</tr>";
}
echo "</table>";

// 2. Kiểm tra tất cả users
echo "<h3>2️⃣ Danh sách TẤT CẢ USERS:</h3>";
$result = $conn->query("SELECT id, email, first_name, password, role, is_admin FROM users");
echo "<table border='1' cellpadding='10'>";
echo "<tr><th>ID</th><th>Email</th><th>Tên</th><th>Password Hash</th><th>Role</th><th>is_admin</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['id'] . "</td>";
    echo "<td>" . $row['email'] . "</td>";
    echo "<td>" . $row['first_name'] . "</td>";
    echo "<td>" . substr($row['password'], 0, 20) . "...</td>";
    echo "<td><strong>" . ($row['role'] ?? 'NULL') . "</strong></td>";
    echo "<td>" . ($row['is_admin'] ?? 'NULL') . "</td>";
    echo "</tr>";
}
echo "</table>";

// 3. Kiểm tra login-logic.php
echo "<h3>3️⃣ Nội dung login-logic.php:</h3>";
if (file_exists('login-logic.php')) {
    echo "<pre>";
    echo htmlspecialchars(file_get_contents('login-logic.php'));
    echo "</pre>";
} else {
    echo "❌ File không tồn tại!";
}

// 4. Kiểm tra functions.php - is_admin() function
echo "<h3>4️⃣ Nội dung is_admin() function:</h3>";
$content = file_get_contents('files/functions.php');
preg_match('/function is_admin\(\).*?^}/ms', $content, $matches);
if (!empty($matches)) {
    echo "<pre>";
    echo htmlspecialchars($matches[0]);
    echo "</pre>";
}

// 5. Kiểm tra admin-dashboard.php
echo "<h3>5️⃣ Nội dung admin-dashboard.php (phần đầu):</h3>";
if (file_exists('admin-dashboard.php')) {
    echo "<pre>";
    echo htmlspecialchars(substr(file_get_contents('admin-dashboard.php'), 0, 500));
    echo "</pre>";
} else {
    echo "❌ File không tồn tại!";
}

// 6. Test login function
echo "<h3>6️⃣ TEST LOGIN - thử tìm admin account:</h3>";
$test_email = 'admin@example.com';
$result = $conn->query("SELECT * FROM users WHERE role = 'admin' LIMIT 1");
if ($result->num_rows > 0) {
    $admin = $result->fetch_assoc();
    echo "Tìm thấy admin account:<br>";
    echo "Email: " . $admin['email'] . "<br>";
    echo "Role: " . $admin['role'] . "<br>";
    echo "is_admin: " . ($admin['is_admin'] ?? 'NULL') . "<br>";
    echo "<strong style='color:green'>✓ Dùng email này để đăng nhập test!</strong>";
} else {
    echo "❌ Không tìm thấy account nào có role='admin'";
}

?>
