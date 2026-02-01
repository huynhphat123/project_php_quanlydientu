<?php
require_once ('files/functions.php');
require_admin();

$id = $_GET['id'] ?? 0;
if ($id <= 0 || $id == $_SESSION['user']['id']) {
    alert('danger', 'Không thể xóa tài khoản này.');
    header('Location: admin-manage-admins.php');
    die();
}

global $conn;
$sql = "DELETE FROM users WHERE id = $id AND role = 'admin'";
if ($conn->query($sql)) {
    alert('success', 'Xóa admin thành công.');
} else {
    alert('danger', 'Không thể xóa admin.');
}

header('Location: admin-manage-admins.php');
die();
?>
