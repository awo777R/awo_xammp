<?php

class Conexion {

    // Método estático para establecer la conexión PDO
    public static function conectar() {
        
        // 1. Configuración para MySQL en XAMPP
        $host = "localhost";
        
        // ⚠️ ¡IMPORTANTE! ⚠️
        // DEBES CAMBIAR 'nombre_de_tu_db_aqui' por el nombre EXACTO
        // de la base de datos que creaste en phpMyAdmin.
        $dbName = "nombre_de_tu_db_aqui"; 
        
        $user = "root"; // Usuario por defecto de XAMPP
        $password = ""; // Contraseña por defecto de XAMPP (suele ser vacía)

        try {
            // Cadena de conexión (DSN)
            $link = new PDO(
                "mysql:host={$host};dbname={$dbName};charset=utf8",
                $user,
                $password
            );

            // Configuramos el modo de manejo de errores de PDO a excepción
            $link->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            return $link;

        } catch (PDOException $e) {
            
            // Si hay un error, detenemos la ejecución y mostramos el mensaje
            die("Error de conexión a la base de datos: " . $e->getMessage());
        }
    }
}

?>