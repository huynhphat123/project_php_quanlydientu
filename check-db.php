<?php
require_once 'files/functions.php';

// Kiểm tra xem có bảng orders không
echo "<h2>Kiểm tra Database</h2>";

// List all tables
echo "<h3>Các bảng trong database:</h3>";
$result = $conn->query("SHOW TABLES");
if($result) {
    echo "<ul>";
    while($row = $result->fetch_row()) {
        echo "<li>" . $row[0] . "</li>";
    }
    echo "</ul>";
} else {
    echo "Lỗi: " . $conn->error;
}

echo "<br>";

// Check if orders table exists
echo "<h3>Kiểm tra bảng 'orders':</h3>";
$result = $conn->query("SHOW TABLES LIKE 'orders'");
if($result && $result->num_rows > 0) {
    echo "✓ Bảng 'orders' tồn tại<br>";
    
    // Show structure
    echo "<h3>Cấu trúc bảng orders:</h3>";
    $result = $conn->query("DESCRIBE orders");
    echo "<pre>";
    while($row = $result->fetch_assoc()) {
        echo json_encode($row, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "<br>";
    }
    echo "</pre>";
} else {
    echo "✗ Bảng 'orders' không tồn tại!<br>";
    echo "Lỗi: " . $conn->error;
}
?>
