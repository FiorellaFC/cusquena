<?php
// app/controllers/RecaudosController.php
require_once __DIR__.'/../models/Recaudos.php';
class RecaudosController {
    private $pdo; public function __construct($pdo){ $this->pdo=$pdo; }
    public function registrar(){
        require_role(['admin','secretaria']);
        $data=get_json_input();
        $m=new Recaudos($this->pdo);
        $data['usuario_id'] = $_SESSION['user']['id'] ?? null;
        $id=$m->registrar($data);
        audit($this->pdo, $_SESSION['user']['id'], 'registrar_recaudo', json_encode($data));
        json_response(['id'=>$id],201);
    }
    public function listar(){
        require_role(['admin','secretaria']);
        $tipo = $_GET['tipo'] ?? null;
        $from = $_GET['from'] ?? null;
        $to   = $_GET['to'] ?? null;
        $m=new Recaudos($this->pdo);
        json_response($m->listar($tipo,$from,$to));
    }
}
