<?php
require_once('files/functions.php');

echo "<pre>";
echo "TEST INSERT VỚI CẤU TRÚC ĐÚNG\n";
echo "===============================\n\n";

global $conn;

// Test data với cấu trúc đúng
$test_data = [
    'customer_id' => 1,
    'order_status' => 0,
    'shipping' => json_encode([
        'first_name' => 'Test',
        'last_name' => 'User',
        'phone_number' => '0123456789',
        'address' => 'Test Address',
        'notes' => 'Test Notes'
    ]),
    'cart' => json_encode([]),
    'user' => json_encode(['id' => 1, 'name' => 'Test User']),
    'order_date' => time(),
    'total_price' => 100000
];

echo "Cột bảng 'orders':\n";
$result = $conn->query("DESC orders");
while($row = $result->fetch_assoc()) {
    echo "- {$row['Field']} ({$row['Type']})\n";
}
echo "\n";

echo "Data gửi:\n";
var_dump($test_data);
echo "\n";

// Test insert
$result = db_insert('orders', $test_data);
if ($result) {
    echo "✓ INSERT thành công - ID: $result\n";
    
    // Kiểm tra lại
    $check = $conn->query("SELECT * FROM orders WHERE id = $result");
    $order = $check->fetch_assoc();
    echo "\nData lưu trong DB:\n";
    var_dump($order);
} else {
    echo "✗ INSERT thất bại\n";
    echo "Error: " . $conn->error . "\n";
}

echo "</pre>";
?>
