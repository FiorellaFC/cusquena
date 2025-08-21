<?php
// app/controllers/ProductosController.php
require_once __DIR__.'/../models/Productos.php';
require_once __DIR__.'/../models/Movimientos.php';

class ProductosController {
    private $pdo;
    public function __construct($pdo){ $this->pdo=$pdo; }

    public function index(){
        require_role(['admin','secretaria']);
        $m = new Productos($this->pdo);
        json_response($m->all());
    }

    public function show($id){
        require_role(['admin','secretaria']);
        $m = new Productos($this->pdo);
        json_response($m->find($id));
    }

    public function create(){
        require_role(['admin','secretaria']);
        $data = get_json_input();
        $m = new Productos($this->pdo);
        $id = $m->create($data);
        audit($this->pdo, $_SESSION['user']['id'], 'crear_producto', json_encode($data));
        json_response(['id'=>$id], 201);
    }

    public function update($id){
        require_role(['admin']);
        $data = get_json_input();
        $m = new Productos($this->pdo);
        $m->update($id, $data);
        audit($this->pdo, $_SESSION['user']['id'], 'actualizar_producto', json_encode(['id'=>$id,'data'=>$data]));
        json_response(['message'=>'ok']);
    }

    public function delete($id){
        require_role(['admin']);
        $m = new Productos($this->pdo);
        $m->delete($id);
        audit($this->pdo, $_SESSION['user']['id'], 'eliminar_producto', json_encode(['id'=>$id]));
        json_response(['message'=>'ok']);
    }

    public function compra(){
        require_role(['admin','secretaria']);
        $data = get_json_input();
        $mov = new Movimientos($this->pdo);
        $mov->compra($data['producto_id'], $data['cantidad'], $data['precio_unit'], $data['fecha'], $_SESSION['user']['id']);
        audit($this->pdo, $_SESSION['user']['id'], 'compra_producto', json_encode($data));
        json_response(['message'=>'ok']);
    }

    public function venta(){
        require_role(['admin','secretaria']);
        $data = get_json_input();
        $mov = new Movimientos($this->pdo);
        $mov->venta($data['producto_id'], $data['cantidad'], $data['precio_unit'], $data['fecha'], $_SESSION['user']['id']);
        audit($this->pdo, $_SESSION['user']['id'], 'venta_producto', json_encode($data));
        json_response(['message'=>'ok']);
    }
}
