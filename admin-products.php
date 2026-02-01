<?php
require_once ('files/functions.php');
require_admin();
$products = db_select('products', ' 1 ORDER BY id DESC ');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Quản lý sản phẩm</title>
  <link rel="stylesheet" href="css/theme.min.css">
</head>
<body>

<div class="container py-5">
  <div class="row">
    <div class="col-12">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2 mb-0">Quản lý sản phẩm</h1>
        <div class="d-flex gap-2">
          <a href="admin-dashboard.php" class="btn btn-secondary">← Quay lại</a>
          <a href="admin-products-add.php" class="btn btn-primary">Thêm sản phẩm mới</a>
        </div>
      </div>

      <div class="card">
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-hover">
              <thead class="table-light">
                <tr>
                  <th>ID</th>
                  <th>Hình ảnh</th>
                  <th>Tên sản phẩm</th>
                  <th>Giá</th>
                  <th>Danh mục</th>
                  <th>Hành động</th>
                </tr>
              </thead>
              <tbody>
                <?php if (!empty($products)): ?>
                  <?php foreach ($products as $pro): ?>
                    <tr>
                      <td><?= $pro['id'] ?></td>
                      <td>
                        <img src="<?= get_product_thumb($pro['photos']) ?>" alt="<?= htmlspecialchars($pro['name']) ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                      </td>
                      <td><?= htmlspecialchars($pro['name']) ?></td>
                      <td><?= number_format($pro['price']) ?> đ</td>
                      <td><?= $pro['category_id'] ?></td>
                      <td>
                        <a href="admin-products-edit.php?id=<?= $pro['id'] ?>" class="btn btn-sm btn-warning">Sửa</a>
                        <a href="admin-products-delete.php?id=<?= $pro['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Xóa sản phẩm này?')">Xóa</a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="6" class="text-center">Không có sản phẩm nào</td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="js/theme.min.js"></script>
</body>
</html>
