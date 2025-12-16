<?php
/**
 * AI Routing API
 */

function analyzeRouting($body) {
    $message = strtolower($body['message'] ?? '');
    
    $department = 'Customer Service';
    $priority = 'medium';
    
    if (strpos($message, 'technical') !== false || strpos($message, 'bug') !== false || strpos($message, 'error') !== false) {
        $department = 'Technical Support';
        $priority = 'high';
    } elseif (strpos($message, 'bill') !== false || strpos($message, 'payment') !== false || strpos($message, 'refund') !== false) {
        $department = 'Accounts & Billing';
        $priority = 'medium';
    } elseif (strpos($message, 'urgent') !== false || strpos($message, 'critical') !== false) {
        $priority = 'critical';
    }
    
    jsonResponse([
        'success' => true,
        'analysis' => [
            'suggested_team' => $department,
            'priority' => $priority,
            'confidence' => 0.85,
            'keywords' => ['technical', 'support']
        ]
    ]);
}
