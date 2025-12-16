<?php
/**
 * Main Configuration File
 * PayG SuperChat CRM
 */

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone
date_default_timezone_set('Asia/Kolkata');

// Session configuration
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Define constants
define('BASE_PATH', dirname(__DIR__));
define('BASE_URL', '/payg/');
define('API_URL', BASE_URL . 'api/');

// Application settings
define('APP_NAME', 'PayG SuperChat CRM');
define('APP_VERSION', '1.0.0');

// Email settings
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'Care@payg.in');
define('SMTP_PASSWORD', ''); // Set this in production
define('SMTP_FROM_EMAIL', 'Care@payg.in');
define('SMTP_FROM_NAME', 'PayG Support');

// Twilio settings for call management
define('TWILIO_ACCOUNT_SID', ''); // Set this for production
define('TWILIO_AUTH_TOKEN', ''); // Set this for production
define('TWILIO_PHONE_NUMBER', '1600XXX'); // RBI-compliant number

// WhatsApp settings
define('WHATSAPP_API_KEY', ''); // Set this for production
define('WHATSAPP_PHONE_NUMBER', '+919876543200');

// OTP settings
define('OTP_EXPIRY_MINUTES', 10);
define('OTP_LENGTH', 6);

// File upload settings
define('MAX_FILE_SIZE', 10485760); // 10MB in bytes
define('ALLOWED_FILE_TYPES', ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx', 'xls', 'xlsx']);

// Pagination
define('ITEMS_PER_PAGE', 20);

// API settings
define('API_RATE_LIMIT', 100); // Requests per minute
define('JWT_SECRET_KEY', 'your-secret-key-here-change-in-production'); // Change in production
define('JWT_EXPIRY_HOURS', 24);

// Security
define('PASSWORD_MIN_LENGTH', 8);
define('SESSION_LIFETIME', 3600); // 1 hour

// Load database configuration
require_once __DIR__ . '/database.php';

// Autoload includes
spl_autoload_register(function ($class) {
    $file = BASE_PATH . '/includes/' . $class . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});
?>
