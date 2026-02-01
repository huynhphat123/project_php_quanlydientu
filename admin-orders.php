<?php
require_once('files/functions.php');

// Check if admin
$is_admin = isset($_SESSION['user']) && ($_SESSION['user']['role'] === 'admin' || $_SESSION['user']['role'] === 'Admin');

if (!$is_admin) {
    alert('danger', 'Chỉ admin mới có thể truy cập trang này!');
    header('Location: index.php');
    exit;
}

// Handle order status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id']) && isset($_POST['status'])) {
    global $conn;
    $order_id = (int)$_POST['order_id'];
    $status = (int)$_POST['status'];
    
    $conn->query("UPDATE orders SET order_status = $status WHERE id = $order_id");
    alert('success', 'Cập nhật trạng thái đơn hàng thành công!');
    header('Location: admin-orders.php');
    exit;
}

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý đơn hàng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/theme.min.css">
</head>
<body>

<div class="container py-5">
    <div class="row">
        <section class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="h3 mb-0">Xem tổng đơn hàng</h2>
                <a href="admin-dashboard.php" class="btn btn-secondary"><i class="ci-arrow-left me-2"></i>Quay lại</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Mã đơn</th>
                            <th>Khách hàng</th>
                            <th>Tổng tiền</th>
                            <th>Ngày đặt</th>
                            <th>Trạng thái</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        global $conn;
                        $result = $conn->query("SELECT o.*, u.email FROM orders o LEFT JOIN users u ON o.customer_id = u.id ORDER BY o.created_at DESC");
                        
                        while ($order = $result->fetch_assoc()) {
                            $status_text = $order['order_status'] == 0 ? 'Chờ xử lý' : 'Đã xử lý';
                            $status_badge = $order['order_status'] == 0 ? 'bg-warning' : 'bg-success';
                            $shipping = json_decode($order['shipping'], true);
                            
                            echo '<tr>';
                            echo '<td><strong>#' . $order['id'] . '</strong></td>';
                            echo '<td>';
                            echo $shipping['first_name'] . ' ' . $shipping['last_name'];
                            echo '<br><small class="text-muted">' . ($order['email'] ?? 'N/A') . '</small>';
                            echo '</td>';
                            echo '<td><strong>' . number_format($order['total_price']) . '₫</strong></td>';
                            echo '<td>' . date('d/m/Y H:i', $order['order_date']) . '</td>';
                            echo '<td><span class="badge ' . $status_badge . '">' . $status_text . '</span></td>';
                            echo '<td>';
                            echo '<form method="POST" style="display:inline;">';
                            echo '<input type="hidden" name="order_id" value="' . $order['id'] . '">';
                            echo '<select name="status" class="form-select form-select-sm" onchange="this.form.submit()" style="width:auto;display:inline-block;">';
                            echo '<option value="0" ' . ($order['order_status'] == 0 ? 'selected' : '') . '>Chờ xử lý</option>';
                            echo '<option value="1" ' . ($order['order_status'] == 1 ? 'selected' : '') . '>Đã xử lý</option>';
                            echo '</select>';
                            echo '</form>';
                            echo '</td>';
                            echo '</tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/theme.min.js"></script>
</body>
</html>



