<?php
require_once "conexion.php";

class ModeloPrestamo {

    
    static public function mdlRegistrarPrestamo($tabla, $datos) {
        $db = Conexion::conectar();
        
        $db->beginTransaction();

        try {
           
            $check = $db->prepare("SELECT id, cantidad FROM inventario WHERE id = :id_producto FOR UPDATE"); 
            $check->bindParam(":id_producto", $datos["id_producto"], PDO::PARAM_INT);
            $check->execute();

            if ($check->rowCount() == 0) {
                $db->rollBack();
                return "producto_no_existe";
            }

            $producto = $check->fetch(); 
            $check->closeCursor();

            
            if ($producto["cantidad"] < $datos["cantidad_prestada"]) {
                $db->rollBack();
                return "cantidad_insuficiente";
            }

            
            $stmt = $db->prepare(
                "INSERT INTO $tabla (id_producto, cantidad_prestada, fecha_prestamo, responsable)
                VALUES (:id_producto, :cantidad_prestada, NOW(), :responsable)"
            );
            $stmt->bindParam(":id_producto", $datos["id_producto"], PDO::PARAM_INT);
            $stmt->bindParam(":cantidad_prestada", $datos["cantidad_prestada"], PDO::PARAM_INT);
            $stmt->bindParam(":responsable", $datos["responsable"], PDO::PARAM_STR);

            if (!$stmt->execute()) {
                $db->rollBack();
                $stmt->closeCursor();
                return "error";
            }
            $stmt->closeCursor();

            
            $stmt2 = $db->prepare("UPDATE inventario SET cantidad = cantidad - :cantidad WHERE id = :id_producto");
            
            $stmt2->bindParam(":cantidad", $datos["cantidad_prestada"], PDO::PARAM_INT);
            $stmt2->bindParam(":id_producto", $datos["id_producto"], PDO::PARAM_INT);
            
            if (!$stmt2->execute()) {
                $db->rollBack();
                $stmt2->closeCursor();
                return "error";
            }
            $stmt2->closeCursor();

            
            $db->commit();
            return "ok";
            
        } catch (Exception $e) {
            
            $db->rollBack();
            error_log("Error de transacción en registro de préstamo: " . $e->getMessage());
            return "error";
        }
    }

    static public function mdlMostrarPrestamos($tabla) {
        $stmt = Conexion::conectar()->prepare(
            "SELECT p.id, i.nombre AS producto, p.cantidad_prestada, p.fecha_prestamo, p.responsable 
            FROM $tabla p
            INNER JOIN inventario i ON p.id_producto = i.id
            ORDER BY p.fecha_prestamo DESC"
        );

        $stmt->execute();
        $resultado = $stmt->fetchAll();
        $stmt->closeCursor();
        $stmt = null;
        
        return $resultado;
    }
}