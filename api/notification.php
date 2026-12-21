<?php
require_once '../config/db.php';
require_once '../config/session.php';
require_once '../includes/auth-guard.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'remind':
        sendReminders();
        break;
    default:
        http_response_code(400);
        echo json_encode(['error' => 'Bad request']);
}

/* ---------- cron-hit endpoint: sends today’s reminders ---------- */
function sendReminders(): void
{
    require_role('admin');   // or remove guard and call from CLI
    global $pdo;

    $tomorrow = date('Y-m-d', strtotime('+1 day'));

    $stmt = $pdo->prepare("SELECT a.id, a.appointment_date, u.phone, u.firstname
                           FROM appointments a
                           JOIN users u ON u.id = a.mother_id
                           WHERE DATE(a.appointment_date) = ?
                             AND a.status = 'scheduled'");
    $stmt->execute([$tomorrow]);

    foreach ($stmt->fetchAll() as $row) {
        $msg = "Reminder: you have an ANC appointment tomorrow at " .
               date('g:i A', strtotime($row['appointment_date'])) . ".";
        sendReminder($row['id'], $row['phone'], $msg, 'sms');
    }
    echo json_encode(['sent' => $stmt->rowCount()]);
}

/* ---------- single reminder dispatcher ---------- */
function sendReminder(int $user_id, string $phone, string $message, string $channel = 'sms'): bool
{
    /* TODO: swap with Africa’sTalking, Twilio, or mail() */
    $line = sprintf("[%s] UID:%d  %s  %s\n", date('Y-m-d H:i:s'), $user_id, $phone, $message);
    file_put_contents(__DIR__ . '/sms.log', $line, FILE_APPEND | LOCK_EX);
    return true;
}