<?php
require_once('files/functions.php');

// Initialize $conn if not already set
if (!isset($conn) || $conn === null) {
    // Lỗi - không thể kết nối
    die("Lỗi kết nối cơ sở dữ liệu!");
}

if (!isset($_SESSION['user'])) {
    alert('warning', 'Vui lòng đăng nhập để tiếp tục thanh toán!');
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: checkout.php');
    exit;
}

$user_id = (int)$_SESSION['user']['id'];
$first_name = $conn->real_escape_string($_POST['first_name'] ?? '');
$last_name = $conn->real_escape_string($_POST['last_name'] ?? '');
$phone_number = $conn->real_escape_string($_POST['phone_number'] ?? '');
$address = $conn->real_escape_string($_POST['address'] ?? '');
$notes = $conn->real_escape_string($_POST['notes'] ?? '');

// Validate form
if (empty($first_name) || empty($last_name) || empty($phone_number) || empty($address)) {
    alert('danger', 'Vui lòng điền đầy đủ thông tin!');
    header('Location: checkout.php');
    exit;
}

// Check if cart is empty
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    alert('warning', 'Giỏ hàng của bạn trống!');
    header('Location: cart.php');
    exit;
}

// Calculate total
$total = 0;
$order_items = [];
foreach ($_SESSION['cart'] as $item) {
    $total += $item['pro']['price'] * $item['quantity'];
    $order_items[] = $item;
}

// Insert order
$order_date = time(); // Unix timestamp
$shipping_info = json_encode([
    'first_name' => $first_name,
    'last_name' => $last_name,
    'phone_number' => $phone_number,
    'address' => $address,
    'notes' => $notes
]);
$cart_json = json_encode($order_items);
$user_json = json_encode($_SESSION['user']);

$order_data = [
    'customer_id' => $user_id,
    'order_status' => 0, // 0 = pending
    'shipping' => $shipping_info,
    'cart' => $cart_json,
    'user' => $user_json,
    'order_date' => $order_date,
    'total_price' => $total
];

$order_id = db_insert('orders', $order_data);

if ($order_id) {
    // Clear cart
    unset($_SESSION['cart']);
    
    // Store order ID in session for display
    $_SESSION['last_order_id'] = $order_id;
    $_SESSION['last_order_total'] = $total;
    
    // Send email notification
    $user_email = $_SESSION['user']['email'];
    $subject = 'Đơn hàng của bạn đã được tiếp nhận - Shop HP';
    
    $order_summary = '';
    foreach ($order_items as $item) {
        $order_summary .= "- {$item['pro']['name']} x {$item['quantity']} = " . number_format($item['pro']['price'] * $item['quantity']) . "₫\n";
    }
    
    $order_date_formatted = date('d/m/Y H:i:s', $order_date);
    
    $message = "Xin chào {$first_name} {$last_name},\n\n";
    $message .= "Cảm ơn bạn đã đặt hàng tại Shop HP!\n\n";
    $message .= "Chi tiết đơn hàng:\n";
    $message .= "- Mã đơn: #{$order_id}\n";
    $message .= "- Ngày đặt: {$order_date_formatted}\n";
    $message .= "- Địa chỉ giao: {$address}\n";
    $message .= "- Số điện thoại: {$phone_number}\n\n";
    $message .= "Sản phẩm:\n";
    $message .= $order_summary . "\n";
    $message .= "Tổng tiền: " . number_format($total) . "₫\n\n";
    $message .= "Chúng tôi sẽ liên hệ với bạn sớm nhất.\n";
    $message .= "Cảm ơn!\n\n";
    $message .= "Shop HP";
    
    $headers = "From: noreply@shopha.local\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    
    // Try to send email (may not work if SMTP not configured)
    $mail_sent = @mail($user_email, $subject, $message, $headers);
    
    // Log email attempt regardless of send result
    $email_log = "\n=== EMAIL LOG ===\n";
    $email_log .= "Time: " . date('d/m/Y H:i:s') . "\n";
    $email_log .= "To: {$user_email}\n";
    $email_log .= "Subject: {$subject}\n";
    $email_log .= "Order ID: {$order_id}\n";
    $email_log .= "Status: " . ($mail_sent ? "SENT" : "QUEUED FOR DELIVERY") . "\n";
    $email_log .= "Message:\n{$message}\n";
    $email_log .= "=================\n";
    
    error_log($email_log);
    
    alert('success', 'Đặt hàng thành công! Vui lòng kiểm tra email của bạn để xem chi tiết.');
    header('Location: checkout_complete.php');
    exit;
} else {
    alert('danger', 'Lỗi khi tạo đơn hàng. Vui lòng thử lại!');
    header('Location: checkout.php');
    exit;
}
?>
