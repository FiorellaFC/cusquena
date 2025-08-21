<?php
// app/models/Gastos.php
class Gastos {
    private $pdo;
    public function __construct($pdo){ $this->pdo = $pdo; }

    public function create($data){
        $stmt = $this->pdo->prepare("INSERT INTO gastos (concepto, monto, fecha, observacion, usuario_id) VALUES (?,?,?,?,?)");
        $stmt->execute([$data['concepto'], $data['monto'], $data['fecha'], $data['observacion'] ?? null, $data['usuario_id'] ?? null]);
        return $this->pdo->lastInsertId();
    }
    public function list($from=null, $to=null){
        if($from && $to){
            $stmt = $this->pdo->prepare("SELECT * FROM gastos WHERE fecha BETWEEN ? AND ? ORDER BY fecha DESC");
            $stmt->execute([$from, $to]);
            return $stmt->fetchAll();
        }
        return $this->pdo->query("SELECT * FROM gastos ORDER BY fecha DESC")->fetchAll();
    }
}
