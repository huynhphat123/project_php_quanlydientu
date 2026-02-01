<?php
require_once 'files/functions.php';

global $conn;

echo "<h2>✅ KIỂM TRA TOÀN BỘ LOGIN FLOW</h2>";

// 1. Kiểm tra admin accounts
echo "<h3>1️⃣ Admin Accounts:</h3>";
$result = $conn->query("SELECT id, email, first_name, role FROM users WHERE role = 'admin' LIMIT 1");
if ($result->num_rows > 0) {
    $admin = $result->fetch_assoc();
    echo "<div style='background:#d4edda; padding:10px; border-radius:5px;'>";
    echo "✓ <strong>Email Admin:</strong> " . $admin['email'] . "<br>";
    echo "✓ <strong>Role:</strong> " . $admin['role'] . "<br>";
    echo "📝 <strong>Dùng email này để đăng nhập và kiểm tra redirect tới admin-dashboard.php</strong>";
    echo "</div>";
} else {
    echo "<div style='background:#f8d7da; padding:10px; border-radius:5px;'>";
    echo "❌ Không có admin account!<br>";
    echo "Chạy: <a href='migration-set-admin-role.php'>migration-set-admin-role.php</a>";
    echo "</div>";
}

// 2. Kiểm tra user accounts
echo "<h3>2️⃣ Regular User Accounts:</h3>";
$result = $conn->query("SELECT id, email, first_name, role FROM users WHERE role IS NULL OR role != 'admin' LIMIT 3");
if ($result->num_rows > 0) {
    echo "<div style='background:#d1ecf1; padding:10px; border-radius:5px;'>";
    while ($user = $result->fetch_assoc()) {
        echo "✓ <strong>" . $user['email'] . "</strong> (Role: " . ($user['role'] ?? 'NULL') . ")<br>";
    }
    echo "📝 <strong>Dùng email user này để đăng nhập và kiểm tra redirect tới index.php</strong>";
    echo "</div>";
} else {
    echo "<div style='background:#fff3cd; padding:10px; border-radius:5px;'>";
    echo "⚠️ Không có user account. Hãy đăng ký tài khoản user mới.";
    echo "</div>";
}

// 3. Kiểm tra code flow
echo "<h3>3️⃣ Login Flow Logic:</h3>";
echo "<pre style='background:#f5f5f5; padding:15px; border-radius:5px;'>";
echo "1. User nhập email + password ở login.php
2. Form POST tới login-logic.php
3. login-logic.php gọi login_user() -> set \$_SESSION['user'] = {từ database}
4. Check \$_SESSION['user']['role']
   - Nếu role = 'admin' -> Redirect admin-dashboard.php
   - Nếu role = NULL/khác -> Redirect index.php
5. Dashboard/Trang chủ hiển thị";
echo "</pre>";

// 4. Kiểm tra files tồn tại
echo "<h3>4️⃣ Files Check:</h3>";
$files = ['login.php', 'login-logic.php', 'admin-dashboard.php', 'index.php'];
foreach ($files as $file) {
    if (file_exists($file)) {
        echo "✓ $file<br>";
    } else {
        echo "❌ $file<br>";
    }
}

echo "<hr>";
echo "<h3>📋 CÁC BƯỚC TEST:</h3>";
echo "<ol>";
echo "<li>Đăng nhập bằng <strong>admin email</strong> -> Kiểm tra có redirect tới <strong>admin-dashboard.php</strong> không</li>";
echo "<li>Logout rồi đăng nhập bằng <strong>user email</strong> -> Kiểm tra có redirect tới <strong>index.php</strong> không</li>";
echo "<li>Nếu có vấn đề, báo URL mình nhận được</li>";
echo "</ol>";
?>
