<?php
require_once('files/functions.php');

// Initialize wishlist in session
if (!isset($_SESSION['wishlist'])) {
    $_SESSION['wishlist'] = [];
}

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$referer = $_SERVER['HTTP_REFERER'] ?? 'index.php';

if ($product_id < 1) {
    header('Location: ' . $referer);
    exit;
}

// Get product
$product = get_product($product_id)['pro'];
if (!$product) {
    header('Location: ' . $referer);
    exit;
}

// Check if already in wishlist
$already_in_wishlist = false;
foreach ($_SESSION['wishlist'] as $item) {
    if ($item['id'] == $product_id) {
        $already_in_wishlist = true;
        break;
    }
}

if (!$already_in_wishlist) {
    $_SESSION['wishlist'][] = $product;
    alert('success', 'Sản phẩm đã được thêm vào danh sách yêu thích!');
} else {
    alert('warning', 'Sản phẩm đã có trong danh sách yêu thích!');
}

header('Location: ' . $referer);
exit;
?>
