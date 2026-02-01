<?php
require_once ('files/functions.php');

$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

if (empty($email) || empty($password)) {
    alert('danger', 'Vui lòng nhập email và mật khẩu.');
    header('Location: login.php');
    exit();
}

// Kiểm tra login
if (login_user($email, $password)) {
    alert('success', 'Đăng nhập thành công.');
    
    // Dùng is_admin() function vì nó check: role, user_type, is_admin
    if (is_admin()) {
        header('Location: admin-dashboard.php');
        exit();
    }
    
    // Nếu là user thường -> trang chủ
    header('Location: index.php');
    exit();
    
} else {
    alert('danger', 'Email hoặc mật khẩu không đúng. Vui lòng thử lại.');
    header('Location: login.php');
    exit();
}
?>
