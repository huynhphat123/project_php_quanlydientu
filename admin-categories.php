<?php
require_once ('files/functions.php');
require_admin();

$categories = db_select('categories', ' 1 ORDER BY id DESC ');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Quản lý danh mục</title>
  <link rel="stylesheet" href="css/theme.min.css">
</head>
<body>

<div class="container py-5">
  <div class="row">
    <div class="col-12">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2 mb-0">Quản lý danh mục</h1>
        <div class="d-flex gap-2">
          <a href="admin-dashboard.php" class="btn btn-secondary">← Quay lại</a>
          <a href="admin-categories-add.php" class="btn btn-primary">Thêm danh mục mới</a>
        </div>
      </div>

      <div class="card">
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-hover">
              <thead class="table-light">
                <tr>
                  <th>ID</th>
                  <th>Ảnh</th>
                  <th>Tên danh mục</th>
                  <th>Mô tả</th>
                  <th>Hành động</th>
                </tr>
              </thead>
              <tbody>
                <?php if (!empty($categories)): ?>
                  <?php foreach ($categories as $cat): ?>
                    <tr>
                      <td><?= $cat['id'] ?></td>
                      <td>
                        <?php if (!empty($cat['photo'])): ?>
                          <img src="<?= htmlspecialchars($cat['photo']) ?>" alt="thumb" style="max-width:80px; height:auto;"/>
                        <?php else: ?>
                          -
                        <?php endif; ?>
                      </td>
                      <td><?= htmlspecialchars($cat['name']) ?></td>
                      <td><?= htmlspecialchars(substr($cat['description'] ?? '', 0, 50)) ?></td>
                      <td>
                        <a href="admin-categories-edit.php?id=<?= $cat['id'] ?>" class="btn btn-sm btn-warning">Sửa</a>
                        <a href="admin-categories-delete.php?id=<?= $cat['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Xóa danh mục này?')">Xóa</a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="5" class="text-center">Không có danh mục nào</td>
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
      