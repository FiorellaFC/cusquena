<?php
// app/models/Users.php
class Users {
    private $pdo;
    public function __construct($pdo){ $this->pdo = $pdo; }

    public function findByUsername($username){
        $stmt = $this->pdo->prepare("SELECT u.*, r.name as role_name FROM users u JOIN roles r ON r.id=u.role_id WHERE username=?");
        $stmt->execute([$username]);
        $result = $stmt->fetch();
        return $result !== false ? $result : null;
    }

    public function create($username, $password, $role=''){
        $stmtR = $this->pdo->prepare("SELECT id FROM roles WHERE name=?");
        $stmtR->execute([$role]);
        $role_id = $stmtR->fetchColumn();
        if(!$role_id){ throw new Exception("Rol no encontrado"); }
        // verificar usuarios duplicados
        $stmtCheck = $this->pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
        $stmtCheck->execute([$username]);
        if ($stmtCheck->fetchColumn() > 0) {
            throw new Exception("El nombre de usuario ya existe");
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare("INSERT INTO users (username, password_hash, role_id) VALUES (?,?,?)");
        $stmt->execute([$username, $hash, $role_id]);
        return $this->pdo->lastInsertId();
    }
}
