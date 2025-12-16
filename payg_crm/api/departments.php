<?php
/**
 * Departments API Endpoints
 */

function getDepartments() {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM departments ORDER BY name");
    $stmt->execute();
    $departments = $stmt->fetchAll();
    
    jsonResponse(['success' => true, 'departments' => $departments]);
}

function getDepartmentStats($body) {
    $db = getDB();
    $deptId = $body['department_id'] ?? 0;
    
    // Get ticket status breakdown
    $stmt = $db->prepare("
        SELECT status, COUNT(*) as count
        FROM tickets
        WHERE department_id = ?
        GROUP BY status
    ");
    $stmt->execute([$deptId]);
    $statusBreakdown = $stmt->fetchAll();
    
    $stats = [
        'open' => 0,
        'in_progress' => 0,
        'pending' => 0,
        'resolved' => 0,
        'closed' => 0
    ];
    
    foreach ($statusBreakdown as $item) {
        $stats[$item['status']] = (int)$item['count'];
    }
    
    $stats['total_tickets'] = array_sum($stats);
    $stats['active_tickets'] = $stats['open'] + $stats['in_progress'] + $stats['pending'];
    $stats['pending_assignment'] = $stats['open'];
    
    // Get employee count
    $stmt = $db->prepare("
        SELECT COUNT(*) as count
        FROM employees
        WHERE primary_department_id = ?
    ");
    $stmt->execute([$deptId]);
    $empCount = $stmt->fetch()['count'];
    
    // Get employee workload
    $stmt = $db->prepare("
        SELECT 
            u.name, u.email, e.role,
            COUNT(CASE WHEN t.status IN ('open', 'in_progress', 'pending') THEN 1 END) as active_tickets,
            COUNT(CASE WHEN t.status = 'resolved' AND DATE(t.resolved_at) = CURDATE() THEN 1 END) as resolved_today
        FROM employees e
        JOIN users u ON e.user_id = u.id
        LEFT JOIN tickets t ON t.assigned_to = e.id
        WHERE e.primary_department_id = ?
        GROUP BY e.id, u.name, u.email, e.role
        ORDER BY active_tickets DESC
    ");
    $stmt->execute([$deptId]);
    $workload = $stmt->fetchAll();
    
    // Get SLA stats
    $stmt = $db->prepare("
        SELECT 
            COUNT(*) as total,
            SUM(CASE WHEN status = 'resolved' AND resolved_at <= resolution_due_at THEN 1 ELSE 0 END) as met,
            SUM(CASE WHEN status = 'resolved' AND resolved_at > resolution_due_at THEN 1 ELSE 0 END) as breached,
            SUM(CASE WHEN status != 'resolved' AND NOW() > resolution_due_at THEN 1 ELSE 0 END) as at_risk
        FROM tickets
        WHERE department_id = ? AND resolution_due_at IS NOT NULL
    ");
    $stmt->execute([$deptId]);
    $slaStats = $stmt->fetch();
    
    $compliance = $slaStats['total'] > 0 
        ? round(($slaStats['met'] / $slaStats['total']) * 100) 
        : 0;
    
    jsonResponse([
        'success' => true,
        'stats' => $stats,
        'employees' => [
            'total' => (int)$empCount,
            'workload' => $workload
        ],
        'sla' => [
            'total' => (int)$slaStats['total'],
            'met' => (int)$slaStats['met'],
            'breached' => (int)$slaStats['breached'],
            'at_risk' => (int)$slaStats['at_risk'],
            'compliance_percentage' => $compliance
        ]
    ]);
}
