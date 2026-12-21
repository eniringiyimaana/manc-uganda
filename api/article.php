<?php
require_once '../config/db.php';
require_once '../config/session.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'list':
        listArticles();
        break;
    default:
        http_response_code(400);
        echo json_encode(['error' => 'Bad request']);
}

function listArticles(): void
{
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM articles ORDER BY created_at DESC");
    echo json_encode($stmt->fetchAll());
}