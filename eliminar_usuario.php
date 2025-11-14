<?php
// Incluye el archivo de conexión a la base de datos
include("conexion.php");

// 1. Verifica que se haya pasado un ID por la URL y que sea numérico
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    
    $id = $_GET['id'];
    
    // 2. Prepara la consulta SQL DELETE de forma segura
    $stmt = $conexion->prepare("DELETE FROM usuarios WHERE id = ?");
    
    // 'i' indica que el parámetro es un integer (el id)
    $stmt->bind_param("i", $id);

    // 3. Ejecutar y verificar
    if ($stmt->execute()) {
        // Redirige de vuelta a la lista de usuarios con un mensaje de éxito
        header("Location: formulario.php?mensaje=Usuario eliminado correctamente");
        exit();
    } else {
        // Muestra el error si la ejecución falla
        die("Error al eliminar el usuario: " . $stmt->error);
    }
    
    $stmt->close();
} else {
    // Si no se pasó un ID válido, redirigir sin acción
    header("Location: formulario.php?error=ID de usuario no válido.");
    exit();
}

$conexion->close();
?>