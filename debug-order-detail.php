<?php
require_once('files/functions.php');

echo "<pre>";
echo "TEST INSERT CHI TIẾT\n";
echo "====================\n\n";

// Test data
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

echo "Data gửi:\n";
var_dump($test_data);
echo "\n";

// Kiểm tra cột bảng
global $conn;
$result = $conn->query("DESC orders");
echo "Cột bảng 'orders':\n";
while($row = $result->fetch_assoc()) {
    echo "- {$row['Field']} ({$row['Type']}) " . ($row['Null'] == 'NO' ? '[REQUIRED]' : '[OPTIONAL]') . "\n";
}

echo "\n";

// Thủ công build SQL
$sql = "INSERT INTO orders (";
$first = true;
foreach($test_data as $key => $value) {
    if(!$first) $sql .= ", ";
    $sql .= $key;
    $first = false;
}
$sql .= ") VALUES (";

$first = true;
foreach($test_data as $key => $value) {
    if(!$first) $sql .= ", ";
    if(is_string($value)) {
        $value = $conn->real_escape_string($value);
        $sql .= "'$value'";
    } else {
        $sql .= $value;
    }
    $first = false;
}
$sql .= ")";

echo "SQL Query:\n";
echo $sql;
echo "\n\n";

// Execute
if($conn->query($sql) === TRUE) {
    echo "✓ INSERT thành công - ID: " . $conn->insert_id . "\n";
} else {
    echo "✗ INSERT thất bại\n";
    echo "Error: " . $conn->error . "\n";
}

echo "</pre>";
?>
