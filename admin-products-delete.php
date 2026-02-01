<?php
require_once ('files/functions.php');
require_admin();

$id = $_GET['id'] ?? 0;

if ($id <= 0) {
    alert('danger', 'ID sản phẩm không hợp lệ.');
    header('Location: admin-products.php');
    exit();
}

global $conn;
$sql = "DELETE FROM products WHERE id = $id";

if ($conn->query($sql)) {
    alert('success', 'Xóa sản phẩm thành công.');
} else {
    alert('danger', 'Lỗi khi xóa: ' . $conn->error);
}

header('Location: admin-products.php');
exit();
?>
