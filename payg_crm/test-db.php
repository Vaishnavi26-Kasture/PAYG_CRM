<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "<h3>Loading DB...</h3>";

require_once 'config/database.php';

echo "<h3>DB Loaded. Getting Connection...</h3>";

$db = getDB();

if (!$db) {
    echo "<h2 style='color:red'>DB connection returned NULL</h2>";
    exit;
}

echo "<h3>Connected. Running Query...</h3>";

try {
    $stmt = $db->query("SELECT id, email, user_type, is_active, password_hash FROM users");
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "<pre>";
    print_r($rows);
    echo "</pre>";
} catch (Exception $e) {
    echo "<h2 style='color:red'>Query Error:</h2>";
    echo "<pre>";
    echo $e->getMessage();
    echo "</pre>";
}
?>