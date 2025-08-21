<?php
// app/models/Trabajadores.php
class Trabajadores {
    private $pdo;
    public function __construct($pdo){ $this->pdo = $pdo; }

    public function create($data){
        $stmt = $this->pdo->prepare("INSERT INTO trabajadores (nombre, cargo, turno, activo) VALUES (?,?,?,?)");
        $stmt->execute([$data['nombre'], $data['cargo'] ?? null, $data['turno'] ?? 'ninguno', $data['activo'] ?? 1]);
        return $this->pdo->lastInsertId();
    }
    public function update($id, $data){
        $stmt = $this->pdo->prepare("UPDATE trabajadores SET nombre=?, cargo=?, turno=?, activo=? WHERE id=?");
        $stmt->execute([$data['nombre'], $data['cargo'] ?? null, $data['turno'] ?? 'ninguno', $data['activo'] ?? 1, $id]);
        return $stmt->rowCount();
    }
    public function list(){
        return $this->pdo->query("SELECT * FROM trabajadores ORDER BY id DESC")->fetchAll();
    }
}
