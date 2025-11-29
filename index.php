<?php
// =======================================================
// PUNTO DE ENTRADA PRINCIPAL (FRONT CONTROLLER)
// =======================================================

// 1. Configuración de errores: ¡Buena práctica para desarrollo!
error_reporting(E_ALL);
ini_set('display_errors', '1');

// 2. INCLUSIÓN DE CONTROLADORES
require_once "controladores/plantilla.controlador.php";
require_once "controladores/formularios.controlador.php";
require_once "controladores/inventario.controlador.php";
require_once "controladores/prestamo.controlador.php";

// 3. INCLUSIÓN DE MODELOS
require_once "modelos/conexion.php";
require_once "modelos/formularios.modelo.php";
require_once "modelos/inventario.modelo.php";
require_once "modelos/prestamo.modelo.php";

// 4. INSTANCIACIÓN Y EJECUCIÓN DEL CONTROLADOR DE PLANTILLA
// NOTA: El session_start() está en vistas/plantilla.php
$plantilla = new ControladorPlantilla();
$plantilla->ctrTraerPlantilla(); 
?>