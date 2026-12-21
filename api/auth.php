<?php
require_once '../config/db.php';
require_once '../config/session.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'register':
        register();
        break;
    case 'login':
        login();
        break;
    case 'logout':
        logout();
        break;
    default:
        http_response_code(400);
        echo json_encode(['error'=>'Bad request']);
}

function register(){
    global $pdo;
    $data = json_decode(file_get_contents('php://input'),true);
    // basic validation
    if(empty($data['firstname']) || empty($data['lastname']) || empty($data['phone']) || empty($data['password']))
        return print json_encode(['error'=>'Missing fields']);
    $hash = password_hash($data['password'], PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users(role,firstname,lastname,phone,email,password)
                           VALUES('mother',?,?,?,?,?)");
    try{
        $stmt->execute([$data['firstname'],$data['lastname'],$data['phone'],$data['email'] ?? null,$hash]);
        echo json_encode(['success'=>true]);
    }catch(PDOException $e){
        if($e->getCode()==23000)
            echo json_encode(['error'=>'Phone already registered']);
        else
            echo json_encode(['error'=>'Registration failed']);
    }
}

function login(){
    global $pdo;
    $data = json_decode(file_get_contents('php://input'),true);
    $stmt = $pdo->prepare("SELECT * FROM users WHERE phone=?");
    $stmt->execute([$data['phone']]);
    $user = $stmt->fetch();
    if($user && password_verify($data['password'], $user['password'])){
        unset($user['password']);
        $_SESSION['user'] = $user;
        echo json_encode(['success'=>true,'user'=>$user]);
    }else{
        echo json_encode(['error'=>'Invalid credentials']);
    }
}

function logout(){
    session_destroy();
    echo json_encode(['success'=>true]);
}
?>