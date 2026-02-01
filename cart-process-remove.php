<?php
    require_once ('files/functions.php');

    $id = (int) ($_GET['id'] ?? 0);
    
    if($id > 0 && isset($_SESSION['cart'])){

        foreach($_SESSION['cart'] as $key => $v) {
            if($v['pro']['id'] == $id) {
                unset($_SESSION['cart'][$key]);
                break;
            }
        }
    }

    alert('success','Xóa sản phẩm khỏi giỏ hàng thành công!');
    header('Location: shop.php');

?>
