<?php
        require_once ('files/functions.php');
        
        // Check if user is logged in
        if (!isset($_SESSION['user'])) {
            header('Location: login.php');
            exit;
        }
        
        $order_id = $_SESSION['last_order_id'] ?? 'N/A';
        $order_total = $_SESSION['last_order_total'] ?? 0;
        
        require_once ('files/header.php');
?>

<div class="container pb-5 mb-sm-4">
        <div class="pt-5">
          <div class="card py-3 mt-sm-3">
            <div class="card-body text-center">
              <h2 class="h4 pb-3">Cảm ơn bạn đã đặt hàng!</h2>
              <p class="fs-sm mb-2">Đơn hàng của bạn đã được đặt và sẽ được xử lý trong thời gian sớm nhất.</p>
              <p class="fs-sm mb-2">Mã đơn hàng của bạn là <span class='fw-medium'>#<?php echo $order_id; ?></span></p>
              <p class="fs-sm mb-2">Tổng tiền: <span class='fw-medium'><?php echo number_format($order_total); ?>₫</span></p>
              <p class="fs-sm">Bạn sẽ sớm nhận được email xác nhận đơn hàng. <u>Bây giờ bạn có thể:</u></p>
              <a class="btn btn-secondary mt-3 me-3" href="shop.php">Quay lại mua sắm</a>
              <a class="btn btn-primary mt-3" href="account-orders.php"><i class="ci-location"></i>&nbsp;Đi đến đơn đặt hàng của tôi</a>
            </div>
          </div>
        </div>
      </div>

<?php
        require_once ('files/footer.php');

?>

