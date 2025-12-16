<?php
header('Content-Type: application/json');

// Test password hashing
$password = 'password123';
$hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';

$verified = password_verify($password, $hash);

echo json_encode([
    'success' => true,
    'password' => $password,
    'hash' => $hash,
    'verified' => $verified,
    'php_version' => phpversion(),
    'password_algo' => PASSWORD_BCRYPT
]);
?>
