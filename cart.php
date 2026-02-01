<?php
    require_once ('files/functions.php');
    
    // Handle update cart quantities
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
        if (isset($_POST['quantities']) && is_array($_POST['quantities'])) {
            foreach ($_POST['quantities'] as $product_id => $qty) {
                $qty = (int)$qty;
                if ($qty > 0 && isset($_SESSION['cart'])) {
                    foreach ($_SESSION['cart'] as $key => $item) {
                        if ((int)$item['pro']['id'] == $product_id) {
                            $_SESSION['cart'][$key]['quantity'] = $qty;
                            break;
                        }
                    }
                } elseif ($qty <= 0 && isset($_SESSION['cart'])) {
                    // Remove if quantity is 0 or less
                    foreach ($_SESSION['cart'] as $key => $item) {
                        if ((int)$item['pro']['id'] == $product_id) {
                            unset($_SESSION['cart'][$key]);
                            break;
                        }
                    }
                    $_SESSION['cart'] = array_values($_SESSION['cart']);
                }
            }
        }
        header('Location: cart.php');
        exit;
    }
    
    require_once ('files/header.php');

    $cart_items = [];
    $_SESSION['cart'];
    if(isset($_SESSION['cart'])) {
        $cart_items = $_SESSION['cart'];
    }
    
    // Calculate total
    $total = 0;
    foreach ($cart_items as $item) {
        $total += $item['pro']['price'] * $item['quantity'];
    }
?>


 <div class="page-title-overlap bg-dark pt-4">
        <div class="container d-lg-flex justify-content-between py-2 py-lg-3">
          <div class="order-lg-2 mb-3 mb-lg-0 pt-lg-2">
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb breadcrumb-light flex-lg-nowrap justify-content-center justify-content-lg-start">
                <li class="breadcrumb-item"><a class="text-nowrap" href="index-2.html"><i class="ci-home"></i>Trang chủ</a></li>
                </li>
                <li class="breadcrumb-item text-nowrap active" aria-current="page">Giỏ hàng</li>
              </ol>
            </nav>
          </div>
          <div class="order-lg-1 pe-lg-4 text-center text-lg-start">
            <h1 class="h3 text-light mb-0">Giỏ hàng của bạn</h1>
          </div>
        </div>
      </div>
      <div class="container pb-5 mb-2 mb-md-4">
        <div class="row">
          <!-- List of items-->
          <section class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center pt-3 pb-4 pb-sm-5 mt-1">
              <h2 class="h6 text-light mb-0">Sản phẩm</h2><a class="btn btn-outline-primary btn-sm ps-2" href="shop.php"><i class="ci-arrow-left me-2"></i>Tiếp tục mua sắm</a>
            </div>

            <form method="POST" id="cart-form">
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
                  <div class="fs-sm"><span class="text-muted me-2">ĐƠN GIÁ:</span><?= number_format($item['pro']['price']) ?>₫</div>
                  <div class="fs-lg text-accent pt-2" data-price="<?= $item['pro']['price'] ?>"><?= number_format($item['pro']['price'] * $item['quantity']) ?>₫</div>
                </div>
              </div>
              <div class="pt-2 pt-sm-0 ps-sm-3 mx-auto mx-sm-0 text-center text-sm-start" style="max-width: 9rem;">
                <label class="form-label" for="qty_<?= $item['pro']['id'] ?>">Số lượng</label>
                <input class="form-control qty-input" type="number" name="quantities[<?= $item['pro']['id'] ?>]" id="qty_<?= $item['pro']['id'] ?>" min="1" value="<?= $item['quantity'] ?? 1 ?>" data-price="<?= $item['pro']['price'] ?>" data-subtotal="qty_subtotal_<?= $item['pro']['id'] ?>">
                <a class="btn btn-link px-0 text-danger" href="cart-process-remove.php?id=<?= $item['pro']['id'] ?>"><i class="ci-close-circle me-2"></i><span class="fs-sm">Xóa</span></a>
              </div>
            </div>
            <?php }?>
            
            <button class="btn btn-outline-accent d-block w-100 mt-4" type="submit" name="update_cart" value="1"><i class="ci-loading fs-base me-2"></i>Cập nhật giỏ hàng</button>
            </form>
          </section>
          <!-- Sidebar-->
          <aside class="col-lg-4 pt-4 pt-lg-0 ps-xl-5">
            <div class="bg-white rounded-3 shadow-lg p-4">
              <div class="py-2 px-xl-2">
                <div class="text-center mb-4 pb-3 border-bottom">
                  <h2 class="h6 mb-3 pb-1">Tổng tạm</h2>
                  <h3 class="fw-normal" id="total-price"><?= number_format($total) ?>₫</h3>
                </div>
                <div class="mb-3 mb-4">
                  <label class="form-label mb-3" for="order-comments"><span class="badge bg-info fs-xs me-2">Ghi chú</span><span class="fw-medium">Ghi chú thêm</span></label>
                  <textarea class="form-control" rows="6" id="order-comments"></textarea>
                </div>
                <div class="accordion" id="order-options">
                  <div class="accordion-item">
                    <h3 class="accordion-header"><a class="accordion-button" href="#promo-code" role="button" data-bs-toggle="collapse" aria-expanded="true" aria-controls="promo-code">Áp dụng mã giảm giá</a></h3>
                    <div class="accordion-collapse collapse show" id="promo-code" data-bs-parent="#order-options">
                      <form class="accordion-body needs-validation" method="post" novalidate>
                        <div class="mb-3">
                          <input class="form-control" type="text" placeholder="Mã giảm giá" required>
                          <div class="invalid-feedback">Vui lòng nhập mã giảm giá.</div>
                        </div>
                        <button class="btn btn-outline-primary d-block w-100" type="submit">Áp dụng mã</button>
                      </form>
                    </div>
                  </div>
               
                  </div>
                </div><a class="btn btn-primary btn-shadow d-block w-100 mt-4" href="checkout.php"><i class="ci-card fs-lg me-2"></i>Tiến hành thanh toán</a>
              </div>
            </div>
          </aside>
        </div>
      </div>







<script>
// Update total when quantity changes
document.querySelectorAll('.qty-input').forEach(input => {
    input.addEventListener('change', function() {
        const price = parseFloat(this.dataset.price);
        const qty = parseInt(this.value) || 1;
        const subtotal = price * qty;
        
        // Update total
        let total = 0;
        document.querySelectorAll('.qty-input').forEach(inp => {
            const p = parseFloat(inp.dataset.price);
            const q = parseInt(inp.value) || 1;
            total += p * q;
        });
        document.getElementById('total-price').textContent = new Intl.NumberFormat('vi-VN').format(total) + '₫';
    });
});
</script>

<?php
    require_once ('files/footer.php');
 


?>
