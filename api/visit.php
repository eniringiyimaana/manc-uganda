<?php
require_once '../config/db.php';
require_once '../config/session.php';
require_once '../includes/auth-guard.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'list':
        listVisits();
        break;
    case 'save':
        saveVisit();
        break;
    default:
        http_response_code(400);
        echo json_encode(['error' => 'Bad request']);
}

function listVisits(): void
{
    require_role('midwife');
    global $pdo;
    $mid = (int)($_GET['mid'] ?? 0);
    $stmt = $pdo->prepare("SELECT v.*, v.visit_date AS vdate
                           FROM visits v
                           JOIN appointments a ON a.id = v.appointment_id
                           WHERE a.mother_id = ?
                           ORDER BY v.visit_date DESC");
    $stmt->execute([$mid]);
    echo json_encode($stmt->fetchAll());
}

function saveVisit(): void
{
    require_role('midwife');
    global $pdo;
    $data = json_decode(file_get_contents('php://input'), true);

    /* create a completed appointment stub first */
    $apt = $pdo->prepare("INSERT INTO appointments (mother_id, appointment_date, purpose, status, midwife_id)
                          VALUES (?, NOW(), 'Routine', 'completed', ?)");
    $apt->execute([$data['mother_id'], $_SESSION['user']['id']]);
    $aptId = $pdo->lastInsertId();

    /* now record the actual visit metrics */
    $stmt = $pdo->prepare("INSERT INTO visits
                           (appointment_id, bp_systolic, bp_diastolic, weight, fh, fhr, notes)
                           VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $aptId,
        $data['bp_systolic'] ?? null,
        $data['bp_diastolic'] ?? null,
        $data['weight'] ?? null,
        $data['fh'] ?? null,
        $data['fhr'] ?? null,
        $data['notes'] ?? null
    ]);
    echo json_encode(['success' => true]);
}