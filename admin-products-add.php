<?php
require_once ('files/functions.php');
require_admin();

// Handle POST BEFORE HTML output
$error_msg = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $imgs = upload_images($_FILES);
    $data = [
        'name' => $_POST['name'] ?? '',
        'buying_price' => intval($_POST['buying_price'] ?? 0),
        'price' => intval($_POST['price'] ?? 0),
        'category_id' => intval($_POST['category_id'] ?? 0),
        'description' => $_POST['description'] ?? '',
        'photos' => json_encode($imgs),
        'user_id' => intval($_SESSION['user']['id'] ?? 0),
    ];

    if (db_insert('products', $data)) {
        alert('success', 'Thêm sản phẩm thành công.');
        header('Location: admin-products.php');
        exit();
    } else {
        global $conn;
        $error_msg = 'Lỗi: ' . htmlspecialchars($conn->error ?? 'Không thể thêm sản phẩm');
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Thêm sản phẩm</title>
  <link rel="stylesheet" href="css/theme.min.css">
</head>
<body>

<div class="container py-5">
  <div class="row">
    <div class="col-md-8 offset-md-2">
      <h1 class="h2 mb-4">Thêm sản phẩm mới</h1>

      <?php if ($error_msg): ?>
        <div class="alert alert-danger" role="alert">
          <?= $error_msg ?>
        </div>
      <?php endif; ?>
      
      <div class="card">
        <div class="card-body">
          <form action="admin-products-add.php" method="POST" enctype="multipart/form-data">
            
            <div class="mb-3">
              <label class="form-label">Tên sản phẩm</label>
              <input type="text" class="form-control" name="name" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Mô tả</label>
              <textarea class="form-control" name="description" rows="4"></textarea>
            </div>

            <div class="row">
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label">Giá mua</label>
                  <input type="number" class="form-control" name="buying_price" required>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label">Giá bán</label>
                  <input type="number" class="form-control" name="price" required>
                </div>
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label">Danh mục</label>
              <select class="form-control" name="category_id" required>
                <option value="">-- Chọn danh mục --</option>
                <?php
                  $categories = db_select('categories', ' 1 ORDER BY id DESC ');
                  foreach ($categories as $cat): 
                ?>
                  <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label">Ảnh sản phẩm</label>
              <input type="file" class="form-control" name="photo_1" accept=".jpg,.jpeg,.png">
            </div>

            <div class="d-flex gap-2">
              <button type="submit" class="btn btn-primary">Thêm sản phẩm</button>
              <a href="admin-products.php" class="btn btn-secondary">Quay lại</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="js/theme.min.js"></script>
</body>
</html>

