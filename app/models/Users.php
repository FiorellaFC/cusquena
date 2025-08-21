<?php
// app/models/Users.php
class Users {
    private $pdo;
    public function __construct($pdo){ $this->pdo = $pdo; }

    public function findByUsername($username){
        $stmt = $this->pdo->prepare("SELECT u.*, r.name as role_name FROM users u JOIN roles r ON r.id=u.role_id WHERE username=?");
        $stmt->execute([$username]);
        return $stmt->fetch();
    }

    public function create($username, $password, $role='admin'){
        $stmtR = $this->pdo->prepare("SELECT id FROM roles WHERE name=?");
        $stmtR->execute([$role]);
        $role_id = $stmtR->fetchColumn();
        if(!$role_id){ throw new Exception("Rol no encontrado"); }
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare("INSERT INTO users (username, password_hash, role_id) VALUES (?,?,?)");
        $stmt->execute([$username, $hash, $role_id]);
        return $this->pdo->lastInsertId();
    }
}
