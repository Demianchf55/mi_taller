<?php
// Incluye el archivo de conexión a la base de datos
include("conexion.php");

// 1. Verificar que se ha pasado un ID válido por la URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID de reseña no válido.");
}

$id = $_GET['id'];

// 2. Obtener los datos actuales. SOLO USAMOS LAS COLUMNAS EXISTENTES.
// Se excluye 'email' y se usa 'mensaje' en lugar de 'comentario'.
$sql = "SELECT id, nombre, mensaje FROM reseñas WHERE id = $id";
$resultado = $conexion->query($sql);

// Manejo de error de la consulta:
if (!$resultado) {
    die("Error en la consulta SQL. Verifique si la tabla 'reseñas' existe. MySQL Error: " . $conexion->error);
}

// Aquí ya es seguro usar num_rows y fetch_assoc
if ($resultado->num_rows === 0) {
    die("Reseña no encontrada.");
}

$reseña = $resultado->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Reseña</title>
    <style>
        /* ... Estilos CSS copiados de reseñas.html ... */
        body { font-family: Arial, sans-serif; background-color: #b0b0b0; margin: 0; padding: 0; }
        header { background-color: black; padding: 15px 0; text-align: center; }
        main { max-width: 900px; margin: 30px auto; display: block; padding: 20px; background-color: #d9d9d9; border-radius: 6px; }
        form { margin-top: 20px; padding: 20px; background: #f4f4f4; border-radius: 5px; }
        form label { display: block; font-weight: bold; margin-top: 10px; margin-bottom: 5px; }
        form input, form textarea { width: 100%; padding: 10px; border: 1px solid #999; border-radius: 6px; font-size: 14px; box-sizing: border-box; margin-bottom: 15px; }
        form button { padding: 10px 20px; background-color: black; color: white; border: none; border-radius: 6px; font-size: 15px; cursor: pointer; }
        .cancel-button { display: inline-block; padding: 10px 20px; background-color: #ccc; color: black; border-radius: 6px; font-size: 15px; text-decoration: none; margin-left: 10px; }
        /* ... Otros estilos ... */
    </style>
</head>
<body>
    <header>
        </header>

    <main>
        <h1>✏️ Editar Reseña</h1>

        <h2>Modificar Reseña de <?php echo htmlspecialchars($reseña['nombre']); ?></h2>
        
        <form action="actualizar_reseña.php" method="POST">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($reseña['id']); ?>">

            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($reseña['nombre']); ?>" required>

            <label for="mensaje">Reseña:</label>
            <textarea id="mensaje" name="mensaje" rows="4" required><?php echo htmlspecialchars($reseña['mensaje']); ?></textarea>

            <button type="submit">Guardar Cambios</button>
            <a href="reseñas.php" class="cancel-button">Cancelar</a>
        </form>
    </main>

    <footer>
        </footer>
</body>
</html>

<?php
$conexion->close();
?>