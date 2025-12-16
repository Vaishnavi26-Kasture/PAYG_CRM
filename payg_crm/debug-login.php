<?php
require_once '../config/database.php';

$db = getDB();

$email = "admin@payg.in";
$userType = "employee";
$password = "password123";

echo "Testing auth...\n\n";

$stmt = $db->prepare("SELECT * FROM users WHERE email=? AND user_type=? AND is_active=1");
$stmt->execute([$email, $userType]);
$user = $stmt->fetch();

echo "User row:\n";
var_dump($user);

echo "\nPassword_HASH: " . $user['password_hash'] . "\n";

echo "\nPassword verify result: ";
var_dump(password_verify($password, $user['password_hash']));


?>