<?php
        require_once ('files/functions.php');  

        // Khởi tạo shipping array nếu chưa tồn tại
        if(!isset($_SESSION['shipping'])) {
            $_SESSION['shipping'] = [];
        }

        if(isset($_POST['last_name'])) {
            $_SESSION['shipping']['first_name'] = $_POST['first_name'];
            $_SESSION['shipping']['last_name'] = $_POST['last_name'];
            $_SESSION['shipping']['address'] = $_POST['address'];
            $_SESSION['shipping']['phone_number'] = $_POST['phone_number'];
        }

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
                <li class="breadcrumb-item text-nowrap"><a href="shop-grid-ls.html">Shop</a>
                </li>
                <li class="breadcrumb-item text-nowrap active" aria-current="page">Checkout</li>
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
                <div class="step-label"><i class="ci-cart"></i>Giỏ hàng</div></a>
                <a class="step-item active current" href="checkout.php">
                    <div class="step-progress"><span class="step-count">2</span></div>
                    <div class="step-label"><i class="ci-user-circle"></i>Kiểm tra giỏ hàng</div>
                </a>
                 <a class="step-item active current" href="checkout.php">
                    <div class="step-progress"><span class="step-count">3</span></div>
                    <div class="step-label"><i class="ci-check-circle"></i>Xác nhận đơn hàng</div>
                </a>
                
                
        </div>
         
            <!-- Shipping address-->
            <h2 class="h6 pt-1 pb-3 mb-3 border-bottom">Địa chỉ giao hàng</h2>
          
           
            <div class="form-check">
              <input class="form-check-input" type="checkbox" checked id="same-address">
              <label class="form-check-label" for="same-address">Xem lại đơn hàng</label>
                  <?php
                foreach ($cart_items as $key => $item) {
                
              
            
            ?>

            <!-- Item-->
            <div class="d-sm-flex justify-content-between align-items-center my-2 pb-3 border-bottom">
              <div class="d-block d-sm-flex align-items-center text-center text-sm-start"><a class="d-inline-block flex-shrink-0 mx-auto me-sm-4" 
              href="product.php?id=<?= $item['pro']['id'] ?>">
                <img src="<?= get_product_thumb($item['pro']['photos'])?>" width="160" alt="Product"></a>
                <div class="pt-2">
                  <h3 class="product-title fs-base mb-2"><a href="product.php?id=<?= $item['pro']['id'] ?>"><?= substr($item['pro']['name'],0, 1000) ?></a></h3>
                  <div class="fs-sm"><span class="text-muted me-2">ĐƠN GIÁ:</span><?= $item['pro']['price'] ?></div>
                  <div class="fs-lg text-accent pt-2"><?= $item['pro']['price'] * $item['quantity'] ?></div>
                </div>
              </div>
              
            </div>
            <?php }?>
            </div>
            <!-- Navigation (desktop)-->
            <div class="d-none d-lg-flex pt-4 mt-3">
              <div class="w-50 pe-3"><a class="btn btn-secondary d-block w-100" href="cart.php"><i class="ci-arrow-left mt-sm-0 me-1"></i><span class="d-none d-sm-inline">Quay lại giỏ hàng</span><span class="d-inline d-sm-none">Quay</span></a></div>
              <div class="w-50 ps-2"><button type="submit" class="btn btn-primary d-block w-100" href="checkout-shipping.html"><span class="d-none d-sm-inline">Gửi đơn hàng</span><span class="d-inline d-sm-none">Tiếp</span><i class="ci-arrow-right mt-sm-0 ms-1"></i></button></div>
            </div>
           </form>
          </section>
          <!-- Sidebar-->
          <aside class="col-lg-4 pt-4 pt-lg-0 ps-xl-5">
            <div class="bg-white rounded-3 shadow-lg p-4 ms-lg-auto">
              <div class="py-2 px-xl-2">
                <div class="widget mb-3">
                  <h2 class="widget-title text-center">Tóm tắt đơn hàng</h2>
                  <div class="d-flex align-items-center pb-2 border-bottom"><a class="d-block flex-shrink-0" href="shop-single-v1.html"><img src="img/shop/cart/widget/01.jpg" width="64" alt="Product"></a>
                    <div class="ps-2">
                      <h6 class="widget-product-title"><a href="shop-single-v1.html">Women Colorblock Sneakers</a></h6>
                      <div class="widget-product-meta"><span class="text-accent me-2">$150.<small>00</small></span><span class="text-muted">x 1</span></div>
                    </div>
                  </div>
                  <div class="d-flex align-items-center py-2 border-bottom"><a class="d-block flex-shrink-0" href="shop-single-v1.html"><img src="img/shop/cart/widget/02.jpg" width="64" alt="Product"></a>
                    <div class="ps-2">
                      <h6 class="widget-product-title"><a href="shop-single-v1.html">TH Jeans City Backpack</a></h6>
                      <div class="widget-product-meta"><span class="text-accent me-2">$79.<small>50</small></span><span class="text-muted">x 1</span></div>
                    </div>
                  </div>
                  <div class="d-flex align-items-center py-2 border-bottom"><a class="d-block flex-shrink-0" href="shop-single-v1.html"><img src="img/shop/cart/widget/03.jpg" width="64" alt="Product"></a>
                    <div class="ps-2">
                      <h6 class="widget-product-title"><a href="shop-single-v1.html">3-Color Sun Stash Hat</a></h6>
                      <div class="widget-product-meta"><span class="text-accent me-2">$22.<small>50</small></span><span class="text-muted">x 1</span></div>
                    </div>
                  </div>
                  <div class="d-flex align-items-center py-2 border-bottom"><a class="d-block flex-shrink-0" href="shop-single-v1.html"><img src="img/shop/cart/widget/04.jpg" width="64" alt="Product"></a>
                    <div class="ps-2">
                      <h6 class="widget-product-title"><a href="shop-single-v1.html">Cotton Polo Regular Fit</a></h6>
                      <div class="widget-product-meta"><span class="text-accent me-2">$9.<small>00</small></span><span class="text-muted">x 1</span></div>
                    </div>
                  </div>
                </div>
                  <ul class="list-unstyled fs-sm pb-2 border-bottom">
                  <li class="d-flex justify-content-between align-items-center"><span class="me-2">Tổng tạm:</span><span class="text-end">$265.<small>00</small></span></li>
                  <li class="d-flex justify-content-between align-items-center"><span class="me-2">Vận chuyển:</span><span class="text-end">—</span></li>
                  <li class="d-flex justify-content-between align-items-center"><span class="me-2">Thuế:</span><span class="text-end">$9.<small>50</small></span></li>
                  <li class="d-flex justify-content-between align-items-center"><span class="me-2">Giảm giá:</span><span class="text-end">—</span></li>
                </ul>
                <h3 class="fw-normal text-center my-4">$274.<small>50</small></h3>
                <form class="needs-validation" method="post" novalidate>
                    <div class="mb-3">
                    <input class="form-control" type="text" placeholder="Mã giảm giá" required>
                    <div class="invalid-feedback">Vui lòng nhập mã giảm giá.</div>
                  </div>
                  <button class="btn btn-outline-primary d-block w-100" type="submit">Áp dụng mã</button>
                </form>
              </div>
            </div>
          </aside>
        </div>
        <!-- Navigation (mobile)-->
        <div class="row d-lg-none">
          <div class="col-lg-8">
            <div class="d-flex pt-4 mt-3">
              <div class="w-50 pe-3"><a class="btn btn-secondary d-block w-100" href="cart.php"><i class="ci-arrow-left mt-sm-0 me-1"></i><span class="d-none d-sm-inline">Back to Cart</span><span class="d-inline d-sm-none">Back</span></a></div>
              <div class="w-50 ps-2"><a class="btn btn-primary d-block w-100" href="checkout-shipping.html"><span class="d-none d-sm-inline">Proceed to Shipping</span><span class="d-inline d-sm-none">Next</span><i class="ci-arrow-right mt-sm-0 ms-1"></i></a></div>
            </div>
          </div>
        </div>
      </div>











<?php
    require_once ('files/footer.php');
 


?>
