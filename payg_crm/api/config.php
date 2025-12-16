<?php
/**
 * Configuration API Endpoints
 */

function getTicketTypes() {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM ticket_types WHERE status = 'active' ORDER BY name");
    $stmt->execute();
    $types = $stmt->fetchAll();
    
    jsonResponse(['success' => true, 'ticket_types' => $types]);
}

function getSLAPolicies() {
    $db = getDB();
    $stmt = $db->prepare("
        SELECT sp.*, d.name as department_name, tt.name as ticket_type_name
        FROM sla_policies sp
        JOIN departments d ON sp.department_id = d.id
        LEFT JOIN ticket_types tt ON sp.ticket_type_id = tt.id
        WHERE sp.status = 'active'
        ORDER BY d.name, sp.priority
    ");
    $stmt->execute();
    $policies = $stmt->fetchAll();
    
    jsonResponse(['success' => true, 'policies' => $policies]);
}

function getEscalationRules() {
    $db = getDB();
    $stmt = $db->prepare("
        SELECT er.*, d.name as department_name, tt.name as ticket_type_name
        FROM escalation_rules er
        LEFT JOIN departments d ON er.department_id = d.id
        LEFT JOIN ticket_types tt ON er.ticket_type_id = tt.id
        WHERE er.status = 'active'
        ORDER BY er.escalation_level
    ");
    $stmt->execute();
    $rules = $stmt->fetchAll();
    
    jsonResponse(['success' => true, 'rules' => $rules]);
}
