<?php
// Configuración de la Base de Datos
$servername = "localhost"; 
$username = "root";       // Cambia esto si tienes un usuario diferente
$password = "";           // Cambia esto si tienes una contraseña
$dbname = "mi_taller_bd"; // *** IMPORTANTE: Cambia esto por el nombre de tu BD ***

// Crear conexión
// Usamos mysqli en modo orientado a objetos para unificar con el código de reseñas.php
$conexion = new mysqli($servername, $username, $password, $dbname); 

// Verificar la conexión
if ($conexion->connect_error) {
    // Si falla, el script muere aquí y te informa el error
    die("Fallo la conexión: " . $conexion->connect_error);
}
?>
