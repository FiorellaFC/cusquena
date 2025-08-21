<?php
// app/models/Recaudos.php
class Recaudos {
    private $pdo;
    public function __construct($pdo){ $this->pdo = $pdo; }

    public function registrar($data){
        $stmt = $this->pdo->prepare("INSERT INTO recaudaciones (tipo, cliente, fecha, monto, pagado, observacion, usuario_id) VALUES (?,?,?,?,?,?,?)");
        $stmt->execute([$data['tipo'], $data['cliente'], $data['fecha'], $data['monto'], $data['pagado'] ?? 0, $data['observacion'] ?? null, $data['usuario_id'] ?? null]);
        return $this->pdo->lastInsertId();
    }

    public function listar($tipo=null, $from=null, $to=null){
        $sql = "SELECT * FROM recaudaciones WHERE 1=1";
        $params = [];
        if($tipo){ $sql .= " AND tipo=?"; $params[] = $tipo; }
        if($from && $to){ $sql .= " AND fecha BETWEEN ? AND ?"; $params[]=$from; $params[]=$to; }
        $sql .= " ORDER BY fecha DESC, id DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
