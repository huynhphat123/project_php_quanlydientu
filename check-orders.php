<?php
require_once('files/functions.php');

echo "<pre>";
echo "KẾT QUẢ - KIỂM TRA ORDERS\n";
echo "===========================\n\n";

global $conn;

$result = $conn->query("SELECT COUNT(*) as total FROM orders");
$row = $result->fetch_assoc();
echo "Tổng số orders: {$row['total']}\n\n";

echo "Chi tiết các order gần đây:\n";
$query = $conn->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 10");
while($order = $query->fetch_assoc()) {
    echo "\n- Order #{$order['id']}\n";
    echo "  Customer ID: {$order['customer_id']}\n";
    echo "  Total: " . number_format($order['total_price']) . "₫\n";
    echo "  Status: " . ($order['order_status'] == 0 ? 'Pending' : 'Processed') . "\n";
    echo "  Created: {$order['created_at']}\n";
    
    $shipping = json_decode($order['shipping'], true);
    echo "  Shipping: {$shipping['first_name']} {$shipping['last_name']}, {$shipping['address']}\n";
}

echo "\n</pre>";
?>
