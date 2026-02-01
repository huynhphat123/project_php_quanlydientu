<?php
require_once ('files/functions.php');
require_admin();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Quản lý tài khoản Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container py-5">
  <div class="row">
    <div class="col-12">
      <a href="admin-add-admin.php" class="btn btn-primary mb-3">Thêm Admin Mới</a>
      
      <div class="table-responsive">
        <table class="table table-hover">
          <thead class="table-light">
            <tr>
              <th>ID</th>
              <th>Email</th>
              <th>Tên</th>
              <th>Hành động</th>
            </tr>
          </thead>
          <tbody>
            <?php
              $admins = db_select('users', 'role = "admin"');
              if (!empty($admins)) {
                foreach ($admins as $admin) {
                  echo '<tr>';
                  echo '<td>' . $admin['id'] . '</td>';
                  echo '<td>' . htmlspecialchars($admin['email']) . '</td>';
                  echo '<td>' . htmlspecialchars($admin['first_name'] . ' ' . $admin['last_name']) . '</td>';
                  echo '<td>';
                  echo '<a href="admin-edit-admin.php?id=' . $admin['id'] . '" class="btn btn-sm btn-warning">Sửa</a> ';
                  if ($admin['id'] != $_SESSION['user']['id']) {
                    echo '<a href="admin-delete-admin.php?id=' . $admin['id'] . '" class="btn btn-sm btn-danger" onclick="return confirm(\'Bạn chắc chắn muốn xóa?\')">Xóa</a>';
                  }
                  echo '</td>';
                  echo '</tr>';
                }
              } else {
                echo '<tr><td colspan="4" class="text-center">Chưa có admin nào</td></tr>';
              }
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<div class="container mt-3">
  <a href="admin-dashboard.php" class="btn btn-secondary">← Quay lại</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
</body>
</html>

