<?php
/**
 * Pure PHP API Handler - Replaces Node.js server.js
 * Works on standard PHP hosting (no Node.js required)
 */

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 0); // Don't display errors in response
ini_set('log_errors', 1);

// CORS Headers
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'payg_crm');
define('DB_USER', 'root');
define('DB_PASS', '');

// Database connection
function getDB() {
    static $pdo = null;
    
    if ($pdo === null) {
        try {
            $pdo = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
        } catch (PDOException $e) {
            jsonResponse(['success' => false, 'error' => 'Database connection failed: ' . $e->getMessage()], 500);
            exit();
        }
    }
    
    return $pdo;
}

// Helper function to send JSON response
function jsonResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    echo json_encode($data);
    exit();
}

// Get request body
$input = file_get_contents('php://input');
$body = json_decode($input, true) ?? [];

// Parse request URI
$requestUri = $_SERVER['REQUEST_URI'];
$requestMethod = $_SERVER['REQUEST_METHOD'];

// Remove query string
$path = parse_url($requestUri, PHP_URL_PATH);

// Remove /api.php prefix if present
$path = str_replace('/api.php', '', $path);

// Route the request
try {
    // ===== AUTHENTICATION =====
    if ($requestMethod === 'POST' && preg_match('#^/api/auth/login(-unified)?$#', $path)) {
        require_once 'api/auth.php';
        handleLogin($body);
    }
    
    // ===== TICKETS =====
    elseif ($requestMethod === 'POST' && $path === '/api/tickets') {
        require_once 'api/tickets.php';
        createTicket($body);
    }
    elseif ($requestMethod === 'GET' && $path === '/api/tickets') {
        require_once 'api/tickets.php';
        getTickets($_GET);
    }
    elseif ($requestMethod === 'POST' && $path === '/api/tickets/my-tickets') {
        require_once 'api/tickets.php';
        getMyTickets($body);
    }
    elseif ($requestMethod === 'POST' && $path === '/api/tickets/department-tickets') {
        require_once 'api/tickets.php';
        getDepartmentTickets($body);
    }
    
    // ===== CUSTOMERS =====
    elseif ($requestMethod === 'POST' && preg_match('#^/api/customers/(lookup|search)$#', $path)) {
        require_once 'api/customers.php';
        lookupCustomer($body);
    }
    
    // ===== DEPARTMENTS =====
    elseif ($requestMethod === 'GET' && $path === '/api/departments') {
        require_once 'api/departments.php';
        getDepartments();
    }
    elseif ($requestMethod === 'POST' && $path === '/api/departments/stats') {
        require_once 'api/departments.php';
        getDepartmentStats($body);
    }
    
    // ===== KNOWLEDGE BASE =====
    elseif ($requestMethod === 'GET' && $path === '/api/kb/articles') {
        require_once 'api/kb.php';
        getKBArticles($_GET);
    }
    elseif ($requestMethod === 'POST' && $path === '/api/kb/articles') {
        require_once 'api/kb.php';
        createKBArticle($body);
    }
    elseif ($requestMethod === 'GET' && preg_match('#^/api/kb/articles/(\d+)$#', $path, $matches)) {
        require_once 'api/kb.php';
        getKBArticle($matches[1]);
    }
    elseif ($requestMethod === 'POST' && $path === '/api/kb/search') {
        require_once 'api/kb.php';
        searchKBArticles($body);
    }
    
    // ===== OTP =====
    elseif ($requestMethod === 'POST' && $path === '/api/otp/send') {
        jsonResponse(['success' => true, 'message' => 'OTP sent successfully', 'demo_otp' => '123456']);
    }
    elseif ($requestMethod === 'POST' && $path === '/api/otp/verify') {
        $isValid = ($body['otp_code'] ?? '') === '123456';
        jsonResponse(['success' => $isValid, 'message' => $isValid ? 'OTP verified' : 'Invalid OTP']);
    }
    
    // ===== ROUTING ANALYSIS =====
    elseif ($requestMethod === 'POST' && $path === '/api/routing/analyze') {
        require_once 'api/routing.php';
        analyzeRouting($body);
    }
    
    // ===== CONFIGURATION =====
    elseif ($requestMethod === 'GET' && $path === '/api/ticket-types') {
        require_once 'api/config.php';
        getTicketTypes();
    }
    elseif ($requestMethod === 'GET' && $path === '/api/sla-policies') {
        require_once 'api/config.php';
        getSLAPolicies();
    }
    elseif ($requestMethod === 'GET' && $path === '/api/escalation-rules') {
        require_once 'api/config.php';
        getEscalationRules();
    }
    
    // ===== NOT FOUND =====
    else {
        jsonResponse([
            'success' => false, 
            'error' => 'Endpoint not found',
            'path' => $path,
            'method' => $requestMethod
        ], 404);
    }
    
} catch (Exception $e) {
    jsonResponse([
        'success' => false,
        'error' => 'Server error: ' . $e->getMessage(),
        'trace' => $e->getTraceAsString()
    ], 500);
}
