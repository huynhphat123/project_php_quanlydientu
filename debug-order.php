<?php
require_once('files/functions.php');

echo "<pre>";
echo "TEST CREATE ORDER\n";
echo "================\n\n";

// Test kết nối
global $conn;
if ($conn) {
    echo "✓ Kết nối DB thành công\n\n";
} else {
    echo "✗ Lỗi kết nối DB\n";
    exit;
}

// Test bảng orders tồn tại
$result = $conn->query("SHOW TABLES LIKE 'orders'");
if ($result && $result->num_rows > 0) {
    echo "✓ Bảng 'orders' tồn tại\n\n";
} else {
    echo "✗ Bảng 'orders' không tồn tại\n";
    echo "Chạy: http://localhost/manager_clothes/create-orders-table.php\n\n";
}

// Test insert
$test_data = [
    'user_id' => 1,
    'total_amount' => 100000,
    'status' => 'pending',
    'order_date' => date('Y-m-d H:i:s'),
    'first_name' => 'Test',
    'last_name' => 'User',
    'phone_number' => '0123456789',
    'address' => 'Test Address',
    'notes' => 'Test Notes',
    'items_json' => '[]'
];

echo "Test Insert:\n";
$result = db_insert('orders', $test_data);
if ($result) {
    echo "✓ Insert thành công - ID: $result\n";
} else {
    echo "✗ Insert thất bại\n";
    echo "Kiểm tra error log tại: htdocs/manager_clothes/error.log\n";
}

echo "</pre>";
?>
