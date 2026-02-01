<?php
// Kiểm tra error_log
$log_file = ini_get('error_log');
if (!$log_file) {
    $log_file = 'C:/xampp/apache/logs/error.log'; // Path mặc định XAMPP
}

echo "<h2>PHP Error Log:</h2>";
echo "Location: <strong>$log_file</strong><br>";

if (file_exists($log_file)) {
    echo "<pre>";
    // Lấy 50 dòng cuối cùng
    $lines = file($log_file);
    $last_50 = array_slice($lines, -50);
    
    // Hiển thị các dòng liên quan tới LOGIN
    $found = false;
    foreach ($last_50 as $line) {
        if (strpos($line, 'LOGIN') !== false || strpos($line, 'admin') !== false) {
            echo htmlspecialchars($line);
            $found = true;
        }
    }
    
    if (!$found) {
        echo "Không tìm thấy LOGIN logs. Hiển thị 20 dòng cuối:<br>";
        foreach (array_slice($last_50, -20) as $line) {
            echo htmlspecialchars($line);
        }
    }
    echo "</pre>";
} else {
    echo "Không tìm thấy error log file: $log_file<br>";
}

// Thử cách khác - kiểm tra trực tiếp SESSION sau login
echo "<h3>SESSION hiện tại:</h3>";
if (isset($_SESSION['user'])) {
    echo "<pre>";
    print_r($_SESSION['user']);
    echo "</pre>";
} else {
    echo "Chưa có SESSION user<br>";
}
?>
