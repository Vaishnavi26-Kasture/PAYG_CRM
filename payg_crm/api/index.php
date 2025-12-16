<?php
/**
 * API Router
 * PayG SuperChat CRM - REST API Entry Point
 */
ob_clean();
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json');

ini_set('display_errors', 1);
error_reporting(E_ALL);

ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/api-error.log');

header('Content-Type: application/json');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once '../config/config.php';
require_once '../includes/utils.php';
require_once '../config/database.php';

// Get request method and path
$method = $_SERVER['REQUEST_METHOD'];

// Get the path part of the URL (no query string)
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Break into segments: e.g. /payg/api/auth/login-unified -> ['payg','api','auth','login-unified']
$parts = explode('/', trim($path, '/'));

// Find the 'api' segment and keep everything after it
$apiIndex = array_search('api', $parts);
if ($apiIndex !== false) {
    $segments = array_slice($parts, $apiIndex + 1);  // ['auth','login-unified']
} else {
    $segments = $parts; // fallback
}


// Get request body for POST/PUT
$input = json_decode(file_get_contents('php://input'), true);

// Route requests
try {
    $db = getDB();
    
    // Authentication endpoints
    if ($segments[0] === 'auth') {
        require_once 'auth.php';
        exit;
    }
    
    // Chat/Customer endpoints
    if ($segments[0] === 'chat') {
        require_once 'chat.php';
        exit;
    }
    
    // OTP endpoints
    if ($segments[0] === 'otp') {
        require_once 'otp.php';
        exit;
    }
    
    // Ticket endpoints
    if ($segments[0] === 'tickets') {
        require_once 'tickets.php';
        exit;
    }
    
    // Call endpoints
    if ($segments[0] === 'calls') {
        require_once 'calls.php';
        exit;
    }
    
    // Email endpoints
    if ($segments[0] === 'emails') {
        require_once 'emails.php';
        exit;
    }
    
    // Customer endpoints
    if ($segments[0] === 'customers') {
        require_once 'customers.php';
        exit;
    }
    
    // Team endpoints
    if ($segments[0] === 'teams') {
        require_once 'teams.php';
        exit;
    }
    
    // Agent endpoints
    if ($segments[0] === 'agents') {
        require_once 'agents.php';
        exit;
    }
    
    // Knowledge Base endpoints
    if ($segments[0] === 'kb') {
        require_once 'kb.php';
        exit;
    }
    
    // Reports endpoints
    if ($segments[0] === 'reports') {
        require_once 'reports.php';
        exit;
    }
    
    // Admin endpoints
    if ($segments[0] === 'admin') {
        require_once 'admin.php';
        exit;
    }
    
    // Settings endpoints
    if ($segments[0] === 'settings') {
        require_once 'settings.php';
        exit;
    }
    
    // If no route matched
    jsonResponse(['error' => 'Endpoint not found'], 404);
    
} catch (Exception $e) {
    jsonResponse(['error' => $e->getMessage()], 500);
}
?>
