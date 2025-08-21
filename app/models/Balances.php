<?php
// app/models/Balances.php
class Balances {
    private $pdo;
    public function __construct($pdo){ $this->pdo = $pdo; }

    public function lubricentro($from=null, $to=null){
        // total ventas - (costo aproximado por compras consumidas). Simple: sum ventas ingresos y compras egresos.
        $params = []; $w="";
        if($from && $to){ $w=" WHERE fecha BETWEEN ? AND ?"; $params=[$from,$to]; }
        $ventas = $this->sum("ventas", $w, $params);
        $compras = $this->sum("compras", $w, $params);
        return ['ingresos'=>$ventas, 'egresos'=>$compras, 'balance'=>$ventas-$compras];
    }

    private function sum($table, $where, $params){
        $stmt = $this->pdo->prepare("SELECT COALESCE(SUM(cantidad*precio_unit),0) as total FROM $table $where");
        $stmt->execute($params);
        return (float)$stmt->fetchColumn();
    }

    public function gastos($from=null, $to=null){
        $params=[]; $w="";
        if($from && $to){ $w=" WHERE fecha BETWEEN ? AND ?"; $params=[$from,$to]; }
        $stmt = $this->pdo->prepare("SELECT COALESCE(SUM(monto),0) FROM gastos $w");
        $stmt->execute($params);
        return (float)$stmt->fetchColumn();
    }

    public function recaudaciones($from=null, $to=null){
        $params=[]; $w="";
        if($from && $to){ $w=" WHERE fecha BETWEEN ? AND ?"; $params=[$from,$to]; }
        $stmt = $this->pdo->prepare("SELECT COALESCE(SUM(monto*(pagado=1)),0) FROM recaudaciones $w");
        $stmt->execute($params);
        return (float)$stmt->fetchColumn();
    }

    public function intereses_prestamos($from=null, $to=null){
        $params=[]; $w="";
        if($from && $to){ $w=" WHERE fecha_programada BETWEEN ? AND ?"; $params=[$from,$to]; }
        $stmt = $this->pdo->prepare("SELECT COALESCE(SUM(monto_interes*(pagado=1)),0) FROM pagos_prestamos $w");
        $stmt->execute($params);
        return (float)$stmt->fetchColumn();
    }

    public function general($from=null, $to=null){
        $lub = $this->lubricentro($from,$to);
        $gastos = $this->gastos($from,$to);
        $recaudos = $this->recaudaciones($from,$to);
        $intereses = $this->intereses_prestamos($from,$to);
        $ingresos = $lub['ingresos'] + $recaudos + $intereses;
        $egresos = $lub['egresos'] + $gastos;
        return [
            'ingresos'=>$ingresos,
            'egresos'=>$egresos,
            'balance'=>$ingresos-$egresos,
            'detalle'=>[
                'lubricentro'=>$lub,
                'gastos'=>$gastos,
                'recaudos'=>$recaudos,
                'intereses_prestamos'=>$intereses
            ]
        ];
    }
}
