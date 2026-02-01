<?php
require_once ('files/functions.php');
require_admin();

$id = $_GET['id'] ?? 0;
$product = get_product($id);

if (!$product['pro']) {
  alert('danger', 'Sản phẩm không tồn tại.');
  header('Location: admin-products.php');
  exit();
}

// Process POST before sending any output so header() redirects work
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $data = [
    'name' => $_POST['name'] ?? '',
    'description' => $_POST['description'] ?? '',
    'buying_price' => $_POST['buying_price'] ?? 0,
    'price' => $_POST['price'] ?? 0,
    'category_id' => $_POST['category_id'] ?? 0,
  ];

  // Handle image upload if provided
  if (!empty($_FILES['photo_1']) && $_FILES['photo_1']['error'] === UPLOAD_ERR_OK) {
    $imgs = upload_images($_FILES);
    if (!empty($imgs)) {
      $data['photos'] = json_encode($imgs);
    }
  }

  global $conn;
  $name = $conn->real_escape_string($data['name']);
  $description = $conn->real_escape_string($data['description']);
  $buying = (int)$data['buying_price'];
  $price = (int)$data['price'];
  $cat_id = (int)$data['category_id'];

  $sql = "UPDATE products SET name='{$name}', description='{$description}', buying_price={$buying}, price={$price}, category_id={$cat_id}";
  
  // Add photos to SQL if new image was uploaded
  if (isset($data['photos'])) {
    $photos = $conn->real_escape_string($data['photos']);
    $sql .= ", photos='{$photos}'";
  }
  
  $sql .= " WHERE id=$id";
  
  if ($conn->query($sql)) {
    alert('success', 'Cập nhật sản phẩm thành công.');
    header('Location: admin-products.php');
    exit();
  } else {
    alert('danger', 'Lỗi: ' . $conn->error);
  }
}

require_once ('files/header.php');
?>

<div class="page-title-overlap bg-dark pt-4">
  <div class="container d-lg-flex justify-content-between py-2 py-lg-3">
    <div>
      <h1 class="h2 mb-0">Sửa sản phẩm</h1>
    </div>
  </div>
</div>

<div class="container pb-5 mb-2 mb-md-4">
  <div class="row">
    <div class="col-md-8 offset-md-2">
      <div class="card">
        <div class="card-body">
          <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
              <label class="form-label">Tên sản phẩm</label>
              <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($product['pro']['name']) ?>" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Mô tả</label>
              <textarea class="form-control" name="description" rows="4"><?= htmlspecialchars($product['pro']['description']) ?></textarea>
            </div>

            <div class="row">
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label">Giá mua</label>
                  <input type="number" class="form-control" name="buying_price" value="<?= $product['pro']['buying_price'] ?>" required>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label">Giá bán</label>
                  <input type="number" class="form-control" name="price" value="<?= $product['pro']['price'] ?>" required>
                </div>
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label">Danh mục</label>
              <select class="form-control" name="category_id" required>
                <option value="">-- Chọn danh mục --</option>
                <?php
                  $categories = db_select('categories', ' 1 ORDER BY id DESC ');
                  foreach ($categories as $cat) {
                    $selected = ($product['pro']['category_id'] == $cat['id']) ? 'selected' : '';
                    echo '<option value="' . $cat['id'] . '" ' . $selected . '>' . htmlspecialchars($cat['name']) . '</option>';
                  }
                ?>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label">Ảnh sản phẩm hiện tại</label>
              <div class="mb-2">
                <img src="<?= get_product_thumb($product['pro']['photos']) ?>" alt="<?= htmlspecialchars($product['pro']['name']) ?>" style="max-width: 200px; height: auto; border-radius: 4px;">
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label">Thay đổi ảnh sản phẩm (tùy chọn)</label>
              <input type="file" class="form-control" name="photo_1" accept=".jpg,.jpeg,.png">
              <div class="form-text">Để trống nếu không muốn thay đổi ảnh</div>
            </div>

            <div class="d-flex gap-2">
              <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
              <a href="admin-products.php" class="btn btn-secondary">Quay lại</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require_once('files/footer.php'); ?>
