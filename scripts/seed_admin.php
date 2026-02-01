<?php
// Seed script to create a sample admin user.
// Usage (CLI): php scripts/seed_admin.php
// Or open in browser: http://localhost/manager_clothes/scripts/seed_admin.php

require_once __DIR__ . '/../files/functions.php';

$email = 'admin@example.com';
$check = $conn->query("SELECT id FROM users WHERE email='" . $conn->real_escape_string($email) . "'");
if ($check && $check->num_rows > 0) {
    $row = $check->fetch_assoc();
    echo "Admin already exists (id=" . $row['id'] . ") with email: $email\n";
    exit;
}

$password = 'Admin@123'; // change after creation
$password_hash = password_hash($password, PASSWORD_DEFAULT);
$first_name = 'Admin';
$last_name = 'User';
$phone = '0000000000';
$created = time();

$sql = "INSERT INTO users (first_name, last_name, email, phone_number, password, role, created) VALUES ('" .
    $conn->real_escape_string($first_name) . "', '" .
    $conn->real_escape_string($last_name) . "', '" .
    $conn->real_escape_string($email) . "', '" .
    $conn->real_escape_string($phone) . "', '" .
    $conn->real_escape_string($password_hash) . "', 'admin', " .
    $created . ")";

if ($conn->query($sql)) {
    echo "Created admin user: $email with password: $password\n";
} else {
    echo "Failed to create admin: " . $conn->error . "\n";
}

?>
