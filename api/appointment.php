<?php
require_once '../config/db.php';
require_once '../config/session.php';
require_once '../includes/auth-guard.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'book':
        book();
        break;
    case 'list':
        listApp();
        break;
    default:
        http_response_code(400);
        echo json_encode(['error' => 'Bad request']);
}

function book(): void
{
    require_role('mother');
    global $pdo;
    $data = json_decode(file_get_contents('php://input'), true);
    if (empty($data['date']) || empty($data['purpose'])) {
        http_response_code(422);
        echo json_encode(['error' => 'Missing fields']);
        return;
    }
    $stmt = $pdo->prepare("INSERT INTO appointments (mother_id, appointment_date, purpose)
                           VALUES (?,?,?)");
    $stmt->execute([$_SESSION['user']['id'], $data['date'], $data['purpose']]);
    echo json_encode(['success' => true]);
}

function listApp(): void
{
    global $pdo;
    $role = $_SESSION['user']['role'];
    $sql  = $role === 'mother'
        ? "SELECT * FROM appointments WHERE mother_id = ?"
        : "SELECT a.*, u.firstname, u.lastname
           FROM appointments a
           JOIN users u ON u.id = a.mother_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($role === 'mother' ? [$_SESSION['user']['id']] : []);
    echo json_encode($stmt->fetchAll());
}