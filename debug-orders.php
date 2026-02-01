<?php
require_once 'files/functions.php';

// Kiểm tra cấu trúc bảng orders
echo "<h2>Cấu trúc bảng ORDERS</h2>";
$result = $conn->query('DESCRIBE orders');
if($result) {
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['Field'] . "</td>";
        echo "<td>" . $row['Type'] . "</td>";
        echo "<td>" . $row['Null'] . "</td>";
        echo "<td>" . $row['Key'] . "</td>";
        echo "<td>" . ($row['Default'] ?? 'NULL') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "Lỗi: " . $conn->error;
}

echo "<br><br>";

// Test insert
echo "<h2>Test insert order</h2>";
$_SESSION['user'] = ['id' => 1, 'first_name' => 'Test', 'last_name' => 'User', 'email' => 'test@test.com'];
$_SESSION['cart'] = [];
$_SESSION['shipping'] = ['first_name' => 'Test', 'last_name' => 'User', 'address' => 'Test Address', 'phone_number' => '123456789'];

$result = db_insert('orders', [
    'customer_id' => 1,
    'order_status' => 1,
    'shipping' => json_encode($_SESSION['shipping']),
    'cart' => json_encode($_SESSION['cart']),
    'user' => json_encode($_SESSION['user']),
    'order_date' => time(),
    'total_price' => 100,
]);

if($result) {
    echo "✓ Insert thành công!";
} else {
    echo "✗ Insert thất bại!";
}
?>
