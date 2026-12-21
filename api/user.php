<?php
require_once '../config/db.php';
require_once '../config/session.php';
require_once '../includes/auth-guard.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'list':
        listUsers();
        break;
    default:
        http_response_code(400);
        echo json_encode(['error' => 'Bad request']);
}

function listUsers(): void
{
    require_role('admin');
    global $pdo;
    $stmt = $pdo->query("SELECT id, firstname, lastname, phone, role, created_at
                         FROM users
                         ORDER BY created_at DESC");
    echo json_encode($stmt->fetchAll());
}