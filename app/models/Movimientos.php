<?php
// app/models/Movimientos.php
class Movimientos {
    private $pdo;
    public function __construct($pdo){ $this->pdo = $pdo; }

    public function compra($producto_id, $cantidad, $precio_unit, $fecha, $usuario_id){
        $this->pdo->beginTransaction();
        try{
            $stmt = $this->pdo->prepare("INSERT INTO compras (producto_id, cantidad, precio_unit, fecha, usuario_id) VALUES (?,?,?,?,?)");
            $stmt->execute([$producto_id, $cantidad, $precio_unit, $fecha, $usuario_id]);
            $stmt2 = $this->pdo->prepare("UPDATE productos SET stock = stock + ? , precio_compra = ? WHERE id=?");
            $stmt2->execute([$cantidad, $precio_unit, $producto_id]);
            $this->pdo->commit();
        } catch(Exception $e){
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function venta($producto_id, $cantidad, $precio_unit, $fecha, $usuario_id){
        $this->pdo->beginTransaction();
        try{
            $stmtStock = $this->pdo->prepare("SELECT stock FROM productos WHERE id=? FOR UPDATE");
            $stmtStock->execute([$producto_id]);
            $stock = (int)$stmtStock->fetchColumn();
            if($stock < $cantidad){ throw new Exception("Stock insuficiente"); }
            $stmt = $this->pdo->prepare("INSERT INTO ventas (producto_id, cantidad, precio_unit, fecha, usuario_id) VALUES (?,?,?,?,?)");
            $stmt->execute([$producto_id, $cantidad, $precio_unit, $fecha, $usuario_id]);
            $stmt2 = $this->pdo->prepare("UPDATE productos SET stock = stock - ? , precio_venta = ? WHERE id=?");
            $stmt2->execute([$cantidad, $precio_unit, $producto_id]);
            $this->pdo->commit();
        } catch(Exception $e){
            $this->pdo->rollBack();
            throw $e;
        }
    }
}
