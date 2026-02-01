<?php
    require_once ('files/functions.php');

    $product_id = (int) ($_POST['product_id'] ?? 0);
    $quantity = (int) ($_POST['quantity'] ?? 1);
    
    if($product_id > 0 && $quantity > 0 && isset($_SESSION['cart'])){
        foreach($_SESSION['cart'] as $key => $item) {
            if($item['pro']['id'] == $product_id) {
                $_SESSION['cart'][$key]['quantity'] = $quantity;
                break;
            }
        }
    }

    alert('success','Cập nhật giỏ hàng thành công!');
    header('Location: cart.php');

?>
