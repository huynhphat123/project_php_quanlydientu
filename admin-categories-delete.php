<?php
require_once ('files/functions.php');
require_admin();

$id = $_GET['id'] ?? 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    db_delete('categories', "id = $id");
    header('Location: admin-categories.php');
    exit();
}

$category = db_select('categories', " id = $id ")[0] ?? null;

if (!$category) {
    header('Location: admin-categories.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Xóa danh mục</title>
  <link rel="stylesheet" href="css/theme.min.css">
</head>
<body>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-6">
      <div class="card">
        <div class="card-body text-center">
          <h2 class="h4 mb-3">Xác nhận xóa danh mục</h2>
          <p class="text-muted mb-4">Bạn có chắc chắn muốn xóa danh mục <strong><?= htmlspecialchars($category['name']) ?></strong>?</p>
          
          <form action="admin-categories-delete.php?id=<?= $id ?>" method="post" style="display: inline;">
            <button type="submit" class="btn btn-danger me-2">Xóa</button>
            <a href="admin-categories.php" class="btn btn-secondary">Hủy</a>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="js/theme.min.js"></script>
</body>
</html>
