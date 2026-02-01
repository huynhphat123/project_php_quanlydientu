<?php
require_once('files/functions.php');

echo "<pre>";
echo "TEST INSERT VỚI USER ID HỢP LỆ\n";
echo "===================================\n\n";

global $conn;

// Test data với cấu trúc đúng
$test_data = [
    'customer_id' => 12,  // User ID hợp lệ
    'order_status' => 0,
    'shipping' => json_encode([
        'first_name' => 'Test',
        'last_name' => 'User',
        'phone_number' => '0123456789',
        'address' => 'Test Address',
        'notes' => 'Test Notes'
    ]),
    'cart' => json_encode([]),
    'user' => json_encode(['id' => 12, 'email' => 'phathuynh8911@gmail.com']),
    'order_date' => time(),
    'total_price' => 100000
];

echo "Test data:\n";
echo "customer_id: 12 (phathuynh8911@gmail.com)\n";
echo "order_status: 0\n";
echo "total_price: 100000\n\n";

// Test insert
$result = db_insert('orders', $test_data);
if ($result) {
    echo "✓ INSERT thành công - Order ID: $result\n\n";
    
    // Kiểm tra lại
    $check = $conn->query("SELECT * FROM orders WHERE id = $result");
    $order = $check->fetch_assoc();
    echo "Chi tiết order lưu:\n";
    echo "- ID: {$order['id']}\n";
    echo "- Customer: {$order['customer_id']}\n";
    echo "- Status: {$order['order_status']}\n";
    echo "- Total: {$order['total_price']}\n";
    echo "- Date: " . date('d/m/Y H:i:s', $order['order_date']) . "\n";
    echo "- Shipping Info: " . $order['shipping'] . "\n";
} else {
    echo "✗ INSERT thất bại\n";
    echo "Error: " . $conn->error . "\n";
}

echo "</pre>";
?>
