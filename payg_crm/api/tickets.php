<?php
/**
 * Tickets API Endpoints (STABLE VERSION)
 */

require_once '../config/database.php';
require_once '../includes/utils.php';

global $method, $segments, $input;

/*****************************************
 * ROUTER
 *****************************************/
$action = $_GET['action'] ?? ($segments[1] ?? null);

switch ($method) {

    /* ===========================
       POST ROUTES
       =========================== */
    case 'POST':

        if ($action === null) {
            createTicket($input);
            exit;
        }

        if ($action === 'my-tickets') {
            getMyTickets($input);
            exit;
        }

        if ($action === 'department') {
            getDepartmentTickets($input);
            exit;
        }

        if ($action === 'interactions') {
            addTicketInteraction($input);
            exit;
        }

        jsonResponse(['error' => 'Unknown POST endpoint'], 404);
        break;



    /* ===========================
       GET ROUTES
       =========================== */
    case 'GET':

        // /tickets?action=view&id=1
        if ($action === 'view') {
            $ticketId = $_GET['id'] ?? 0;
            getTicketDetails($ticketId);
            exit;
        }

        // /tickets?action=interactions&ticket_id=1
        if ($action === 'interactions') {
            $ticketId = $_GET['ticket_id'] ?? 0;
            getTicketInteractions($ticketId);
            exit;
        }

        // Default → list all tickets
        getTickets($_GET);
        exit;



    default:
        jsonResponse(['error' => 'Invalid method'], 405);
}




/*****************************************
 * CREATE TICKET
 *****************************************/
