<?php
require_once ('files/functions.php');
require_admin();

// Handle POST BEFORE HTML output
$error_msg = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email'] ?? '');
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm_password = trim($_POST['confirm_password'] ?? '');

    if (empty($email) || empty($first_name) || empty($last_name) || empty($password)) {
        $error_msg = 'Vui lòng điền đầy đủ thông tin.';
    } elseif ($password !== $confirm_password) {
        $error_msg = 'Mật khẩu không khớp.';
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $data = [
            'email' => $email,
            'first_name' => $first_name,
            'last_name' => $last_name,
            'password' => $hashed_password,
            'role' => 'admin',
            'phone_number' => '',
            'created' => date('Y-m-d H:i:s')
        ];

        if (db_insert('users', $data)) {
            alert('success', 'Tạo tài khoản admin thành công.');
            header('Location: admin-manage-admins.php');
            exit();
        } else {
            $error_msg = 'Không thể tạo tài khoản admin.';
        }
    }
}

require_once ('files/header.php');
?>

<div class="page-title-overlap bg-dark pt-4">
  <div class="container d-lg-flex justify-content-between py-2 py-lg-3">
    <div>
      <h1 class="h2 mb-0">Thêm Admin Mới</h1>
    </div>
  </div>
</div>

<div class="container pb-5 mb-2 mb-md-4">
  <div class="row">
    <div class="col-md-6 offset-md-3">
      <div class="card">
        <div class="card-body">
          <?php if ($error_msg): ?>
            <div class="alert alert-danger" role="alert">
              <?= $error_msg ?>
            </div>
          <?php endif; ?>

          <form method="POST">
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" class="form-control" name="email" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Họ</label>
              <input type="text" class="form-control" name="first_name" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Tên</label>
              <input type="text" class="form-control" name="last_name" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Mật khẩu</label>
              <input type="password" class="form-control" name="password" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Xác nhận mật khẩu</label>
              <input type="password" class="form-control" name="confirm_password" required>
            </div>
            <button type="submit" class="btn btn-primary">Tạo Admin</button>
            <a href="admin-manage-admins.php" class="btn btn-secondary">Quay lại</a>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require_once('files/footer.php'); ?>
