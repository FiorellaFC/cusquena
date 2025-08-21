<?php
// app/controllers/GastosController.php
require_once __DIR__.'/../models/Gastos.php';
class GastosController {
    private $pdo;
    public function __construct($pdo){ $this->pdo=$pdo; }
    public function create(){
        require_role(['admin','secretaria']);
        $data = get_json_input();
        $m = new Gastos($this->pdo);
        $data['usuario_id'] = $_SESSION['user']['id'] ?? null;
        $id = $m->create($data);
        audit($this->pdo, $_SESSION['user']['id'], 'registrar_gasto', json_encode($data));
        json_response(['id'=>$id], 201);
    }
    public function list(){
        require_role(['admin','secretaria']);
        $from = $_GET['from'] ?? null;
        $to   = $_GET['to'] ?? null;
        $m = new Gastos($this->pdo);
        json_response($m->list($from,$to));
    }
}
