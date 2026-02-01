<?php
require_once('files/functions.php');

echo "<pre>";
echo "KIỂM TRA USERS\n";
echo "===============\n\n";

global $conn;

// Kiểm tra bảng users tồn tại
$result = $conn->query("SHOW TABLES LIKE 'users'");
if ($result && $result->num_rows > 0) {
    echo "✓ Bảng 'users' tồn tại\n\n";
    
    // Hiển thị cấu trúc
    echo "Cấu trúc bảng:\n";
    $desc = $conn->query("DESC users");
    while($row = $desc->fetch_assoc()) {
        echo "- {$row['Field']} ({$row['Type']})\n";
    }
    echo "\n";
    
    // Hiển thị users
    echo "Users hiện tại:\n";
    $result = $conn->query("SELECT * FROM users");
    if($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "ID: {$row['id']}, Email: {$row['email']}, Name: {$row['name']}\n";
        }
    } else {
        echo "- Không có user nào!\n";
    }
} else {
    echo "✗ Bảng 'users' không tồn tại\n";
}

echo "</pre>";
?>
