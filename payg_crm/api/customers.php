<?php
/**
 * Customers API Endpoints
 */

function lookupCustomer($body) {
    $db = getDB();
    
    $mobile = $body['mobile'] ?? '';
    $email = $body['email'] ?? '';
    
    $customer = null;
    
    if ($mobile) {
        $stmt = $db->prepare("
            SELECT c.*, u.name, u.email, u.phone 
            FROM clients c
            JOIN users u ON c.user_id = u.id
            WHERE c.registered_mobile = ?
        ");
        $stmt->execute([$mobile]);
        $customer = $stmt->fetch();
    } elseif ($email) {
        $stmt = $db->prepare("
            SELECT c.*, u.name, u.phone 
            FROM clients c
            JOIN users u ON c.user_id = u.id
            WHERE u.email = ?
        ");
        $stmt->execute([$email]);
        $customer = $stmt->fetch();
    }
    
    if ($customer) {
        jsonResponse([
            'success' => true,
            'found' => true,
            'customer' => [
                'id' => $customer['id'],
                'name' => $customer['name'],
                'company' => $customer['business_name'],
                'email' => $customer['email'],
                'phone' => $customer['phone'] ?? $customer['registered_mobile'],
                'merchant_type' => $customer['merchant_type'],
                'tier' => $customer['tier'],
                'existing' => true
            ]
        ]);
    }
    
    jsonResponse([
        'success' => true,
        'found' => false,
        'customer' => null
    ]);
}
