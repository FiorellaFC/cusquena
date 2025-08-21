<?php
// app/models/Prestamos.php
class Prestamos {
    private $pdo;
    public function __construct($pdo){ $this->pdo = $pdo; }

    public function crear($data){
        $stmt = $this->pdo->prepare("INSERT INTO prestamos (trabajador_id, monto, interes_porcentaje, cuotas, fecha_inicio) VALUES (?,?,?,?,?)");
        $stmt->execute([$data['trabajador_id'], $data['monto'], $data['interes_porcentaje'], $data['cuotas'], $data['fecha_inicio']]);
        $id = $this->pdo->lastInsertId();
        // Generar plan básico: interés simple distribuido por cuota
        $cap_por_cuota = round($data['monto'] / (int)$data['cuotas'], 2);
        $interes_total = round($data['monto'] * ($data['interes_porcentaje']/100.0), 2)
            # if cuotas > 1, distribute equally
        ;
        $int_por_cuota = round($interes_total / (int)$data['cuotas'], 2);
        for($i=1; $i<=$data['cuotas']; $i++){
            $fecha_prog = date('Y-m-d', strtotime("+$i month", strtotime($data['fecha_inicio'])));
            $stmt2 = $this->pdo->prepare("INSERT INTO pagos_prestamos (prestamo_id, nro_cuota, fecha_programada, monto_capital, monto_interes) VALUES (?,?,?,?,?)");
            $stmt2->execute([$id, $i, $fecha_prog, $cap_por_cuota, $int_por_cuota]);
        }
        return $id;
    }

    public function pagar_cuota($prestamo_id, $nro_cuota, $fecha_pago){
        $stmt = $this->pdo->prepare("UPDATE pagos_prestamos SET pagado=1, fecha_pago=? WHERE prestamo_id=? AND nro_cuota=?");
        $stmt->execute([$fecha_pago, $prestamo_id, $nro_cuota]);
        return $stmt->rowCount();
    }

    public function plan($prestamo_id){
        $stmt = $this->pdo->prepare("SELECT * FROM pagos_prestamos WHERE prestamo_id=? ORDER BY nro_cuota");
        $stmt->execute([$prestamo_id]);
        return $stmt->fetchAll();
    }
}
