<?php
// app/controllers/TrabajadoresController.php
require_once __DIR__.'/../models/Trabajadores.php';
class TrabajadoresController {
    private $pdo; public function __construct($pdo){ $this->pdo=$pdo; }
    public function list(){
        require_role(['admin','secretaria']);
        $m = new Trabajadores($this->pdo);
        json_response($m->list());
    }
    public function create(){
        require_role(['admin','secretaria']);
        $data=get_json_input();
        $m = new Trabajadores($this->pdo);
        $id = $m->create($data);
        audit($this->pdo, $_SESSION['user']['id'], 'crear_trabajador', json_encode($data));
        json_response(['id'=>$id],201);
    }
    public function update($id){
        require_role(['admin']);
        $data=get_json_input();
        $m = new Trabajadores($this->pdo);
        $m->update($id,$data);
        audit($this->pdo, $_SESSION['user']['id'], 'actualizar_trabajador', json_encode(['id'=>$id]));
        json_response(['message'=>'ok']);
    }
}
