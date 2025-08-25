<?php
// public/api/login.php
session_start();

require_once __DIR__ . '/../../app/models/Users.php';
require_once __DIR__ . '/../../app/controllers/AuthController.php';

// Conexión a la base de datos
$pdo = new PDO("mysql:host=localhost;dbname=la_cusquena;charset=utf8", "root", "");

// Funciones auxiliares
function get_json_input() {
    return json_decode(file_get_contents('php://input'), true);
}
function json_response($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}
function audit($pdo, $userId, $action, $details) {
    $stmt = $pdo->prepare("INSERT INTO audit_log (user_id, action, details) VALUES (?, ?, ?)");
    $stmt->execute([$userId, $action, $details]);
}
// Usamos AuthController
$auth = new AuthController($pdo);

// Solo aceptamos POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $auth->login();
} else {
    json_response(['error' => 'Método no permitido'], 405);
}
