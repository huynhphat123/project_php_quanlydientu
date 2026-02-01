<?php
require_once ('files/functions.php');
require_admin();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $data['name'] = $_POST['name'];
  $data['description'] = $_POST['description'] ?? '';

  // Handle photo upload (single)
  $photo_path = '';
  if (isset($_FILES) && !empty($_FILES)) {
    $imgs = upload_images($_FILES);
    if (!empty($imgs) && isset($imgs[0]['src'])) {
      $photo_path = $imgs[0]['src'];
    }
  }
  $data['photo'] = $photo_path;

  if (db_insert('categories', $data)) {
    header('Location: admin-categories.php');
    exit();
  } else {
    $error = 'Tạo danh mục không thành công, vui lòng thử lại.';
  }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Thêm danh mục</title>
  <link rel="stylesheet" href="css/theme.min.css">
</head>
<body>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-6">
      <div class="mb-4">
        <h1 class="h2 mb-0">Thêm danh mục mới</h1>
      </div>

      <?php if (isset($error)): ?>
        <div class="alert alert-danger" role="alert">
          <?= $error ?>
        </div>
      <?php endif; ?>

      <div class="card">
        <div class="card-body">
          <form action="admin-categories-add.php" method="post" enctype="multipart/form-data">
            <div class="mb-3">
              <label for="name" class="form-label">Tên danh mục</label>
              <input type="text" class="form-control" id="name" name="name" required>
            </div>

            <div class="mb-3">
              <label for="description" class="form-label">Mô tả</label>
              <textarea class="form-control" id="description" name="description" rows="4"></textarea>
            </div>

            <div class="mb-3">
              <label for="photo" class="form-label">Ảnh danh mục (không bắt buộc)</label>
              <input type="file" class="form-control" id="photo" name="photo" accept=".jpg,.jpeg,.png">
            </div>

            <div class="d-flex gap-2">
              <button type="submit" class="btn btn-primary flex-grow-1">Thêm danh mục</button>
              <a href="admin-categories.php" class="btn btn-secondary">Hủy</a>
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

      