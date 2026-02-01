<?php
    require_once ('files/functions.php');
    require_once ('files/header.php');

?>

<div class="page-title-overlap bg-dark pt-4">
        <div class="container d-lg-flex justify-content-between py-2 py-lg-3">
          <div class="order-lg-2 mb-3 mb-lg-0 pt-lg-2">
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb breadcrumb-light flex-lg-nowrap justify-content-center justify-content-lg-start">
                <li class="breadcrumb-item"><a class="text-nowrap" href="index.php"><i class="ci-home"></i>Trang chủ</a></li>
                <li class="breadcrumb-item text-nowrap active" aria-current="page">Danh sách yêu thích</li>
              </ol>
            </nav>
          </div>
          <div class="order-lg-1 pe-lg-4 text-center text-lg-start">
            <h1 class="h3 text-light mb-0">Danh sách yêu thích của tôi</h1>
          </div>
        </div>
      </div>
      <div class="container pb-5 mb-2 mb-md-4">
        <div class="row">
          <!-- Content  -->
          <section class="col-lg-12">
            <!-- Toolbar-->
            <div class="d-flex justify-content-between align-items-center pt-lg-2 pb-4 pb-lg-5 mb-lg-3">
              <div class="d-flex align-items-center">
               
               
              </div><a class="btn btn-primary btn-sm" href="shop.php"><i class="ci-arrow-left me-2"></i>Tiếp tục mua sắm</a>
            </div>
           
            <!-- Wishlist Items -->
            <div>
              <?php
              $wishlist = $_SESSION['wishlist'] ?? [];
              
              if (!empty($wishlist)) {
                echo '<div class="row pt-2 mx-n2">';
                
                foreach ($wishlist as $product) {
                  echo '<div class="col-lg-3 col-md-4 col-sm-6 px-2 mb-4">';
                  echo '<div class="card product-card">';
                  echo '<a class="btn-wishlist btn-sm" href="wishlist-remove.php?id=' . $product['id'] . '" title="Xóa khỏi danh sách yêu thích" style="cursor: pointer;">';
                  echo '<i class="ci-heart" style="color: #e74c3c;"></i>';
                  echo '</a>';
                  echo '<a class="card-img-top d-block overflow-hidden" href="product.php?id=' . $product['id'] . '">';
                  echo '<img src="' . get_product_thumb($product['photos']) . '" alt="' . $product['name'] . '">';
                  echo '</a>';
                  echo '<div class="card-body py-2">';
                  echo '<h3 class="product-title fs-sm"><a href="product.php?id=' . $product['id'] . '">' . substr($product['name'], 0, 40) . '</a></h3>';
                  echo '<div class="d-flex justify-content-between">';
                  echo '<div class="product-price"><span class="text-accent">' . number_format($product['price']) . '₫</span></div>';
                  echo '</div>';
                  echo '</div>';
                  echo '<div class="card-footer p-2">';
                  echo '<a class="btn btn-sm btn-outline-primary w-100" href="cart-process-add.php?id=' . $product['id'] . '&quantity=1"><i class="ci-cart me-2"></i>Thêm vào giỏ</a>';
                  echo '</div>';
                  echo '</div>';
                  echo '</div>';
                }
                
                echo '</div>';
              } else {
                echo '<div class="alert alert-info">';
                echo '<strong>Danh sách yêu thích trống.</strong> <a href="shop.php">Khám phá sản phẩm</a> và thêm vào danh sách yêu thích!';
                echo '</div>';
              }
              ?>
            </div>
          </section>
        </div>
      </div>

<?php
        require_once ('files/footer.php');
      
?>
