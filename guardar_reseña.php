<?php
// Incluye el archivo de conexión a la base de datos
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Recibir y sanitizar los datos del formulario
    $nombre = $_POST['nombre'];
    $mensaje = $_POST['mensaje']; 
    // Generar la fecha actual para la columna 'fecha'
    $fecha_actual = date("Y-m-d H:i:s"); 
    
    // 2. Preparar la consulta SQL para insertar la reseña
    // Usamos 'nombre', 'mensaje' y 'fecha' que son las columnas de tu tabla
    $stmt = $conexion->prepare("INSERT INTO reseñas (nombre, mensaje, fecha) VALUES (?, ?, ?)");
    
    // 'sss' indica: string, string, string (para: $nombre, $mensaje, $fecha_actual)
    $stmt->bind_param("sss", $nombre, $mensaje, $fecha_actual);

    // 3. Ejecutar y verificar
    if ($stmt->execute()) {
        // Si la inserción es exitosa, redirigir al listado de reseñas
        header("Location: reseñas.php?mensaje=Reseña agregada correctamente");
        exit();
    } else {
        // Mostrar error en caso de fallo de ejecución
        die("Error al guardar la reseña: " . $stmt->error);
    }
    
    $stmt->close();
} else {
    // Si se accede directamente, redirigir al formulario
    header("Location: formulario_reseña.php");
    exit();
}

$conexion->close();
?>