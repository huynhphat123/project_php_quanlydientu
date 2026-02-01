<?php
    require_once ('files/functions.php');
    protected_area();
    require_once ('files/header.php');

?>

<div class="page-title-overlap bg-dark pt-4">
        <div class="container d-lg-flex justify-content-between py-2 py-lg-3">
          <div class="order-lg-2 mb-3 mb-lg-0 pt-lg-2">
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb breadcrumb-light flex-lg-nowrap justify-content-center justify-content-lg-start">
                <li class="breadcrumb-item"><a class="text-nowrap" href="index-2.html"><i class="ci-home"></i>Trang chủ</a></li>
                <li class="breadcrumb-item text-nowrap"><a href="#">Tài khoản</a>
                </li>
                <li class="breadcrumb-item text-nowrap active" aria-current="page">Lịch sử đơn hàng</li>
              </ol>
            </nav>
          </div>
          <div class="order-lg-1 pe-lg-4 text-center text-lg-start">
            <h1 class="h3 text-light mb-0">Đơn đặt hàng của tôi</h1>
          </div>
        </div>
      </div>
      <div class="container pb-5 mb-2 mb-md-4">
        <div class="row">
            <?php require_once ('files/account-sidebar.php'); ?>
          <!-- Content  -->
          <section class="col-lg-8">
            <!-- Toolbar-->
            <div class="d-flex justify-content-between align-items-center pt-lg-2 pb-4 pb-lg-5 mb-lg-3">
              <div class="d-flex align-items-center">
               
               
              </div><a class="btn btn-primary btn-sm d-none d-lg-inline-block" href="logout.php"><i class="ci-sign-out me-2"></i>Đăng xuất</a>
            </div>
           
            <!-- Orders List -->
            <div>
              <?php
              global $conn;
              $user_id = $_SESSION['user']['id'];
              
              // Get user's orders
              $result = $conn->query("SELECT * FROM orders WHERE customer_id = $user_id ORDER BY created_at DESC");
              
              if ($result && $result->num_rows > 0) {
                while ($order = $result->fetch_assoc()) {
                  $status_text = $order['order_status'] == 0 ? 'Chờ xử lý' : 'Đã xử lý';
                  $status_badge = $order['order_status'] == 0 ? 'bg-warning' : 'bg-success';
                  $shipping = json_decode($order['shipping'], true);
                  $cart = json_decode($order['cart'], true);
                  $product_count = count($cart);
                  
                  echo '<div class="card mb-3">';
                  echo '<div class="card-body">';
                  echo '<div class="row align-items-center">';
                  
                  // Cột 1: Mã đơn
                  echo '<div class="col-md-2">';
                  echo '<h6 class="mb-0">Mã đơn</h6>';
                  echo '<p class="text-primary fw-bold mb-0">#' . $order['id'] . '</p>';
                  echo '</div>';
                  
                  // Cột 2: Ngày đặt
                  echo '<div class="col-md-3">';
                  echo '<h6 class="mb-0">Ngày đặt</h6>';
                  echo '<p class="text-muted small mb-0">' . date('d/m/Y H:i', $order['order_date']) . '</p>';
                  echo '</div>';
                  
                  // Cột 3: Tổng tiền & sản phẩm
                  echo '<div class="col-md-3">';
                  echo '<h6 class="mb-0">Tổng tiền</h6>';
                  echo '<p class="fw-bold mb-1">' . number_format($order['total_price']) . '₫</p>';
                  echo '<small class="text-muted">' . $product_count . ' sản phẩm</small>';
                  echo '</div>';
                  
                  // Cột 4: Trạng thái
                  echo '<div class="col-md-2">';
                  echo '<span class="badge ' . $status_badge . ' w-100 text-center py-2">' . $status_text . '</span>';
                  echo '</div>';
                  
                  // Cột 5: Chi tiết
                  echo '<div class="col-md-2 text-end">';
                  echo '<button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#orderDetail' . $order['id'] . '">Chi tiết</button>';
                  echo '</div>';
                  
                  echo '</div>';
                  echo '</div>';
                  
                  // Collapse Detail
                  echo '<div class="collapse" id="orderDetail' . $order['id'] . '">';
                  echo '<div class="card-body border-top">';
                  
                  // Thông tin giao hàng
                  echo '<div class="row mb-4">';
                  echo '<div class="col-md-6">';
                  echo '<h6 class="fw-bold mb-3">Thông tin giao hàng</h6>';
                  echo '<p class="mb-2"><strong>Người nhận:</strong><br>' . $shipping['first_name'] . ' ' . $shipping['last_name'] . '</p>';
                  echo '<p class="mb-2"><strong>Địa chỉ:</strong><br>' . $shipping['address'] . '</p>';
                  echo '<p class="mb-2"><strong>Số điện thoại:</strong><br>' . $shipping['phone_number'] . '</p>';
                  if (!empty($shipping['notes'])) {
                    echo '<p class="mb-2"><strong>Ghi chú:</strong><br>' . $shipping['notes'] . '</p>';
                  }
                  echo '</div>';
                  
                  // Sản phẩm
                  echo '<div class="col-md-6">';
                  echo '<h6 class="fw-bold mb-3">Sản phẩm đặt hàng</h6>';
                  echo '<table class="table table-sm table-borderless">';
                  
                  foreach ($cart as $item) {
                    $subtotal = $item['pro']['price'] * $item['quantity'];
                    echo '<tr>';
                    echo '<td class="ps-0">' . $item['pro']['name'] . '</td>';
                    echo '<td class="text-end">x' . $item['quantity'] . '</td>';
                    echo '<td class="text-end fw-bold">' . number_format($subtotal) . '₫</td>';
                    echo '</tr>';
                  }
                  
                  echo '</table>';
                  echo '<hr class="my-2">';
                  echo '<div class="d-flex justify-content-between align-items-center">';
                  echo '<span class="fw-bold">Tổng cộng:</span>';
                  echo '<span class="text-primary fw-bold fs-5">' . number_format($order['total_price']) . '₫</span>';
                  echo '</div>';
                  echo '</div>';
                  echo '</div>';
                  
                  echo '</div>';
                  echo '</div>';
                  echo '</div>';
                }
              } else {
                echo '<div class="alert alert-info">';
                echo '<strong>Không có đơn hàng nào.</strong> Bạn chưa đặt hàng. <a href="shop.php">Bắt đầu mua sắm ngay!</a>';
                echo '</div>';
              }
              ?>
            </div>
          </section>
        </div>
      </div>

      <?php
        include_once ('files/footer.php');
      
      ?>
      