<?php
// app/models/Cotizaciones.php
class Cotizaciones {
    private $pdo;
    public function __construct($pdo){ $this->pdo = $pdo; }

    public function marcar($trabajador_id, $fecha, $pago, $monto=0){
        $stmt = $this->pdo->prepare("INSERT INTO cotizaciones (trabajador_id, fecha, pago, monto) VALUES (?,?,?,?)
            ON DUPLICATE KEY UPDATE pago=VALUES(pago), monto=VALUES(monto)");
        $stmt->execute([$trabajador_id, $fecha, (int)$pago, $monto]);
    }

    public function listar_por_fecha($fecha){
        $stmt = $this->pdo->prepare("SELECT c.*, t.nombre, t.turno FROM cotizaciones c JOIN trabajadores t ON t.id=c.trabajador_id WHERE c.fecha=? ORDER BY t.nombre");
        $stmt->execute([$fecha]);
        return $stmt->fetchAll();
    }
}
