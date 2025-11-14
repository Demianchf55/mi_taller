<?php
// Incluye la conexión a la base de datos (debe usar $conexion)
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Recibir y sanitizar solo las variables que el formulario envía
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    // CORRECCIÓN CLAVE: Usamos 'mensaje', que es el nombre de la columna real.
    $mensaje = $_POST['mensaje']; 
    
    // 2. Preparar la consulta SQL con sentencias preparadas (más seguro)
    // CORRECCIÓN CLAVE: La consulta SQL solo actualiza 'nombre' y 'mensaje'.
    $stmt = $conexion->prepare("UPDATE reseñas SET nombre = ?, mensaje = ? WHERE id = ?");
    
    // 'ssi' indica: string, string, integer (para $nombre, $mensaje, $id)
    $stmt->bind_param("ssi", $nombre, $mensaje, $id);

    // 3. Ejecutar y verificar
    if ($stmt->execute()) {
        // Redirigir a la lista de reseñas con un mensaje de éxito
        header("Location: reseñas.php?mensaje=Reseña actualizada correctamente");
        exit();
    } else {
        // Mostrar error en caso de fallo de ejecución
        die("Error al actualizar la reseña: " . $stmt->error);
    }
    $stmt->close();
} else {
    // Si se accede directamente, redirigir
    header("Location: reseñas.php");
    exit();
}

$conexion->close();
?>