<?php
require_once "modelos/prestamo.modelo.php";

class ControladorPrestamo {

    /*=============================================
    REGISTRAR PRÉSTAMO
    =============================================*/
    static public function ctrRegistrarPrestamo($datos) {

        // 1. Sanitización de datos
        $datos["id_producto"] = filter_var($datos["id_producto"], FILTER_SANITIZE_NUMBER_INT);
        $datos["cantidad_prestada"] = filter_var($datos["cantidad_prestada"], FILTER_SANITIZE_NUMBER_INT);
        $datos["responsable"] = filter_var(trim($datos["responsable"]), FILTER_SANITIZE_STRING);

        $tabla = "prestamos";
        
        // El modelo gestiona la transacción y devuelve el resultado
        $respuesta = ModeloPrestamo::mdlRegistrarPrestamo($tabla, $datos);
        
        // Devolvemos la respuesta del modelo (ok, cantidad_insuficiente, error)
        return $respuesta;
    }

    /*=============================================
    MOSTRAR TODOS LOS PRÉSTAMOS
    =============================================*/
    static public function ctrMostrarPrestamos() {
        $tabla = "prestamos";
        return ModeloPrestamo::mdlMostrarPrestamos($tabla);
    }
}