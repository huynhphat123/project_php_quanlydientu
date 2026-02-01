<?php
// Show PHP configuration
echo "<h2>PHP Configuration</h2>";
echo "Error Log: " . ini_get('error_log') . "<br>";
echo "Display Errors: " . ini_get('display_errors') . "<br>";
echo "Log Errors: " . ini_get('log_errors') . "<br>";

echo "<h2>Last 20 lines of error_log (nếu tồn tại)</h2>";

$error_log = ini_get('error_log');
if(file_exists($error_log)) {
    $lines = file($error_log);
    $last_lines = array_slice($lines, -20);
    echo "<pre>";
    foreach($last_lines as $line) {
        echo htmlspecialchars($line);
    }
    echo "</pre>";
} else {
    echo "Error log không tìm thấy tại: " . $error_log;
}
?>
