<?php
/**
 * Authentication API Endpoints
 */

// required dependencies
require_once '../config/config.php';
require_once '../includes/utils.php';
require_once '../config/database.php';

// router inputs (from index.php)
global $segments, $input;

// WHICH AUTH ACTION?
$action = $segments[1] ?? null;

switch ($action) {

    case 'login-unified':
        handleLogin($input);
        exit;

    default:
        jsonResponse([
            'success' => false,
            'error' => 'Unknown auth action: ' . $action
        ], 404);
}



/**
 * HANDLE LOGIN
 */
function handleLogin($body) {

    $email = $body['email'] ?? '';
    $password = $body['password'] ?? '';
    $userType = $body['user_type'] ?? '';

    if (!$email || !$password || !$userType) {
        jsonResponse(['success' => false, 'error' => 'Missing required fields'], 400);
    }

    $db = getDB();

    if (!$db) {
        jsonResponse(['success' => false, 'error' => 'Database connection failed'], 500);
    }

    // FIXED QUERY: use is_active instead of status
    $stmt = $db->prepare("
        SELECT * FROM users 
        WHERE email = ? 
        AND user_type = ? 
        AND is_active = 1
        LIMIT 1
    ");

    $stmt->execute([$email, $userType]);
    $user = $stmt->fetch();

    if (!$user) {
        jsonResponse(['success' => false, 'error' => 'Invalid email or user type'], 401);
    }

    // FIXED PASSWORD LOGIC — use password_hash column
    $hash = $user['password_hash'] ?? null;

    if (!$hash || !password_verify($password, $hash)) {
        jsonResponse(['success' => false, 'error' => 'Invalid password'], 401);
    }

    // Additional user-type data
    if ($userType === 'employee') {

        $stmt = $db->prepare("
            SELECT e.*, d.name as department_name
            FROM employees e
            LEFT JOIN departments d ON e.primary_department_id = d.id
            WHERE e.user_id = ?
        ");
        $stmt->execute([$user['id']]);
        $user['employee'] = $stmt->fetch();

        $role = $user['employee']['role'] ?? 'agent';

        $user['permissions'] = [
            'can_create_tickets'       => true,
            'can_assign_tickets'       => $role !== 'agent',
            'can_manage_departments'   => $role === 'admin',
            'can_manage_sla'           => $role === 'admin',
            'can_view_reports'         => true
        ];
    }

    elseif ($userType === 'client') {
        $stmt = $db->prepare("SELECT * FROM clients WHERE user_id = ?");
        $stmt->execute([$user['id']]);
        $user['client'] = $stmt->fetch();
    }

    elseif ($userType === 'department_admin') {

        // auto-detect department based on email prefix
        $deptCode = null;

        if (strpos($email, 'dept.sales') !== false)      $deptCode = 'SALES';
        elseif (strpos($email, 'dept.service') !== false) $deptCode = 'SERVICE';
        elseif (strpos($email, 'dept.tech') !== false)    $deptCode = 'TECH';
        elseif (strpos($email, 'dept.accounts') !== false)$deptCode = 'ACCOUNTS';

        if ($deptCode) {
            $stmt = $db->prepare("SELECT * FROM departments WHERE code = ?");
            $stmt->execute([$deptCode]);
            $user['department'] = $stmt->fetch();
        }
    }

    // SUCCESS
    jsonResponse([
        'success' => true,
        'message' => 'Login successful',
        'user' => $user
    ]);
}

?>