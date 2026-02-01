<?php
require_once 'files/functions.php';
protected_area();

$user_id = $_SESSION['user']['id'] ?? 0;
$user = db_select('users', "id = $user_id")[0] ?? null;

if (!$user) {
    alert('danger', 'Người dùng không tồn tại.');
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $update = [];
    $update['first_name'] = $_POST['first_name'] ?? $user['first_name'];
    $update['last_name'] = $_POST['last_name'] ?? $user['last_name'];
    $update['phone_number'] = $_POST['phone_number'] ?? $user['phone_number'];

    if (!empty($_POST['password'])) {
        $update['password'] = password_hash($_POST['password'], PASSWORD_DEFAULT);
    }

  // Handle avatar upload if provided
  if (!empty($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
    $allowed = ['image/jpeg','image/png','image/gif'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $_FILES['avatar']['tmp_name']);
    finfo_close($finfo);
    if (!in_array($mime, $allowed)) {
      alert('danger', 'Định dạng ảnh không hợp lệ. Vui lòng tải lên JPG, PNG hoặc GIF.');
    } elseif ($_FILES['avatar']['size'] > 2 * 1024 * 1024) {
      alert('danger', 'Kích thước ảnh quá lớn. Giới hạn 2MB.');
    } else {
      $ext = pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION);
      $dir = 'uploads/avatars';
      if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
      }
      $filename = uniqid('av_') . '.' . $ext;
      $dest = $dir . '/' . $filename;
      if (move_uploaded_file($_FILES['avatar']['tmp_name'], $dest)) {
        $update['avatar'] = $dest;
        // remove old avatar if it exists and is not the default
        if (!empty($user['avatar']) && $user['avatar'] !== 'img/shop/account/avatar.jpg' && file_exists($user['avatar'])) {
          @unlink($user['avatar']);
        }
      } else {
        alert('danger', 'Không thể lưu ảnh.');
      }
    }
  }

    // Ensure `avatar` column exists before attempting to update it
    if (isset($update['avatar'])) {
      global $conn;
      $col = $conn->query("SHOW COLUMNS FROM `users` LIKE 'avatar'");
      if (!$col || $col->num_rows === 0) {
        $addSql = "ALTER TABLE `users` ADD `avatar` VARCHAR(255) NULL DEFAULT 'img/shop/account/avatar.jpg'";
        if (!$conn->query($addSql)) {
          // If we can't add the column, remove avatar from update to avoid DB error
          unset($update['avatar']);
          alert('warning', 'Không thể tạo cột `avatar` trên DB: ' . htmlspecialchars($conn->error) . '. Ảnh đại diện sẽ không được lưu.');
        }
      }
    }

    if (db_update('users', $update, "id = $user_id")) {
        // refresh session data
        $fresh = db_select('users', "id = $user_id")[0];
        $_SESSION['user'] = $fresh;
        alert('success', 'Cập nhật hồ sơ thành công.');
        header('Location: account-profile.php');
        exit();
    } else {
      global $conn;
      $dberr = $conn->error ?? 'Unknown DB error';
      alert('danger', 'Cập nhật thất bại, thử lại. Lỗi DB: ' . htmlspecialchars($dberr));
    }
}

require_once 'files/header.php';
?>

<div class="container py-5">
  <div class="row">
    <?php require_once 'files/account-sidebar.php'; ?>
    <section class="col-lg-8">
      <h2 class="h4 mb-3">Chỉnh sửa hồ sơ</h2>

      <?php if (isset($_SESSION['alert'])): ?>
        <div class="alert alert-<?= $_SESSION['alert']['type'] ?>"><?= htmlspecialchars($_SESSION['alert']['message']) ?></div>
        <?php unset($_SESSION['alert']); ?>
      <?php endif; ?>

      <div class="card">
        <div class="card-body">
          <form method="post" action="account-profile.php" enctype="multipart/form-data">
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Tên</label>
                <input type="text" name="first_name" class="form-control" value="<?= htmlspecialchars($user['first_name'] ?? '') ?>" required>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Họ</label>
                <input type="text" name="last_name" class="form-control" value="<?= htmlspecialchars($user['last_name'] ?? '') ?>">
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" class="form-control" value="<?= htmlspecialchars($user['email'] ?? '') ?>" disabled>
            </div>
            <div class="mb-3">
              <label class="form-label">Số điện thoại</label>
              <input type="text" name="phone_number" class="form-control" value="<?= htmlspecialchars($user['phone_number'] ?? '') ?>">
            </div>
            <div class="mb-3">
              <label class="form-label">Ảnh đại diện</label>
              <div class="mb-2">
                <img src="<?= htmlspecialchars($user['avatar'] ?? 'img/shop/account/avatar.jpg') ?>" alt="avatar" class="rounded-circle" width="80" height="80" style="object-fit:cover;width:80px;height:80px;border-radius:50%;display:inline-block;">
              </div>
              <input type="file" name="avatar" accept="image/*" class="form-control">
              <div class="form-text">Cho phép JPG, PNG, GIF. Tối đa 2MB.</div>
            </div>
            <div class="mb-3">
              <label class="form-label">Mật khẩu mới (để trống nếu không đổi)</label>
              <input type="password" name="password" class="form-control">
            </div>
            <div class="d-flex gap-2">
              <button class="btn btn-primary" type="submit">Lưu thay đổi</button>
              <a class="btn btn-secondary" href="account-orders.php">Hủy</a>
            </div>
          </form>
        </div>
      </div>
    </section>
  </div>
</div>

<?php require_once 'files/footer.php'; ?>
