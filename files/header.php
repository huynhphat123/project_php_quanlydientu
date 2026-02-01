<?php
require_once('files/functions.php');

$cart_count = 0;
$cart_items = [];
$cart_total = 0;
$my_cart_counter = 0;
if(isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    array_reverse($_SESSION['cart']);
    foreach($_SESSION['cart'] as $key => $item){
        $cart_total += $item['pro']['price'] * $item['quantity'];
        $my_cart_counter++;
        if($my_cart_counter > 5) {
            continue;
            }
            $cart_items[] = $item;
        
    }

    $cart_count = count($_SESSION['cart']);
}

// Wishlist count
$wishlist_count = 0;
if(isset($_SESSION['wishlist']) && is_array($_SESSION['wishlist'])) {
    $wishlist_count = count($_SESSION['wishlist']);
}

?>
<!DOCTYPE html>
<html lang="vi">

<!-- Mirrored from cartzilla.createx.studio/home-fashion-store-v1.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 09 Oct 2023 15:48:22 GMT -->
<!-- Added by HTTrack -->
<meta http-equiv="content-type" content="text/html;charset=utf-8" /><!-- /Added by HTTrack -->

<head>
    <meta charset="utf-8">
    <title>Shop HP</title>
    <!-- SEO Meta Tags-->
    <meta name="description" content="Cartzilla - Bootstrap E-commerce Template">
    <meta name="keywords" content="bootstrap, shop, e-commerce, market, modern, responsive,  business, mobile, bootstrap, html5, css3, js, gallery, slider, touch, creative, clean">
    <meta name="author" content="Createx Studio">
    <!-- Viewport-->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Favicon and Touch Icons-->
    <link rel="apple-touch-icon" sizes="180x180" href="apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="favicon-16x16.png">
    <link rel="manifest" href="site.webmanifest">
    <link rel="mask-icon" color="#fe6a6a" href="safari-pinned-tab.svg">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="theme-color" content="#ffffff">
    <!-- Vendor Styles including: Font Icons, Plugins, etc.-->
    <link rel="stylesheet" media="screen" href="vendor/simplebar/dist/simplebar.min.css" />
    <link rel="stylesheet" media="screen" href="vendor/tiny-slider/dist/tiny-slider.css" />
    <link rel="stylesheet" media="screen" href="vendor/drift-zoom/dist/drift-basic.min.css" />
    <!-- Main Theme Styles + Bootstrap-->
    <link rel="stylesheet" media="screen" href="css/theme.min.css">
    
<!-- Body-->

