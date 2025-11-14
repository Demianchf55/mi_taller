<?php
include("conexion.php");

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];
    // Prepara la consulta SQL para evitar inyección SQL
    $stmt = $conexion->prepare("DELETE FROM reseñas WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: reseñas.php?mensaje=Reseña eliminada correctamente");
        exit();
    } else {
        echo "Error al eliminar la reseña: " . $stmt->error;
    }
    $stmt->close();
} else {
    echo "ID de reseña no válido.";
}

$conexion->close();
?>