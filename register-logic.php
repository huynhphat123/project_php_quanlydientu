<?php
    require_once ('files/functions.php');


$email = trim($_POST['email']);
$password = trim($_POST['password']);
$confirm_password = trim($_POST['confirm_password']);
$phone_number = trim($_POST['phone_number']);
$last_name = trim($_POST['last_name']);
$first_name = trim($_POST['first_name']);

// Kiểm tra email đã tồn tại chưa
$sql = "SELECT * FROM users WHERE email='$email'";
$result = $conn -> query($sql);

if($result->num_rows > 0){
    alert('danger', 'Đã có người dùng có dùng địa chỉ email này.');
    header('Location: login.php');
    die();
}

// Kiểm tra mật khẩu có khớp không
if($password != $confirm_password){
    alert('danger', 'Mật khẩu không khớp, vui lòng thử lại.');
    header('Location: login.php');
    die();
}
$password_hash = password_hash($password, PASSWORD_DEFAULT);
$created = time();

$sql = "INSERT INTO users 
(first_name, last_name, email, phone_number, password, role,created) 
VALUES ('$first_name', '$last_name', '$email', '$phone_number', '$password_hash', 'customer','$created')";

if($conn -> query($sql)){
    alert('success', 'Đăng ký thành công. Bây giờ bạn có thể đăng nhập.');
    header('Location: login.php');
    die();
    } else {
    alert('danger', 'Đăng ký không thành công. Vui lòng thử lại.');
    header('Location: login.php');
    die();
}

die();
?>
