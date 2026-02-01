<?php
require_once ('files/header.php');
require_once('files/functions.php');

// Build query optionally filtered by category
$where = '';
$page_title = 'Sản phẩm mới nhất';
if (isset($_GET['category_id']) && !empty($_GET['category_id'])) {
  $cat_id = (int)$_GET['category_id'];
  $where = "WHERE products.category_id = $cat_id";
  $cat = db_select('categories', "id = $cat_id");
  if (!empty($cat)) {
    $page_title = htmlspecialchars($cat[0]['name']);
  }
} elseif (isset($_GET['category']) && !empty($_GET['category'])) {
  global $conn;
  $cat_safe = $conn->real_escape_string($_GET['category']);
  $cat_rows = db_select('categories', "name LIKE '%" . $cat_safe . "%'");
  if (!empty($cat_rows)) {
    $cat_id = (int)$cat_rows[0]['id'];
    $where = "WHERE products.category_id = $cat_id";
    $page_title = htmlspecialchars($cat_rows[0]['name']);
  }
}

$sql = "SELECT products.*, categories.name AS category FROM products LEFT JOIN categories ON products.category_id = categories.id $where ORDER BY products.id DESC LIMIT 8";
$result = $conn->query($sql);
$products = [];
if($result && $result->num_rows > 0) {
  while($row = $result->fetch_assoc()) {
    $products[] = $row;
  }
}
?>
  <!-- Hero slider-->
      <section class="tns-carousel tns-controls-lg">
        <div class="tns-carousel-inner" data-carousel-options="{&quot;mode&quot;: &quot;gallery&quot;, &quot;responsive&quot;: {&quot;0&quot;:{&quot;nav&quot;:true, &quot;controls&quot;: false},&quot;992&quot;:{&quot;nav&quot;:false, &quot;controls&quot;: true}}}">
          <!-- Item-->
          <div class="px-lg-5" style="background-color: #3aafd2;">
            <div class="d-lg-flex justify-content-between align-items-center ps-lg-4"><img class="d-block order-lg-2 me-lg-n5 flex-shrink-0" src="img/home/hero-slider/01.jpg" alt="Summer Collection">
              <div class="position-relative mx-auto me-lg-n5 py-5 px-4 mb-lg-5 order-lg-1" style="max-width: 42rem; z-index: 10;">
                <div class="pb-lg-5 mb-lg-5 text-center text-lg-start text-lg-nowrap">
                  <h3 class="h2 text-light fw-light pb-1 from-start">Has just arrived!</h3>
                  <h2 class="text-light display-5 from-start delay-1">Huge Summer Collection</h2>
                  <p class="fs-lg text-light pb-3 from-start delay-2">Swimwear, Tops, Shorts, Sunglasses &amp; much more...</p>
                  <div class="d-table scale-up delay-4 mx-auto mx-lg-0"><a class="btn btn-primary" href="shop-grid-ls.html">Shop Now<i class="ci-arrow-right ms-2 me-n1"></i></a></div>
                </div>
              </div>
            </div>
          </div>
          <!-- Item-->
          <div class="px-lg-5" style="background-color: #f5b1b0;">
            <div class="d-lg-flex justify-content-between align-items-center ps-lg-4"><img class="d-block order-lg-2 me-lg-n5 flex-shrink-0" src="img/home/hero-slider/02.jpg" alt="Women Sportswear">
              <div class="position-relative mx-auto me-lg-n5 py-5 px-4 mb-lg-5 order-lg-1" style="max-width: 42rem; z-index: 10;">
                <div class="pb-lg-5 mb-lg-5 text-center text-lg-start text-lg-nowrap">
                  <h3 class="h2 text-light fw-light pb-1 from-bottom">Hurry up! Limited time offer.</h3>
                  <h2 class="text-light display-5 from-bottom delay-1">Women Sportswear Sale</h2>
                  <p class="fs-lg text-light pb-3 from-bottom delay-2">Sneakers, Keds, Sweatshirts, Hoodies &amp; much more...</p>
                  <div class="d-table scale-up delay-4 mx-auto mx-lg-0"><a class="btn btn-primary" href="shop-grid-ls.html">Shop Now<i class="ci-arrow-right ms-2 me-n1"></i></a></div>
                </div>
              </div>
            </div>
          </div>
          <!-- Item-->
          <div class="px-lg-5" style="background-color: #eba170;">
            <div class="d-lg-flex justify-content-between align-items-center ps-lg-4"><img class="d-block order-lg-2 me-lg-n5 flex-shrink-0" src="img/home/hero-slider/03.jpg" alt="Men Accessories">
              <div class="position-relative mx-auto me-lg-n5 py-5 px-4 mb-lg-5 order-lg-1" style="max-width: 42rem; z-index: 10;">
                <div class="pb-lg-5 mb-lg-5 text-center text-lg-start text-lg-nowrap">
                  <h3 class="h2 text-light fw-light pb-1 from-top">Complete your look with</h3>
                  <h2 class="text-light display-5 from-top delay-1">New Men's Accessories</h2>
                  <p class="fs-lg text-light pb-3 from-top delay-2">Hats &amp; Caps, Sunglasses, Bags &amp; much more...</p>
                  <div class="d-table scale-up delay-4 mx-auto mx-lg-0"><a class="btn btn-primary" href="shop-grid-ls.html">Shop Now<i class="ci-arrow-right ms-2 me-n1"></i></a></div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
