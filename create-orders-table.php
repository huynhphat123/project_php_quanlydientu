<?php
require_once('files/functions.php');

// Check if orders table exists, if not create it
$sql = "CREATE TABLE IF NOT EXISTS `orders` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `total_amount` DECIMAL(10, 2) NOT NULL,
  `status` VARCHAR(50) DEFAULT 'pending',
  `order_date` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `first_name` VARCHAR(100) NOT NULL,
  `last_name` VARCHAR(100) NOT NULL,
  `phone_number` VARCHAR(20) NOT NULL,
  `address` TEXT NOT NULL,
  `notes` TEXT,
  `items_json` LONGTEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

global $conn;
if ($conn->query($sql) === TRUE) {
    echo "✓ Bảng 'orders' đã được tạo thành công!";
} else {
    echo "✗ Lỗi khi tạo bảng: " . $conn->error;
}
?>
