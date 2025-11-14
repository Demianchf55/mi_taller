<?php
// Incluye el archivo de conexión a la base de datos
include("conexion.php");

// 1. Verifica que la solicitud sea por el método POST (es decir, que venga del formulario)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Recibir y sanitizar los datos del formulario de edición (editar_usuario.php)
    // El ID es el campo oculto necesario para saber qué usuario modificar
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $edad = $_POST['edad'];
    $genero = $_POST['genero'];
    
    // Nota: Si el campo 'password' se incluyera en editar_usuario.php,
    // aquí se debería verificar si está lleno para actualizarlo o ignorarlo.
    
    // 2. Preparar la consulta SQL para actualizar los datos del usuario
    // Se actualizan las columnas nombre, correo, edad, y genero.
    $stmt = $conexion->prepare("UPDATE usuarios SET nombre = ?, correo = ?, edad = ?, genero = ? WHERE id = ?");
    
    // 'ssisi' indica: string, string, integer, string, integer (para: nombre, correo, edad, genero, id)
    $stmt->bind_param("ssisi", $nombre, $correo, $edad, $genero, $id);

    // 3. Ejecutar la sentencia
    if ($stmt->execute()) {
        // Si la actualización es exitosa, redirigir a la lista de usuarios (formulario.php)
        header("Location: formulario.php?mensaje=Usuario actualizado correctamente");
        exit();
    } else {
        // Si hay un error de ejecución
        die("Error al actualizar el usuario: " . $stmt->error);
    }
    
    $stmt->close();
} else {
    // Si se intenta acceder al archivo directamente sin enviar datos, redirigir
    header("Location: formulario.php");
    exit();
}

$conexion->close();
?>