<!-- Products grid (Latest products)-->
<section class="container pt-5 pb-5 mb-md-3">
  <h2 class="h3 text-center mb-5">Sản phẩm mới nhất</h2>
  <div class="row pt-2 mx-n2">
    <?php if($products): ?>
      <?php foreach($products as $product): ?>
        <!-- Product-->
        <div class="col-lg-3 col-md-4 col-sm-6 px-2 mb-4">
          <div class="card product-card">
            <a href="wishlist-add.php?id=<?= $product['id'] ?>" class="btn-wishlist btn-sm" type="button" data-bs-toggle="tooltip" data-bs-placement="left" title="Add to wishlist"><i class="ci-heart"></i></a>
            <a class="card-img-top d-block overflow-hidden" href="product.php?id=<?= $product['id'] ?>">
              <img src="<?= get_product_thumb($product['photos'])?>" alt="<?= $product['name'] ?>">
            </a>
            <div class="card-body py-2">
              <a class="product-meta d-block fs-xs pb-1" href="#"><?= $product['category'] ?></a>
              <h3 class="product-title fs-sm"><a href="product.php?id=<?= $product['id'] ?>"><?= substr($product['name'], 0, 40) ?></a></h3>
              <div class="d-flex justify-content-between">
                <div class="product-price"><span class="text-accent"><?= number_format($product['price']) ?>₫</span></div>
                <div class="star-rating">
                  <i class="star-rating-icon ci-star-filled active"></i>
                  <i class="star-rating-icon ci-star-filled active"></i>
                  <i class="star-rating-icon ci-star-filled active"></i>
                  <i class="star-rating-icon ci-star-filled active"></i>
                  <i class="star-rating-icon ci-star"></i>
                </div>
              </div>
            </div>
            <div class="card-body card-body-hidden">
              <a class="btn btn-primary btn-sm d-block w-100 mb-2" href="product.php?id=<?= $product['id'] ?>"><i class="ci-cart fs-sm me-1"></i>Xem chi tiết</a>
              <div class="text-center"><a class="nav-link-style fs-ms" href="product.php?id=<?= $product['id'] ?>"><i class="ci-eye align-middle me-1"></i>Quick view</a></div>
            </div>
          </div>
          <hr class="d-sm-none">
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <div class="col-12">
        <p class="text-center">Không có sản phẩm nào</p>
      </div>
    <?php endif; ?>
  </div>
  <div class="text-center pt-3"><a class="btn btn-outline-accent" href="shop.php">Xem thêm sản phẩm<i class="ci-arrow-right ms-1"></i></a></div>
</section>

<?php
require_once ('files/footer.php');
?>
