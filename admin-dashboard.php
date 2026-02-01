<?php
require_once ('files/functions.php');
require_admin();

// Get statistics
global $conn;

// Total orders
$orders_result = $conn->query("SELECT COUNT(*) as total, SUM(total_price) as revenue FROM orders");
$orders_stats = $orders_result->fetch_assoc();

// Pending orders
$pending_result = $conn->query("SELECT COUNT(*) as total FROM orders WHERE order_status = 0");
$pending_stats = $pending_result->fetch_assoc();

// Total products
$products_result = $conn->query("SELECT COUNT(*) as total FROM products");
$products_stats = $products_result->fetch_assoc();

?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bảng điều khiển quản trị</title>
  <link rel="stylesheet" href="css/theme.min.css">
</head>
<body>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h1 class="h3 mb-1">Bảng điều khiển</h1>
        <div class="text-muted">Xin chào, <?= htmlspecialchars(trim(($_SESSION['user']['first_name'] ?? '') . ' ' . ($_SESSION['user']['last_name'] ?? '')) ?: ($_SESSION['user']['email'] ?? 'Admin')) ?></div>
      </div>
      <div>
        <a href="logout.php" class="btn btn-outline-danger">Đăng xuất</a>
      </div>
    </div>

    <div class="row g-3">
      <!-- Statistics -->
      <div class="col-6 col-md-4 col-lg-3">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-start">
              <div>
                <div class="text-muted fs-sm mb-2">Tổng đơn hàng</div>
                <div class="h2 mb-0"><?= $orders_stats['total'] ?? 0 ?></div>
              </div>
              <div class="bg-warning text-white rounded-3 p-2"><i class="ci-receipt fs-4"></i></div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-6 col-md-4 col-lg-3">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-start">
              <div>
                <div class="text-muted fs-sm mb-2">Đơn hàng chờ</div>
                <div class="h2 mb-0 text-danger"><?= $pending_stats['total'] ?? 0 ?></div>
              </div>
              <div class="bg-danger text-white rounded-3 p-2"><i class="ci-alert fs-4"></i></div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-6 col-md-4 col-lg-3">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-start">
              <div>
                <div class="text-muted fs-sm mb-2">Doanh thu</div>
                <div class="h3 mb-0 text-success"><?= number_format($orders_stats['revenue'] ?? 0) ?>₫</div>
              </div>
              <div class="bg-success text-white rounded-3 p-2"><i class="ci-chart fs-4"></i></div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-6 col-md-4 col-lg-3">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-start">
              <div>
                <div class="text-muted fs-sm mb-2">Sản phẩm</div>
                <div class="h2 mb-0"><?= $products_stats['total'] ?? 0 ?></div>
              </div>
              <div class="bg-primary text-white rounded-3 p-2"><i class="ci-package fs-4"></i></div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Quick Links -->
    <div class="row g-3 mt-2">
      <div class="col-6 col-md-4 col-lg-3">
        <a href="admin-products.php" class="card h-100 text-decoration-none text-body shadow-sm">
          <div class="card-body d-flex align-items-center gap-3">
            <div class="bg-primary text-white rounded-3 p-2"><i class="ci-package fs-4"></i></div>
            <div>
              <div class="fw-semibold">Sản phẩm</div>
              <div class="text-muted fs-sm">Quản lý sản phẩm</div>
            </div>
          </div>
        </a>
      </div>

      <div class="col-6 col-md-4 col-lg-3">
        <a href="admin-products-add.php" class="card h-100 text-decoration-none text-body shadow-sm">
          <div class="card-body d-flex align-items-center gap-3">
            <div class="bg-success text-white rounded-3 p-2"><i class="ci-add-circle fs-4"></i></div>
            <div>
              <div class="fw-semibold">Thêm Sản phẩm</div>
              <div class="text-muted fs-sm">Tạo sản phẩm mới</div>
            </div>
          </div>
        </a>
      </div>

      <div class="col-6 col-md-4 col-lg-3">
        <a href="admin-categories.php" class="card h-100 text-decoration-none text-body shadow-sm">
          <div class="card-body d-flex align-items-center gap-3">
            <div class="bg-info text-white rounded-3 p-2"><i class="ci-list fs-4"></i></div>
            <div>
              <div class="fw-semibold">Danh mục</div>
              <div class="text-muted fs-sm">Quản lý danh mục</div>
            </div>
          </div>
        </a>
      </div>

      <div class="col-6 col-md-4 col-lg-3">
        <a href="admin-categories-add.php" class="card h-100 text-decoration-none text-body shadow-sm">
          <div class="card-body d-flex align-items-center gap-3">
            <div class="bg-success text-white rounded-3 p-2"><i class="ci-add fs-4"></i></div>
            <div>
              <div class="fw-semibold">Tạo danh mục</div>
              <div class="text-muted fs-sm">Thêm danh mục mới</div>
            </div>
          </div>
        </a>
      </div>

      <div class="col-6 col-md-4 col-lg-3">
        <a href="admin-orders.php" class="card h-100 text-decoration-none text-body shadow-sm">
          <div class="card-body d-flex align-items-center gap-3">
            <div class="bg-warning text-white rounded-3 p-2"><i class="ci-receipt fs-4"></i></div>
            <div>
              <div class="fw-semibold">Quản lý Đơn hàng</div>
              <div class="text-muted fs-sm">Xem và cập nhật trạng thái</div>
            </div>
          </div>
        </a>
      </div>

      <div class="col-6 col-md-4 col-lg-3">
        <a href="admin-manage-admins.php" class="card h-100 text-decoration-none text-body shadow-sm">
          <div class="card-body d-flex align-items-center gap-3">
            <div class="bg-secondary text-white rounded-3 p-2"><i class="ci-user fs-4"></i></div>
            <div>
              <div class="fw-semibold">Admins</div>
              <div class="text-muted fs-sm">Quản lý tài khoản quản trị</div>
            </div>
          </div>
        </a>
      </div>
    </div>
  </div>

  <script src="js/theme.min.js"></script>
</body>
</html>
</html>