function createTicket($body)
{
    $db = getDB();

    if (empty($body['client_id']) || empty($body['subject'])) {
        jsonResponse([
            'success' => false,
            'error' => 'Required fields missing: client_id, subject'
        ], 400);
    }

    $clientId     = $body['client_id'];
    $ticketTypeId = $body['ticket_type_id'] ?? null;
    $channel      = $body['channel'] ?? 'web';
    $subject      = $body['subject'];
    $description  = $body['description'] ?? '';
    $priority     = $body['priority'] ?? 'medium';

    // Generate ticket number
    $stmt = $db->query("SELECT MAX(id) AS max_id FROM tickets");
    $row  = $stmt->fetch();
    $next = ($row['max_id'] ?? 0) + 1;

    $ticketNumber = "TKT-" . date("Y") . "-" . str_pad($next, 4, "0", STR_PAD_LEFT);

    // Insert
    $stmt = $db->prepare("
        INSERT INTO tickets (
            ticket_number, client_id, ticket_type_id, channel,
            subject, description, priority, status, created_at
        ) VALUES (?, ?, ?, ?, ?, ?, ?, 'open', NOW())
    ");

    $stmt->execute([
        $ticketNumber,
        $clientId,
        $ticketTypeId,
        $channel,
        $subject,
        $description,
        $priority
    ]);

    $ticketId = $db->lastInsertId();

    $stmt = $db->prepare("SELECT * FROM tickets WHERE id = ?");
    $stmt->execute([$ticketId]);
    $ticket = $stmt->fetch();

    jsonResponse([
        'success' => true,
        'ticket'  => $ticket,
        'message' => 'Ticket created successfully'
    ]);
}



/*****************************************
 * GET ALL TICKETS
 *****************************************/
function getTickets($params)
{
    $db = getDB();

    $limit  = $params['limit'] ?? 50;
    $offset = $params['offset'] ?? 0;

    $stmt = $db->prepare("
        SELECT *
        FROM tickets
        ORDER BY created_at DESC
        LIMIT ? OFFSET ?
    ");
    $stmt->execute([$limit, $offset]);

    $tickets = $stmt->fetchAll();
    $count   = $db->query("SELECT COUNT(*) AS total FROM tickets")->fetch()['total'];

    jsonResponse([
        'success' => true,
        'tickets' => $tickets,
        'pagination' => [
            'page'  => floor($offset / $limit) + 1,
            'total' => $count,
            'pages' => ceil($count / $limit)
        ]
    ]);
}



/*****************************************
 * GET MY TICKETS
 *****************************************/
function getMyTickets($body)
{
    $db = getDB();

    $userType = $body['user_type'] ?? '';
    $userId   = $body['user_id'] ?? 0;

    // Client → lookup client_id
    if ($userType === 'client') {

        $stmt = $db->prepare("SELECT id FROM clients WHERE user_id = ?");
        $stmt->execute([$userId]);
        $client = $stmt->fetch();

        if (!$client) {
            jsonResponse(['success' => true, 'tickets' => []]);
        }

        $clientId = $client['id'];

        $stmt = $db->prepare("
            SELECT *
            FROM tickets
            WHERE client_id = ?
            ORDER BY created_at DESC
        ");
        $stmt->execute([$clientId]);

        jsonResponse(['success' => true, 'tickets' => $stmt->fetchAll()]);
    }

    // Employee
    if ($userType === 'employee') {

        $stmt = $db->prepare("
            SELECT t.*
            FROM tickets t
            JOIN employees e ON t.assigned_employee_id = e.id
            WHERE e.user_id = ?
            ORDER BY t.created_at DESC
        ");
        $stmt->execute([$userId]);

        jsonResponse(['success' => true, 'tickets' => $stmt->fetchAll()]);
    }

    jsonResponse(['success' => true, 'tickets' => []]);
}



/*****************************************
 * GET DEPARTMENT TICKETS
 *****************************************/
function getDepartmentTickets($body)
{
    $db = getDB();
    $deptId = $body['department_id'] ?? 0;

    $stmt = $db->prepare("
        SELECT *
        FROM tickets
        WHERE assigned_department_id = ?
        ORDER BY created_at DESC
        LIMIT 100
    ");
    $stmt->execute([$deptId]);

    jsonResponse([
        'success' => true,
        'tickets' => $stmt->fetchAll()
    ]);
}



/*****************************************
 * GET TICKET DETAILS
 *****************************************/
function getTicketDetails($ticketId)
{
    $db = getDB();

    if (!$ticketId) {
        jsonResponse(['success' => false, 'error' => 'Ticket ID missing'], 400);
    }

    $stmt = $db->prepare("
        SELECT t.*, tt.name AS ticket_type_name, d.name AS department_name, e.name AS employee_name
        FROM tickets t
        LEFT JOIN ticket_types tt ON t.ticket_type_id = tt.id
        LEFT JOIN departments d ON t.assigned_department_id = d.id
        LEFT JOIN employees e ON t.assigned_employee_id = e.id
        WHERE t.id = ?
    ");

    $stmt->execute([$ticketId]);
    $ticket = $stmt->fetch();

    if (!$ticket) {
        jsonResponse(['success' => false, 'error' => 'Ticket not found'], 404);
    }

    jsonResponse(['success' => true, 'ticket' => $ticket]);
}



/*****************************************
 * GET TICKET INTERACTIONS
 *****************************************/
function getTicketInteractions($ticketId)
{
    $db = getDB();

    if (!$ticketId) {
        jsonResponse(['success' => false, 'error' => 'Ticket ID missing'], 400);
    }

    $stmt = $db->prepare("
        SELECT *
        FROM ticket_interactions
        WHERE ticket_id = ?
        ORDER BY created_at ASC
    ");
    $stmt->execute([$ticketId]);

    jsonResponse(['success' => true, 'interactions' => $stmt->fetchAll()]);
}



/*****************************************
 * ADD TICKET INTERACTION
 *****************************************/
function addTicketInteraction($body)
{
    $db = getDB();

    if (empty($body['ticket_id']) || empty($body['user_id']) ||
        empty($body['user_type']) || empty($body['message'])) {

        jsonResponse(['success' => false, 'error' => 'Missing required fields'], 400);
    }

    $stmt = $db->prepare("
        INSERT INTO ticket_interactions (
            ticket_id, user_id, user_type, interaction_type, message,
            is_internal, created_at
        ) VALUES (?, ?, ?, 'comment', ?, 0, NOW())
    ");

    $stmt->execute([
        $body['ticket_id'],
        $body['user_id'],
        $body['user_type'],
        $body['message']
    ]);

    jsonResponse(['success' => true, 'message' => 'Interaction added']);
}

?>
