<?php
$servidor = "localhost";
$usuario = "root";
$contraseña = "";
$base_datos = "turismo_contacto";
$charset = 'utf8mb4'; //formato de base de datos

// Crear conexión
$conexionturismo = new mysqli($servidor, $usuario, $contraseña, $base_datos);

// Verificar conexión
if ($conexionturismo->connect_error) {
    die("Error en la conexión: " . $conexionturismo->connect_error);
} else {
    //echo "Conexión exitosa"; 
}
?>
