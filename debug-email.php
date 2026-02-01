<?php
require_once('files/functions.php');

echo "<pre>";
echo "KIỂM TRA EMAIL CONFIGURATION\n";
echo "==============================\n\n";

// Kiểm tra mail function
if (function_exists('mail')) {
    echo "✓ mail() function available\n";
} else {
    echo "✗ mail() function NOT available\n";
    exit;
}

// Kiểm tra php.ini settings
echo "\nPHP.ini Email Settings:\n";
echo "- sendmail_path: " . ini_get('sendmail_path') . "\n";
echo "- SMTP: " . ini_get('SMTP') . "\n";
echo "- smtp_port: " . ini_get('smtp_port') . "\n";
echo "- sendmail_from: " . ini_get('sendmail_from') . "\n";

// Test send email
echo "\n\nTEST SEND EMAIL\n";
echo "=================\n\n";

$to = "phathuynh8911@gmail.com";
$subject = "[TEST] Thông báo từ Shop HP";
$message = "Đây là email test từ Shop HP.\n";
$message .= "Nếu bạn nhận được email này, hệ thống email đang hoạt động!\n";
$message .= "\nThời gian: " . date('d/m/Y H:i:s');

$headers = "From: noreply@shopha.local\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

$result = @mail($to, $subject, $message, $headers);

if ($result) {
    echo "✓ Email sent successfully\n";
    echo "To: $to\n";
    echo "Subject: $subject\n";
    echo "\nNote: Email may take a few minutes to arrive\n";
    echo "Check spam folder if not found in inbox\n";
} else {
    echo "✗ Email send failed\n";
    echo "Possible causes:\n";
    echo "1. SMTP not configured in php.ini\n";
    echo "2. Sendmail not available on server\n";
    echo "3. Server firewall blocking SMTP\n";
    echo "\nFor localhost testing, you may need to:\n";
    echo "1. Configure php.ini with sendmail_path\n";
    echo "2. Use a 3rd-party SMTP service\n";
    echo "3. Or check htdocs/manager_clothes/error.log for details\n";
}

echo "\n</pre>";
?>
