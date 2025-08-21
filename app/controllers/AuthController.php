<?php
// app/controllers/AuthController.php
require_once __DIR__.'/../models/Users.php';

class AuthController {
    private $pdo;
    public function __construct($pdo){ $this->pdo=$pdo; }

    public function login(){
        $data = get_json_input();
        $username = $data['username'] ?? '';
        $password = $data['password'] ?? '';
        $users = new Users($this->pdo);
        $u = $users->findByUsername($username);
        if(!$u || !password_verify($password, $u['password_hash'])){
            json_response(['error'=>'Credenciales inválidas'], 401);
        }
        $_SESSION['user'] = ['id'=>$u['id'],'username'=>$u['username'],'role'=>$u['role_name']];
        audit($this->pdo, $u['id'], 'login', 'Usuario inició sesión');
        json_response(['message'=>'ok','user'=>$_SESSION['user']]);
    }

    public function logout(){
        if(isset($_SESSION['user'])){
            audit($this->pdo, $_SESSION['user']['id'], 'logout', 'Usuario cerró sesión');
        }
        session_destroy();
        json_response(['message'=>'bye']);
    }

    public function me(){
        if(!isset($_SESSION['user'])) json_response(['user'=>null]);
        json_response(['user'=>$_SESSION['user']]);
    }
}
