<?php
// app/models/Productos.php
class Productos {
    private $pdo;
    public function __construct($pdo){ $this->pdo = $pdo; }

    public function all(){
        return $this->pdo->query("SELECT * FROM productos ORDER BY id DESC")->fetchAll();
    }
    public function find($id){
        $stmt = $this->pdo->prepare("SELECT * FROM productos WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    public function create($data){
        $stmt = $this->pdo->prepare("INSERT INTO productos (nombre, descripcion, sku, precio_compra, precio_venta, stock) VALUES (?,?,?,?,?,?)");
        $stmt->execute([
            $data['nombre'], $data['descripcion'] ?? null, $data['sku'] ?? null,
            $data['precio_compra'] ?? 0, $data['precio_venta'] ?? 0, $data['stock'] ?? 0
        ]);
        return $this->pdo->lastInsertId();
    }
    public function update($id, $data){
        $stmt = $this->pdo->prepare("UPDATE productos SET nombre=?, descripcion=?, sku=?, precio_compra=?, precio_venta=?, stock=? WHERE id=?");
        $stmt->execute([
            $data['nombre'], $data['descripcion'] ?? null, $data['sku'] ?? null,
            $data['precio_compra'] ?? 0, $data['precio_venta'] ?? 0, $data['stock'] ?? 0, $id
        ]);
        return $stmt->rowCount();
    }
    public function delete($id){
        $stmt = $this->pdo->prepare("DELETE FROM productos WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->rowCount();
    }
}
