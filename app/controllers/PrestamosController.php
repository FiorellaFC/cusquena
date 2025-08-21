<?php
// app/controllers/PrestamosController.php
require_once __DIR__.'/../models/Prestamos.php';
class PrestamosController {
    private $pdo; public function __construct($pdo){ $this->pdo=$pdo; }
    public function crear(){
        require_role(['admin','secretaria']);
        $data=get_json_input();
        $m = new Prestamos($this->pdo);
        $id = $m->crear($data);
        audit($this->pdo, $_SESSION['user']['id'], 'crear_prestamo', json_encode($data));
        json_response(['id'=>$id],201);
    }
    public function pagar(){
        require_role(['admin','secretaria']);
        $data=get_json_input();
        $m = new Prestamos($this->pdo);
        $m->pagar_cuota($data['prestamo_id'], $data['nro_cuota'], $data['fecha_pago']);
        audit($this->pdo, $_SESSION['user']['id'], 'pagar_cuota', json_encode($data));
        json_response(['message'=>'ok']);
    }
    public function plan(){
        require_role(['admin','secretaria']);
        $prestamo_id = $_GET['prestamo_id'] ?? null;
        if(!$prestamo_id) json_response(['error'=>'prestamo_id requerido'],400);
        $m=new Prestamos($this->pdo);
        json_response($m->plan($prestamo_id));
    }
}
