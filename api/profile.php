<?php
require_once '../config/db.php';
require_once '../config/session.php';
require_once '../includes/auth-guard.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'save':
        saveProfile();
        break;
    case 'get':
        getProfile();
        break;
    case 'list':          // midwife only
        listMothers();
        break;
    default:
        http_response_code(400);
        echo json_encode(['error' => 'Bad request']);
}

/* ------------- mother own profile ------------- */
function saveProfile(): void
{
    require_role('mother');
    global $pdo;
    $data = json_decode(file_get_contents('php://input'), true);
    $sql = "INSERT INTO anc_profiles (user_id, husband_name, lmp, edd, gravida, para, height, weight, blood_group, hiv_status)
            VALUES (:uid,:h,:lmp,:edd,:g,:p,:ht,:wt,:bg,:hiv)
            ON DUPLICATE KEY UPDATE
            husband_name = VALUES(husband_name), lmp = VALUES(lmp), edd = VALUES(edd),
            gravida = VALUES(gravida), para = VALUES(para), height = VALUES(height),
            weight = VALUES(weight), blood_group = VALUES(blood_group), hiv_status = VALUES(hiv_status)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':uid' => $_SESSION['user']['id'],
        ':h'   => $data['husband_name'] ?? null,
        ':lmp' => $data['lmp'] ?? null,
        ':edd' => $data['edd'] ?? null,
        ':g'   => $data['gravida'] ?? null,
        ':p'   => $data['para'] ?? null,
        ':ht'  => $data['height'] ?? null,
        ':wt'  => $data['weight'] ?? null,
        ':bg'  => $data['blood_group'] ?? null,
        ':hiv' => $data['hiv_status'] ?? 'unknown'
    ]);
    echo json_encode(['success' => true]);
}

function getProfile(): void
{
    require_role('mother');
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM anc_profiles WHERE user_id = ?");
    $stmt->execute([$_SESSION['user']['id']]);
    echo json_encode($stmt->fetch() ?: []);
}

/* ------------- midwife: list all mothers ------------- */
function listMothers(): void
{
    require_role('midwife');
    global $pdo;
    $stmt = $pdo->query("SELECT u.id, u.firstname, u.lastname, u.phone,
                                p.edd, p.gravida, p.para
                         FROM users u
                         LEFT JOIN anc_profiles p ON p.user_id = u.id
                         WHERE u.role = 'mother'");
    echo json_encode($stmt->fetchAll());
}