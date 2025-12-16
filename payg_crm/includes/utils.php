<?php
/**
 * Utility Functions
 * PayG SuperChat CRM
 */

/**
 * Generate unique ticket number
 * @return string
 */
function generateTicketNumber() {
    $year = date('Y');
    $random = str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
    return "TKT-{$year}-{$random}";
}

/**
 * Generate OTP code
 * @param int $length
 * @return string
 */
function generateOTP($length = 6) {
    $min = pow(10, $length - 1);
    $max = pow(10, $length) - 1;
    return (string) mt_rand($min, $max);
}

/**
 * Validate email format
 * @param string $email
 * @return bool
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate mobile format (Indian)
 * @param string $mobile
 * @return bool
 */
function validateMobile($mobile) {
    $mobile = preg_replace('/[\s\-]/', '', $mobile);
    return preg_match('/^(\+91)?[6-9]\d{9}$/', $mobile);
}

/**
 * Validate URL format
 * @param string $url
 * @return bool
 */
function validateURL($url) {
    return filter_var($url, FILTER_VALIDATE_URL) !== false;
}

/**
 * Sanitize input string
 * @param string $data
 * @return string
 */
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Hash password
 * @param string $password
 * @return string
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

/**
 * Verify password
 * @param string $password
 * @param string $hash
 * @return bool
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Send JSON response
 * @param mixed $data
 * @param int $status
 */
function jsonResponse($data, $status = 200) {
    http_response_code($status);
    echo json_encode($data);
    exit;
}

/**
 * AI/NLP routing based on keywords
 * @param string $message
 * @return array ['type' => string, 'confidence' => float]
 */
function analyzeInquiry($message) {
    $messageLower = strtolower($message);
    
    // Keywords for each inquiry type
    $keywords = [
        'sales' => ['price', 'pricing', 'cost', 'buy', 'purchase', 'plan', 'subscription', 'demo', 'trial'],
        'service' => ['help', 'support', 'issue', 'problem', 'not working', 'inquiry', 'question', 'how to'],
        'technical' => ['error', 'bug', 'technical', 'integration', 'api', 'code', 'developer', 'crash', 'down'],
        'transaction' => ['payment', 'transaction', 'refund', 'invoice', 'billing', 'charge', 'account', 'reconciliation', 'settlement'],
        'callback' => ['callback', 'call back', 'call me', 'phone', 'contact me']
    ];
    
    $scores = [];
    
    foreach ($keywords as $type => $words) {
        $count = 0;
        foreach ($words as $word) {
            if (strpos($messageLower, $word) !== false) {
                $count++;
            }
        }
        $scores[$type] = $count;
    }
    
    $maxScore = max($scores);
    
    if ($maxScore === 0) {
        return ['type' => 'service', 'confidence' => 0.5]; // Default to service
    }
    
    $type = array_search($maxScore, $scores);
    $confidence = min(0.5 + ($maxScore * 0.15), 0.95);
    
    return ['type' => $type, 'confidence' => $confidence];
}

/**
 * Get team ID by inquiry type
 * @param PDO $db
 * @param string $inquiryType
 * @return int|null
 */
function getTeamId($db, $inquiryType) {
    $teamMapping = [
        'sales' => 'Sales',
        'service' => 'Service',
        'technical' => 'Technical',
        'transaction' => 'Accounts',
        'callback' => 'Sales'
    ];
    
    $teamName = $teamMapping[$inquiryType] ?? 'Service';
    
    $stmt = $db->prepare("SELECT id FROM teams WHERE name = ?");
    $stmt->execute([$teamName]);
    $team = $stmt->fetch();
    
    return $team ? $team['id'] : null;
}

/**
 * Calculate SLA due date
 * @param string $inquiryType
 * @param string $priority
 * @return string DateTime string
 */
function calculateSLA($inquiryType, $priority = 'medium') {
    $db = getDB();
    
    $stmt = $db->prepare("
        SELECT resolution_time 
        FROM sla_policies 
        WHERE inquiry_type = ? AND priority = ? AND is_active = 1
        LIMIT 1
    ");
    $stmt->execute([$inquiryType, $priority]);
    $sla = $stmt->fetch();
    
    $minutes = $sla ? $sla['resolution_time'] : 480; // Default 8 hours
    
    return date('Y-m-d H:i:s', strtotime("+{$minutes} minutes"));
}

/**
 * Format date for display
 * @param string $datetime
 * @param string $format
 * @return string
 */
function formatDate($datetime, $format = 'd M Y, h:i A') {
    return date($format, strtotime($datetime));
}

/**
 * Get time ago string
 * @param string $datetime
 * @return string
 */
function timeAgo($datetime) {
    $timestamp = strtotime($datetime);
    $diff = time() - $timestamp;
    
    if ($diff < 60) return 'just now';
    if ($diff < 3600) return floor($diff / 60) . ' mins ago';
    if ($diff < 86400) return floor($diff / 3600) . ' hours ago';
    if ($diff < 604800) return floor($diff / 86400) . ' days ago';
    
    return formatDate($datetime);
}

/**
 * Send OTP via email
 * @param string $email
 * @param string $otp
 * @return bool
 */
function sendOTPEmail($email, $otp) {
    // In production, integrate with actual email service
    // For now, log to error log
    error_log("OTP for {$email}: {$otp}");
    return true;
}

/**
 * Send OTP via SMS
 * @param string $mobile
 * @param string $otp
 * @return bool
 */
function sendOTPSMS($mobile, $otp) {
    // In production, integrate with SMS gateway
    // For now, log to error log
    error_log("OTP for {$mobile}: {$otp}");
    return true;
}

/**
 * Check if user is authenticated
 * @return bool
 */
function isAuthenticated() {
    return isset($_SESSION['agent_id']) && !empty($_SESSION['agent_id']);
}

/**
 * Check if user has role
 * @param string|array $roles
 * @return bool
 */
function hasRole($roles) {
    if (!isAuthenticated()) return false;
    
    $userRole = $_SESSION['role'] ?? '';
    
    if (is_array($roles)) {
        return in_array($userRole, $roles);
    }
    
    return $userRole === $roles;
}

/**
 * Require authentication
 */
function requireAuth() {
    if (!isAuthenticated()) {
        jsonResponse(['error' => 'Unauthorized'], 401);
    }
}

/**
 * Require specific role
 * @param string|array $roles
 */
function requireRole($roles) {
    requireAuth();
    
    if (!hasRole($roles)) {
        jsonResponse(['error' => 'Forbidden'], 403);
    }
}

/**
 * Log activity
 * @param int $agentId
 * @param string $activityType
 * @param string $details
 */
function logActivity($agentId, $activityType, $details = null) {
    $db = getDB();
    
    $stmt = $db->prepare("
        INSERT INTO agent_activity (agent_id, activity_type, details)
        VALUES (?, ?, ?)
    ");
    $stmt->execute([$agentId, $activityType, $details]);
}
?>
