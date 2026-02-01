<?php
    $id = 0;
    if(isset($_GET['id'])) {
        $id = ((int)($_GET['id']));
    }
    if($id < 1) {
        die('Product ID is invalid');
    }


    require_once('files/header.php');
   
   $data = get_product($id);
   $pro = $data['pro'];
   $cat = $data['cat'];

   if($pro == null) {
    die('Không tìm thấy sản phẩm');
   }
  // Allow products without a category (deleted or unset)
  if ($cat == null) {
    $cat = ['name' => 'Không có danh mục'];
  }


$image = get_product_photos($pro['photos']);



?>
 <div class="page-title-overlap bg-dark pt-4">
        <div class="container d-lg-flex justify-content-between py-2 py-lg-3">
          <div class="order-lg-2 mb-3 mb-lg-0 pt-lg-2">
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb breadcrumb-light flex-lg-nowrap justify-content-center justify-content-lg-start">
                <li class="breadcrumb-item"><a class="text-nowrap" href="<?= BASE_URL ?>"><i class="ci-home"></i>Home</a></li>
                <li class="breadcrumb-item text-nowrap"><a href="<?= BASE_URL ?>/shop.php">Shop</a>
                </li>
                <li class="breadcrumb-item text-nowrap active" aria-current="page"><?= $pro['name'] ?></li>
              </ol>
            </nav>
          </div>
          <div class="order-lg-1 pe-lg-4 text-center text-lg-start">
            <h1 class="h3 text-light mb-0"><?=  $pro['name'] ?></h1>
          </div>
        </div>
      </div>
      <div class="container">
              <style>
                /* Hide LightGallery / slider overlays that are appended to <body> and
                   sometimes appear floating near footer when the gallery isn't open. */
                .lg-backdrop,
                .lg-outer,
                .lg-toolbar,
                .lg-counter,
                .lg-next,
                .lg-prev,
                .lg-close,
                .tns-controls { display: none !important; }
              </style>
        <!-- Gallery + details-->
        <div class="bg-light shadow-lg rounded-3 px-4 py-3 mb-5">
          <div class="px-lg-3">
            <div class="row">
              <!-- Product gallery-->
              <div class="col-lg-7 pe-lg-0 pt-lg-4">
                <div class="product-gallery">
                  <div class="product-gallery-preview order-sm-2">

                  <?php
                  $active_class = ' active ';
                  foreach($image as $key => $img) { ?>
                    <div class="product-gallery-preview-item<?= $active_class ?>" id="pro-<?= $key ?>"><img class="image-zoom" src="<?= $img->thumb ?>" data-zoom="<?= $img->src ?>" alt="Product image">
                      <div class="image-zoom-pane"></div>
                    </div>
                  <?php $active_class = ''; } ?>
                   
                  </div>
                  <div class="product-gallery-thumblist order-sm-1">
                    <?php
                    $active_class = ' active ';
                  foreach($image as $key => $img) { ?>
                    <a class="product-gallery-thumblist-item<?= $active_class ?>" href="#pro-<?= $key ?>">
                        <img src="<?= $img->thumb ?>" alt="Product thumb">
                    </a>
                  <?php  $active_class = "";
                  } ?>

                    <a class="product-gallery-thumblist-item video-item" target="_blank" href="https://www.youtube.com/watch?v=Z4dQro3JAqE">
                      
                    </a>
                </div>
                </div>
              </div>
              <!-- Product details-->
              <div class="col-lg-5 pt-4 pt-lg-0">
                <div class="product-details ms-auto pb-3">
                  <div class="d-flex justify-content-between align-items-center mb-2"><a href="#reviews" data-scroll>
                      <div class="star-rating"><i class="star-rating-icon ci-star-filled active"></i><i class="star-rating-icon ci-star-filled active"></i><i class="star-rating-icon ci-star-filled active"></i><i class="star-rating-icon ci-star-filled active"></i><i class="star-rating-icon ci-star"></i>
                      </div><span class="d-inline-block fs-sm text-body align-middle mt-1 ms-1"></span></a>
                    <button class="btn-wishlist me-0 me-lg-n3" type="button" data-bs-toggle="tooltip" title="Add to wishlist"><i class="ci-heart"></i></button>
                  </div>
                  <div class="mb-3">
                    <span class="h3 fw-normal text-accent me-1"><?= number_format($pro['price']) ?>₫</span>
                    <?php 
                    $original_price = intval($pro['original_price'] ?? 0);
                    $discount_percent = intval($pro['discount_percent'] ?? 0);
                    
                    if ($original_price > 0 && $discount_percent > 0): ?>
                      <del class="text-muted fs-lg me-3"><?= number_format($original_price) ?>₫</del>
                      <span class="badge bg-danger me-2"><?= $discount_percent ?>% OFF</span>
                    <?php elseif ($original_price > 0): ?>
                      <del class="text-muted fs-lg me-3"><?= number_format($original_price) ?>₫</del>
                    <?php elseif (!empty($pro['buying_price']) && $pro['buying_price'] > $pro['price']): ?>
                      <del class="text-muted fs-lg me-3"><?= number_format($pro['buying_price']) ?>₫</del>
                    <?php endif; ?>
                  </div>
                  <div class="mb-3"><strong>Danh mục:</strong> <?= htmlspecialchars($cat['name']) ?></div>
                  <div class="mb-4"><?= nl2br(htmlspecialchars($pro['description'] ?? 'Không có mô tả')) ?></div>
                  <form action="cart-process-add.php" class="mb-grid-gutter" method="post">
                    <input type="hidden" value="<?=$id ?>" name="id">  
                  <div class="mb-3">
                      <div class="d-flex justify-content-between align-items-center pb-1">
                        <label class="form-label" for="product-size">Số lượng</label><a class="nav-link-style fs-sm" href="#size-chart" data-bs-toggle="modal"><i class=" lead align-middle me-1 mt-n1"></i></a>
                      </div>
              
                    </div>
                    <div class="mb-3 d-flex align-items-center">
                      <select  name="quantity" class="form-select me-3" style="width: 5rem;">
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                      </select>
                      <button class="btn btn-primary btn-shadow d-block w-100" type="submit"><i class="ci-cart fs-lg me-2"></i>Thêm vào giỏ</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
       
     
   
  
          </div>
        </div>
      </div>

 <script src="vendor/drift-zoom/dist/Drift.min.js"></script>
     <script src="vendor/lightgallery/lightgallery.min.js"></script>
    <script src="vendor/lightgallery/plugins/video/lg-video.min.js"></script>


<?php
    require_once('files/footer.php');

?>