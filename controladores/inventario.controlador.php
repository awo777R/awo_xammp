<?php
require_once "modelos/inventario.modelo.php";

class ControladorInventario {

    /*=============================================
    MÉTODO UNIFICADO PARA MANEJAR AGREGAR, EDITAR Y ELIMINAR (CRUD)
    =============================================*/
    static public function ctrManejarCRUD() {
        
        // **********************************
        // 1. Lógica de ELIMINACIÓN (Usando GET)
        // **********************************
        if (isset($_GET["eliminar"])) {
            $id = $_GET["eliminar"];
            $tabla = "inventario";
            
            // Opcional: Lógica para eliminar la imagen asociada primero
            // $item = ModeloInventario::mdlMostrarPorId($tabla, $id);
            // if ($item && !empty($item["imagen"]) && file_exists($item["imagen"])) {
            //      unlink($item["imagen"]); 
            // }
            
            $respuesta = ModeloInventario::mdlEliminarItem($tabla, $id);

            if ($respuesta == "ok") {
                echo '<script>
                    alert("🗑️ Producto eliminado correctamente.");
                    window.location = "index.php?ruta=inventario"; 
                </script>';
            } else {
                echo '<script>alert("❌ Error al eliminar el producto.");</script>';
            }
            return; // Termina la ejecución después de la eliminación
        }
        
        // **********************************
        // 2. Lógica de AGREGAR/ACTUALIZAR (Usando POST)
        // **********************************
        if (isset($_POST["crud"])) {
            $accion = $_POST["crud"];
            $tabla = "inventario";
            $datos = $_POST; // Datos del formulario (nombre, categoria, etc.)
            $respuesta = "error"; 
            
            // Sanitización básica (puedes mejorar esto)
            $datos["nombre"] = filter_var(trim($datos["nombre"]), FILTER_SANITIZE_STRING);
            $datos["categoria"] = filter_var(trim($datos["categoria"]), FILTER_SANITIZE_STRING);
            $datos["descripcion"] = filter_var(trim($datos["descripcion"]), FILTER_SANITIZE_STRING);
            $datos["cantidad"] = filter_var($datos["cantidad"], FILTER_SANITIZE_NUMBER_INT);
            $datos["precio"] = filter_var($datos["precio"], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
            
            // Campos no presentes en el formulario (se asumen valores)
            $datos["codigo"] = $datos["codigo"] ?? ""; 
            $datos["estado"] = $datos["estado"] ?? "Bueno";
            $datos["imagen"] = $datos["imagen"] ?? ""; 
            
            if ($accion == "agregar") {
                $respuesta = ModeloInventario::mdlAgregarItem($tabla, $datos);
            } elseif ($accion == "actualizar") {
                $respuesta = ModeloInventario::mdlEditarItem($tabla, $datos);
            }

            if ($respuesta == "ok") {
                echo '<script>
                    alert("✅ Producto ' . ($accion == 'agregar' ? 'agregado' : 'actualizado') . ' correctamente.");
                    window.location = "index.php?ruta=inventario"; 
                </script>';
            } else {
                echo '<script>alert("❌ Error al ' . ($accion == 'agregar' ? 'agregar' : 'actualizar') . ' el producto.");</script>';
            }
        }
    }

    /*=============================================
    MOSTRAR INVENTARIO COMPLETO
    =============================================*/
    static public function ctrMostrarInventario() {
        $tabla = "inventario";
        return ModeloInventario::mdlMostrarInventario($tabla);
    }

    /*=============================================
    MOSTRAR UN ITEM ESPECÍFICO POR SU ID
    =============================================*/
    static public function ctrMostrarPorId($id) {
        $tabla = "inventario";
        return ModeloInventario::mdlMostrarPorId($tabla, $id);
    }
}