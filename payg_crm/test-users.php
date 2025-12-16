<?php
header('Content-Type: application/json');

try {
    require_once 'config/database.php';
    
    $db = getDB();
    
    // Get all users
    $stmt = $db->query("SELECT id, email, user_type, is_active, password_hash FROM users ORDER BY id");
    $users = $stmt->fetchAll();
    
    echo json_encode([
        'success' => true,
        'count' => count($users),
        'users' => $users
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>
