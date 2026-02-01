<?php
require_once __DIR__ . '/../files/functions.php';

echo "Checking for avatar column in users table...\n";
$res = $conn->query("SHOW COLUMNS FROM `users` LIKE 'avatar'");
if ($res && $res->num_rows > 0) {
    echo "Column 'avatar' already exists.\n";
    exit(0);
}

$sql = "ALTER TABLE `users` ADD `avatar` VARCHAR(255) NULL DEFAULT 'img/shop/account/avatar.jpg' AFTER `phone_number'";
// Some schemas might have different column ordering, use a safer ALTER without AFTER
$sql = "ALTER TABLE `users` ADD `avatar` VARCHAR(255) NULL DEFAULT 'img/shop/account/avatar.jpg'";

if ($conn->query($sql) === TRUE) {
    echo "Added column 'avatar' to users table.\n";
} else {
    echo "Failed to add column: " . $conn->error . "\n";
    exit(1);
}

// Refresh session user if running from browser/CLI after web requests
echo "Done. You can now retry updating the profile.\n";

?>
