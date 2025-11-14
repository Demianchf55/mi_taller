<?php
$servername = "localhost"; 
$username = "root";       // Tu usuario de MySQL
$password = "";           // Tu contraseña de MySQL
$dbname = "mi_taller_db"; // <-- ¡ESTA LÍNEA DEBE COINCIDIR CON LA BD DE PHPMyAdmin!

// Crear conexión
$conexion = new mysqli($servername, $username, $password, $dbname); 

// Verificar la conexión
if ($conexion->connect_error) {
    die("Fallo la conexión: " . $conexion->connect_error);
}
?>