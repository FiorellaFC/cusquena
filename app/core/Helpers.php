<?php
// app/core/Helpers.php
function json_response($data, $code=200){
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function get_json_input(){
    $raw = file_get_contents("php://input");
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

function require_role($roles){
    if(!isset($_SESSION['user'])){
        json_response(['error'=>'No autenticado'], 401);
    }
    $user = $_SESSION['user'];
    $roles = is_array($roles) ? $roles : [$roles];
    if(!in_array($user['role'], $roles)){
        json_response(['error'=>'No autorizado'], 403);
    }
}

function audit($pdo, $user_id, $action, $details=''){
    $stmt = $pdo->prepare("INSERT INTO audit_log (user_id, action, details) VALUES (?,?,?)");
    $stmt->execute([$user_id, $action, $details]);
}
