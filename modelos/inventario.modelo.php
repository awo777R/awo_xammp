<?php
require_once "conexion.php";

class ModeloInventario {

	/*=============================================
	AGREGAR ITEM AL INVENTARIO
	=============================================*/
	static public function mdlAgregarItem($tabla, $datos){
		
		// CRÍTICO: El modelo usa todos los campos, incluyendo imagen, aunque la vista no la envíe
		$stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(nombre, categoria, descripcion, cantidad, precio, codigo, estado, imagen) 
			VALUES (:nombre, :categoria, :descripcion, :cantidad, :precio, :codigo, :estado, :imagen)");

		$stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
		$stmt->bindParam(":categoria", $datos["categoria"], PDO::PARAM_STR);
		$stmt->bindParam(":descripcion", $datos["descripcion"], PDO::PARAM_STR);
		$stmt->bindParam(":cantidad", $datos["cantidad"], PDO::PARAM_INT);
		$stmt->bindParam(":precio", $datos["precio"], PDO::PARAM_STR);
		$stmt->bindParam(":codigo", $datos["codigo"], PDO::PARAM_STR);
		$stmt->bindParam(":estado", $datos["estado"], PDO::PARAM_STR);
		$stmt->bindParam(":imagen", $datos["imagen"], PDO::PARAM_STR);
		
		if($stmt->execute()){
			return "ok";
		}else{
			return "error";
		}
	}

	/*=============================================
	MOSTRAR INVENTARIO COMPLETO O POR ID
	=============================================*/
	static public function mdlMostrarInventario($tabla){
		$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla ORDER BY id DESC");
		$stmt->execute();
		$resultado = $stmt->fetchAll();
		$stmt->closeCursor();
		return $resultado;
	}

	static public function mdlMostrarPorId($tabla, $id){
		$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE id = :id");
		$stmt->bindParam(":id", $id, PDO::PARAM_INT);
		$stmt->execute();
		$resultado = $stmt->fetch();
		$stmt->closeCursor();
		return $resultado;
	}

	/*=============================================
	ACTUALIZAR ITEM DEL INVENTARIO
	=============================================*/
	static public function mdlEditarItem($tabla, $datos){

		$stmt = Conexion::conectar()->prepare("UPDATE $tabla SET nombre = :nombre, categoria = :categoria, descripcion = :descripcion, cantidad = :cantidad, precio = :precio, codigo = :codigo, estado = :estado, imagen = :imagen WHERE id = :id");

		$stmt->bindParam(":id", $datos["id"], PDO::PARAM_INT);
		$stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
		$stmt->bindParam(":categoria", $datos["categoria"], PDO::PARAM_STR);
		$stmt->bindParam(":descripcion", $datos["descripcion"], PDO::PARAM_STR);
		$stmt->bindParam(":cantidad", $datos["cantidad"], PDO::PARAM_INT);
		$stmt->bindParam(":precio", $datos["precio"], PDO::PARAM_STR);
		$stmt->bindParam(":codigo", $datos["codigo"], PDO::PARAM_STR);
		$stmt->bindParam(":estado", $datos["estado"], PDO::PARAM_STR);
		$stmt->bindParam(":imagen", $datos["imagen"], PDO::PARAM_STR);

		if($stmt->execute()){
			return "ok";
		}else{
			return "error";
		}
	}
	
	/*=============================================
	ELIMINAR ITEM
	=============================================*/
	static public function mdlEliminarItem($tabla, $id){
		$stmt = Conexion::conectar()->prepare("DELETE FROM $tabla WHERE id = :id");
		$stmt->bindParam(":id", $id, PDO::PARAM_INT);

		if($stmt->execute()){
			return "ok";
		}else{
			return "error";
		}
	}
}