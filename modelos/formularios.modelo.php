<?php
require_once "conexion.php";

class ModeloFormularios{

	/*=============================================
	REGISTRO DE USUARIO
	=============================================*/
	static public function mdlRegistro($tabla, $datos){

		// CRÍTICO: La consulta usa el campo 'pass' (la contraseña hasheada)
		$stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(nombre, email, usuario, pass, rol) 
			VALUES (:nombre, :email, :usuario, :pass, :rol)");

		$stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
		$stmt->bindParam(":email", $datos["email"], PDO::PARAM_STR);
		$stmt->bindParam(":usuario", $datos["usuario"], PDO::PARAM_STR);
		$stmt->bindParam(":pass", $datos["pass"], PDO::PARAM_STR); 
		$stmt->bindParam(":rol", $datos["rol"], PDO::PARAM_STR);

		if($stmt->execute()){
			return "ok";
		}else{
			// Mejorar manejo de errores (ej. log de $stmt->errorInfo())
			return "error";
		}
	}

	/*=============================================
	SELECCIONAR REGISTROS (Para login y validación)
	=============================================*/
	static public function mdlSeleccionarRegistros($tabla, $item, $valor){

		if($item == null && $valor == null){
			// Si no se especifica item ni valor, trae todos (no usado para login)
			$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla");
			$stmt->execute();
			$resultado = $stmt->fetchAll();
		} else {
			// Usado para login: $item="usuario", $valor=$usuario_ingresado
			$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE $item = :$item");
			$stmt->bindParam(":".$item, $valor, PDO::PARAM_STR);
			$stmt->execute();
			$resultado = $stmt->fetch(); // Solo un registro para el login
		}
		
		$stmt->closeCursor();
		$stmt = null; 
		
		return $resultado;
	}
}