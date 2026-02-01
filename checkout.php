<?php
    require_once ('files/functions.php');   

      if (!isset($_SESSION['user'])) {
        alert('warning', 'Vui lòng đăng nhập để tiếp tục thanh toán!');
        header('Location: login.php');
        die();
    }


    require_once ('files/header.php');



    $cart_items = [];
    if(isset($_SESSION['cart'])) {
        $cart_items = $_SESSION['cart'];
    }

        $user = $_SESSION['user'];
?>
  <div class="page-title-overlap bg-dark pt-4">
        <div class="container d-lg-flex justify-content-between py-2 py-lg-3">
          <div class="order-lg-2 mb-3 mb-lg-0 pt-lg-2">
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb breadcrumb-light flex-lg-nowrap justify-content-center justify-content-lg-start">
                <li class="breadcrumb-item"><a class="text-nowrap" href="index-2.html"><i class="ci-home"></i>Trang chủ</a></li>
                
                </li>
                <li class="breadcrumb-item text-nowrap active" aria-current="page">Thanh toán</li>
              </ol>
            </nav>
          </div>
          <div class="order-lg-1 pe-lg-4 text-center text-lg-start">
            <h1 class="h3 text-light mb-0">Thanh toán</h1>
          </div>
        </div>
      </div>
      <div class="container pb-5 mb-2 mb-md-4">
        <div class="row">
          <section class="col-lg-8">
           <form action="submit-order.php" method="post">
             <!-- Steps-->
            <div class="steps steps-light pt-2 pb-3 mb-5"><a class="step-item active" href="cart.php">
                <div class="step-progress"><span class="step-count">1</span></div>
                <div class="step-label"><i class="ci-cart"></i>Giỏ hàng</div></a><a class="step-item active current" href="checkout.php">
                <div class="step-progress"><span class="step-count">2</span></div>
                <div class="step-label"><i class="ci-user-circle"></i>Kiểm tra giỏ hàng</div></a><a class="step-item" href="#">
                <div class="step-progress"><span class="step-count">3</span></div>
                <div class="step-label"><i class="ci-check-circle"></i>Xác nhận đơn hàng</div></a></div>
            <!-- Autor info-->
            <div class="d-sm-flex justify-content-between align-items-center bg-secondary p-4 rounded-3 mb-grid-gutter">
              <div class="d-flex align-items-center">
                <div class="img-thumbnail rounded-circle position-relative flex-shrink-0"><span class="badge bg-warning position-absolute end-0 mt-n2" data-bs-toggle="tooltip" title="Reward points"><?= $user['id'] ?></span><img class="rounded-circle" src="img/user.png" width="90" alt="Susan Gardner"></div>
                <div class="ps-3">
                  <h3 class="fs-base mb-0"><?= $user['first_name'] . " " . $user['last_name'] ?></h3><span class="text-accent fs-sm"><?= $user['email'] ?></span>
                </div>
              </div><a class="btn btn-light btn-sm btn-shadow mt-3 mt-sm-0" href="account-profile.php"><i class="ci-edit me-2"></i>Edit profile</a>
            </div>
            <!-- Shipping address-->
            <h2 class="h6 pt-1 pb-3 mb-3 border-bottom">Địa chỉ giao hàng</h2>
            <div class="row">
              <div class="col-sm-6">
                <div class="mb-3">
                    <?= text_input([
                        'name' => 'first_name',
                        'label' => 'Tên',
                        'attributes' => 'required',
                        'value' => $user['first_name']
                    ])?>
                </div>
              </div>
              <div class="col-sm-6">
                <div class="mb-3">
                    <?= text_input([
                        'name' => 'last_name',
                        'label' => 'Họ',
                        'attributes' => 'required',
                        'value' => $user['last_name']
                    ])?>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-sm-6">
                <div class="mb-3">
                    <?= text_input([
                        'name' => 'phone_number',
                        'label' => 'Số điện thoại',
                        'attributes' => 'required',
                    ])?>
                </div>
              </div>
              <div class="col-sm-6">
                <div class="mb-3">
                    <?= text_input([
                        'name' => 'address',
                        'label' => 'Địa chỉ',
                        'attributes' => 'required',
                    ])?>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-sm-12">
                <div class="mb-3">
                  <label class="form-label">Ghi chú thêm</label>
                  <textarea class="form-control" name="notes" rows="3" placeholder="Ghi chú cho đơn hàng..."></textarea>
                </div>
              </div>
            </div>
            <!-- Navigation (desktop)-->
            <div class="d-none d-lg-flex pt-4 mt-3">
              <div class="w-50 pe-3"><a class="btn btn-secondary d-block w-100" href="cart.php"><i class="ci-arrow-left mt-sm-0 me-1"></i><span class="d-none d-sm-inline">Quay lại giỏ hàng</span><span class="d-inline d-sm-none">Quay lại</span></a></div>
              <div class="w-50 ps-2"><button type="submit" class="btn btn-primary d-block w-100"><span class="d-none d-sm-inline">Đặt hàng</span><span class="d-inline d-sm-none">Đặt hàng</span><i class="ci-arrow-right mt-sm-0 ms-1"></i></button></div>
            </div>
           </form>
          </section>
          <!-- Sidebar-->
          <aside class="col-lg-4 pt-4 pt-lg-0 ps-xl-5">
            <div class="bg-white rounded-3 shadow-lg p-4 ms-lg-auto">
              <div class="py-2 px-xl-2">
                <div class="widget mb-3">
                  <h2 class="widget-title text-center">Tóm tắt đơn hàng</h2>
                  <?php foreach ($cart_items as $item) { ?>
                  <div class="d-flex align-items-center pb-2 border-bottom"><a class="d-block flex-shrink-0" href="product.php?id=<?= $item['pro']['id'] ?>"><img src="<?= get_product_thumb($item['pro']['photos']) ?>" width="64" alt="Product"></a>
                    <div class="ps-2">
                      <h6 class="widget-product-title"><a href="product.php?id=<?= $item['pro']['id'] ?>"><?= substr($item['pro']['name'], 0, 30) ?>...</a></h6>
                      <div class="widget-product-meta"><span class="text-accent me-2"><?= number_format($item['pro']['price']) ?>₫</span><span class="text-muted">x <?= $item['quantity'] ?></span></div>
                    </div>
                  </div>
                  <?php } ?>
                </div>
                  <ul class="list-unstyled fs-sm pb-2 border-bottom">
                  <li class="d-flex justify-content-between align-items-center"><span class="me-2">Tổng tạm:</span><span class="text-end"><?php 
                    $total = 0;
                    foreach ($cart_items as $item) { $total += $item['pro']['price'] * $item['quantity']; }
                    echo number_format($total) . '₫'; ?></span></li>
                  <li class="d-flex justify-content-between align-items-center"><span class="me-2">Vận chuyển:</span><span class="text-end">—</span></li>
                  <li class="d-flex justify-content-between align-items-center"><span class="me-2">Giảm giá:</span><span class="text-end">—</span></li>
                </ul>
                <h3 class="fw-normal text-center my-4"><?= number_format($total) ?>₫</h3>
              </div>
            </div>
          </aside>
        </div>
        <!-- Navigation (mobile)-->
        <div class="row d-lg-none">
          <div class="col-lg-8">
            <div class="d-flex pt-4 mt-3">
              <div class="w-50 pe-3"><a class="btn btn-secondary d-block w-100" href="cart.php"><i class="ci-arrow-left mt-sm-0 me-1"></i><span class="d-none d-sm-inline">Quay lại giỏ hàng</span><span class="d-inline d-sm-none">Quay lại</span></a></div>
              <div class="w-50 ps-2"><button type="submit" form="checkout-form" class="btn btn-primary d-block w-100"><span class="d-none d-sm-inline">Đặt hàng</span><span class="d-inline d-sm-none">Đặt hàng</span><i class="ci-arrow-right mt-sm-0 ms-1"></i></button></div>
            </div>
          </div>
        </div>
      </div>











<?php
    require_once ('files/footer.php');
 


?>