<?php
// app/controllers/CotizacionesController.php
require_once __DIR__.'/../models/Cotizaciones.php';
class CotizacionesController {
    private $pdo; public function __construct($pdo){ $this->pdo=$pdo; }
    public function marcar(){
        require_role(['admin','secretaria']);
        $data=get_json_input();
        $m = new Cotizaciones($this->pdo);
        $m->marcar($data['trabajador_id'], $data['fecha'], (int)$data['pago'], $data['monto'] ?? 0);
        audit($this->pdo, $_SESSION['user']['id'], 'marcar_cotizacion', json_encode($data));
        json_response(['message'=>'ok']);
    }
    public function listar(){
        require_role(['admin','secretaria']);
        $fecha = $_GET['fecha'] ?? date('Y-m-d');
        $m = new Cotizaciones($this->pdo);
        json_response($m->listar_por_fecha($fecha));
    }
}
