<?php
require_once('files/functions.php');

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$referer = $_SERVER['HTTP_REFERER'] ?? 'account-wishlist.php';

if ($product_id < 1) {
    header('Location: ' . $referer);
    exit;
}

// Remove from wishlist
if (isset($_SESSION['wishlist'])) {
    $_SESSION['wishlist'] = array_filter($_SESSION['wishlist'], function($item) use ($product_id) {
        return $item['id'] != $product_id;
    });
    $_SESSION['wishlist'] = array_values($_SESSION['wishlist']); // Reset array keys
}

alert('info', 'Sản phẩm đã được xóa khỏi danh sách yêu thích!');
header('Location: ' . $referer);
exit;
?>
