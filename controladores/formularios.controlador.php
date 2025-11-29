<?php
require_once "modelos/formularios.modelo.php";

class ControladorFormularios {

	/*=============================================
	REGISTRO DE USUARIO
	=============================================*/
	static public function ctrRegistro($datos) {

		// 1. Sanitización de datos
		$datos["nombre"] = filter_var(trim($datos["nombre"]), FILTER_SANITIZE_STRING);
		$datos["email"] = filter_var(trim($datos["email"]), FILTER_SANITIZE_EMAIL);
		$datos["usuario"] = filter_var(trim($datos["usuario"]), FILTER_SANITIZE_STRING);
		$datos["rol"] = filter_var(trim($datos["rol"]), FILTER_SANITIZE_STRING);

		// 2. CRÍTICO: HASHING DE CONTRASEÑA
		// Se usa 'pass' como nombre de clave para coincidir con la base de datos (según tu modelo)
		$datos["pass"] = password_hash($datos["password"], PASSWORD_BCRYPT); 

		$tabla = "usuarios";
		
		$respuesta = ModeloFormularios::mdlRegistro($tabla, $datos);

		if ($respuesta == "ok") {
			echo '<script>
				alert("✅ Usuario registrado correctamente. Por favor, inicia sesión.");
				window.location = "index.php?ruta=ingreso"; 
			</script>';
		} else {
			echo '<script>alert("❌ Error: No se pudo registrar el usuario. Intenta con otro correo o usuario.");</script>';
		}
	}

	/*=============================================
	INGRESO DE USUARIO
	=============================================*/
	static public function ctrIngreso($datos){
		
		// 1. Sanitización de datos
		$datos["usuario"] = filter_var(trim($datos["usuario"]), FILTER_SANITIZE_STRING);

		$tabla = "usuarios";
		$columna = "usuario";
		$valor = $datos["usuario"];

		$respuesta = ModeloFormularios::mdlSeleccionarRegistros($tabla, $columna, $valor);
		
		if (is_array($respuesta)){
			
			// 2. CRÍTICO: VERIFICACIÓN DE CONTRASEÑA HASHEADA
			// Usamos el campo 'pass' de la DB para la verificación
			if (password_verify($datos["password"], $respuesta["pass"])) {
				
				session_start();
				$_SESSION["validarIngreso"] = true;
				$_SESSION["id"] = $respuesta["id"];
				$_SESSION["usuario"] = $respuesta["usuario"];
				$_SESSION["rol"] = $respuesta["rol"];

				// Redirección al panel de inventario
				echo '<script>window.location = "index.php?ruta=inventario";</script>';
				
			} else {
				// Contraseña incorrecta
				echo '<script>alert("❌ Error: Contraseña incorrecta.");</script>';
			}
			
		} else {
			// Usuario no encontrado
			echo '<script>alert("❌ Error: Usuario no encontrado.");</script>';
		}
	}
}