<body class="handheld-toolbar-enabled">
    <!-- Google Tag Manager (noscript)-->
   
    <!-- Sign in / sign up modal-->
    <div class="modal fade" id="signin-modal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-secondary">
                    <ul class="nav nav-tabs card-header-tabs" role="tablist">
                        <li class="nav-item"><a class="nav-link fw-medium active" href="#signin-tab" data-bs-toggle="tab" role="tab" aria-selected="true"><i class="ci-unlocked me-2 mt-n1"></i>Đăng nhập</a></li>
                        <li class="nav-item"><a class="nav-link fw-medium" href="#signup-tab" data-bs-toggle="tab" role="tab" aria-selected="false"><i class="ci-user me-2 mt-n1"></i>Đăng ký</a></li>
                    </ul>
                    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body tab-content py-4">
                    <form class="needs-validation tab-pane fade show active" autocomplete="off" novalidate id="signin-tab" action="login-logic.php" method="post">
                        <div class="mb-3">
                            <label class="form-label" for="si-email">Email</label>
                            <input class="form-control" type="email" name="email" id="si-email" placeholder="email@example.com" required>
                            <div class="invalid-feedback">Vui lòng nhập email hợp lệ.</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="si-password">Mật khẩu</label>
                            <div class="password-toggle">
                                <input class="form-control" type="password" name="password" id="si-password" required>
                                <label class="password-toggle-btn" aria-label="Hiển thị/ẩn mật khẩu">
                                    <input class="password-toggle-check" type="checkbox"><span class="password-toggle-indicator"></span>
                                </label>
                            </div>
                        </div>
                        <div class="mb-3 d-flex flex-wrap justify-content-between">
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="si-remember">
                                <label class="form-check-label" for="si-remember">Ghi nhớ</label>
                            </div><a class="fs-sm" href="#">Quên mật khẩu?</a>
                        </div>
                        <button class="btn btn-primary btn-shadow d-block w-100" type="submit">Đăng nhập</button>
                    </form>
                    <form class="needs-validation tab-pane fade" autocomplete="off" novalidate id="signup-tab" action="register-logic.php" method="post">
                        <div class="row">
                            <div class="col-sm-6 mb-3">
                                <label class="form-label" for="su-fname">Tên</label>
                                <input class="form-control" type="text" name="first_name" id="su-fname" placeholder="Tên" required>
                                <div class="invalid-feedback">Vui lòng nhập tên của bạn.</div>
                            </div>
                            <div class="col-sm-6 mb-3">
                                <label class="form-label" for="su-lname">Họ</label>
                                <input class="form-control" type="text" name="last_name" id="su-lname" placeholder="Họ" required>
                                <div class="invalid-feedback">Vui lòng nhập họ của bạn.</div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="su-email">Email</label>
                            <input class="form-control" type="email" name="email" id="su-email" placeholder="email@example.com" required>
                            <div class="invalid-feedback">Vui lòng nhập email hợp lệ.</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="su-phone">Số điện thoại</label>
                            <input class="form-control" type="tel" name="phone_number" id="su-phone" placeholder="0123456789" required>
                            <div class="invalid-feedback">Vui lòng nhập số điện thoại.</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="su-password">Mật khẩu</label>
                            <div class="password-toggle">
                                <input class="form-control" type="password" name="password" id="su-password" required>
                                <label class="password-toggle-btn" aria-label="Hiển thị/ẩn mật khẩu">
                                    <input class="password-toggle-check" type="checkbox"><span class="password-toggle-indicator"></span>
                                </label>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="su-password-confirm">Xác nhận mật khẩu</label>
                            <div class="password-toggle">
                                <input class="form-control" type="password" name="confirm_password" id="su-password-confirm" required>
                                <label class="password-toggle-btn" aria-label="Hiển thị/ẩn mật khẩu">
                                    <input class="password-toggle-check" type="checkbox"><span class="password-toggle-indicator"></span>
                                </label>
                            </div>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="su-agree" required>
                            <label class="form-check-label" for="su-agree">Tôi đồng ý với điều khoản sử dụng</label>
                            <div class="invalid-feedback">Vui lòng đồng ý với điều khoản.</div>
                        </div>
                        <button class="btn btn-primary btn-shadow d-block w-100" type="submit">Đăng ký</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <main class="page-wrapper">
        <?php
        // Quick category links in header (5 fixed categories). Use category_id when available.
        $fixed_cats = [
            'Laptop',
            'Điện Thoại',
            'Phụ Kiện',
            'Đồng Hồ',
            'Quần Áo'
        ];
        ?>
            <!-- category quick links removed (moved into primary menu) -->
        
        <!-- Navbar 3 Level (Light)-->
        <header class="shadow-sm">
          
            <!-- Remove "navbar-sticky" class to make navigation bar scrollable with the page.-->
            <div class="navbar-sticky bg-light">
                <div class="navbar navbar-expand-lg navbar-light">
                        <div class="container"><a class="navbar-brand d-none d-sm-block flex-shrink-0" href="index.php"><span class="fs-4 fw-bold">Shop HP</span></a><a class="navbar-brand d-sm-none flex-shrink-0 me-2" href="index.php"><span class="fs-6 fw-bold">Shop HP</span></a>
                        <div class="input-group d-none d-lg-flex mx-4">
                            <form method="GET" action="shop.php" class="d-flex w-100">
                                <input class="form-control rounded-end pe-5" type="text" name="search" placeholder="Tìm kiếm sản phẩm"><button type="submit" style="border: none; background: none; cursor: pointer; position: absolute; right: 10px; top: 50%; transform: translateY(-50%);"><i class="ci-search text-muted fs-base"></i></button>
                            </form>
                        </div>
                        <div class="navbar-toolbar d-flex flex-shrink-0 align-items-center">
                            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse"><span class="navbar-toggler-icon"></span></button><a class="navbar-tool navbar-stuck-toggler" href="#"><span class="navbar-tool-tooltip">Xem giỏ hàng</span>
                                <div class="navbar-tool-icon-box"><i class="navbar-tool-icon ci-menu"></i></div>
                            </a><a class="navbar-tool d-none d-lg-flex" href="account-wishlist.php"><span class="navbar-tool-tooltip">Danh sách yêu thích</span>
                                <div class="navbar-tool-icon-box"><span class="navbar-tool-label"><?= $wishlist_count ?></span><i class="navbar-tool-icon ci-heart"></i></div>
                            </a>

                             <?php if(is_logged_in()) {?>
                                         <a class="navbar-tool ms-1 ms-lg-0 me-n1 me-lg-2" href="account-orders.php" >

                              <?php } else {?>
                                         <a class="navbar-tool ms-1 ms-lg-0 me-n1 me-lg-2" href="#signin-modal" data-bs-toggle="modal">

                              <?php } ?>

                                <div class="navbar-tool-icon-box"><i class="navbar-tool-icon ci-user"></i></div>
                                <div class="navbar-tool-text ms-n3">
                                    <?php if(is_logged_in()) {
                                        $name = trim(($_SESSION['user']['first_name'] ?? '') . ' ' . ($_SESSION['user']['last_name'] ?? ''));
                                        if ($name === '') { $name = $_SESSION['user']['email'] ?? 'Người dùng'; }
                                    ?>
                                    <small>Xin chào, <?= htmlspecialchars($name) ?></small>
                                    <?php } else {?>
                                    <small>Xin chào, Đăng nhập</small>
                                    <?php }?>
                                    Tài khoản</div>
                            </a>
                            
                            <!-- Order Tracking Icon -->
                            <?php if(is_logged_in()) {?>
                                <a class="navbar-tool ms-1 ms-lg-0 me-n1 me-lg-2 d-none d-lg-flex" href="account-orders.php" title="Theo dõi đơn hàng">
                                    <span class="navbar-tool-tooltip">Đơn hàng của tôi</span>
                                    <div class="navbar-tool-icon-box"><i class="navbar-tool-icon ci-location"></i></div>
                                </a>
                            <?php } ?>
                            
                            <div class="navbar-tool dropdown ms-3"><a class="navbar-tool-icon-box bg-secondary dropdown-toggle" href="cart.php"><span class="navbar-tool-label"><?= $cart_count ?></span><i class="navbar-tool-icon ci-cart"></i></a><a class="navbar-tool-text" href="cart.php"><small>Giỏ hàng</small><?= number_format($cart_total) ?>₫</a>
                                <!-- Cart dropdown-->
                                <div class="dropdown-menu dropdown-menu-end">
                                    <div class="widget widget-cart px-3 pt-2 pb-3" style="width: 20rem;">
                                        <div style="height: 15rem;" data-simplebar data-simplebar-auto-hide="false">
                                            <?php
                                                foreach ($cart_items as $key => $item) { ?>
                                                    
                                                         <div class="widget-cart-item pb-2 border-bottom">
                                                <a class="btn-close text-danger" href="cart-process-remove.php?id=<?= $item['pro']['id'] ?>" type="button" aria-label="Remove"><span aria-hidden="true">&times;</span></a>
                                                <div class="d-flex align-items-center"><a class="flex-shrink-0" href="product.php?id=<?= $item['pro']['id'] ?>">
                                                    <img src="<?= get_product_thumb($item['pro']['photos'])?>" width="64" alt="Product">
                                                </a>
                                                    <div class="ps-2">
                                                        <h6 class="widget-product-title"><a href="product.php?id=<?= $item['pro']['id'] ?>"><?= substr($item['pro']['name'],0, 25) ?>...</a></h6>
                                                        <div class="widget-product-meta"><span class="text-accent me-2"><?= number_format($item['pro']['price']) ?>₫</span><span class="text-muted">x <?= $item['quantity'] ?? 1 ?></span></div>
                                                    </div>
                                                </div>
                                            </div>
                                               <?php } ?>
       
                                        </div>
                                        <div class="d-flex flex-wrap justify-content-between align-items-center py-3">
                                            <div class="fs-sm me-2 py-2"><span class="text-muted">Tổng cộng:</span><span class="text-accent fs-base ms-1"><?= number_format($cart_total) ?>₫</span></div><a class="btn btn-outline-secondary btn-sm" href="cart.php">Giỏ hàng<i class="ci-arrow-right ms-1 me-n1"></i></a>
                                        </div><a class="btn btn-primary btn-sm d-block w-100" href="checkout.php"><i class="ci-card me-2 fs-base align-middle"></i>Kiểm tra thanh toán</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="navbar navbar-expand-lg navbar-light navbar-stuck-menu mt-n2 pt-0 pb-2">
                    <div class="container">
                        <div class="collapse navbar-collapse" id="navbarCollapse">
                            <!-- Search-->
                            <div class="input-group d-lg-none my-3">
                                <form method="GET" action="shop.php" class="d-flex w-100">
                                    <i class="ci-search position-absolute top-50 start-0 translate-middle-y text-muted fs-base ms-3" style="z-index: 10;"></i>
                                    <input class="form-control rounded-start ps-5" type="text" name="search" placeholder="Tìm kiếm sản phẩm">
                                    <button type="submit" class="btn btn-primary">Tìm</button>
                                </form>
                            </div>
                            <!-- Departments menu-->
                            <ul class="navbar-nav navbar-mega-nav pe-lg-2 me-lg-2">
                                <li class="nav-item dropdown"><a class="nav-link dropdown-toggle ps-lg-0" href="#" data-bs-toggle="dropdown"><i class="ci-view-grid me-2"></i>Danh mục</a>
                                    <div class="dropdown-menu px-2 pb-4">
                                        <div class="d-flex flex-wrap flex-sm-nowrap">
                                            <?php
                                                $all_cats = db_select('categories', '1');
                                                if (!empty($all_cats)) {
                                                    $col_count = 0;
                                                    foreach ($all_cats as $idx => $cat) {
                                                        // Open new row after 3 columns
                                                        if ($col_count > 0 && $col_count % 3 == 0) {
                                                            echo '</?php><div class="d-flex flex-wrap flex-sm-nowrap mt-3">';
                                                        }
                                                        $cat_id = (int)$cat['id'];
                                                        $cat_name = htmlspecialchars($cat['name']);
                                                        $img_path = 'img/shop/departments/' . ($col_count + 1) . '.jpg';
                                                        ?>
                                                        <div class="mega-dropdown-column pt-3 pt-sm-4 px-2 px-lg-3">
                                                            <div class="widget widget-links">
                                                                <a class="d-block overflow-hidden rounded-3 mb-3" href="shop.php?category_id=<?= $cat_id ?>">
                                                                    <img src="<?= $img_path ?>" alt="<?= $cat_name ?>" style="object-fit: cover; height: 150px; width: 100%;">
                                                                </a>
                                                                <h6 class="fs-base mb-2"><a href="shop.php?category_id=<?= $cat_id ?>" class="text-decoration-none text-dark"><?= $cat_name ?></a></h6>
                                                            </div>
                                                        </div>
                                                        <?php
                                                        $col_count++;
                                                    }
                                                    echo '</div>';
                                                }
                                            ?>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                            <!-- Primary menu-->
                            <ul class="navbar-nav">
                                <li class="nav-item"><a class="nav-link" href="index.php">Trang chủ</a>
                                </li>
                                <li class="nav-item"><a class="nav-link" href="shop.php?category_id=21">Laptop</a></li>
                                <li class="nav-item"><a class="nav-link" href="shop.php?category_id=19">Điện thoại</a></li>
                                <li class="nav-item"><a class="nav-link" href="shop.php?category_id=22">Phụ kiện</a></li>
                                <li class="nav-item"><a class="nav-link" href="shop.php?category_id=18">Đồng hồ</a></li>
                                <li class="nav-item"><a class="nav-link" href="shop.php?category_id=20">Quần áo</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <?php
        if (isset($_SESSION['alert'])) {

        ?>
            <div class="container pt-5">
                <div class="alert alert-<?=  $_SESSION['alert'] ['type'] ?>">
                    <?=  $_SESSION['alert'] ['message'] ?>
                </div>
             </div>
        <?php unset($_SESSION['alert']);  } ?>