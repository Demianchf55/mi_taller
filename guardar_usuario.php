<?php
// Incluye el archivo de conexión a la base de datos
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Recibir y sanitizar los datos del formulario
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $password = $_POST['password']; 
    $edad = $_POST['edad'];
    $fecha = $_POST['fecha']; // En la DB se llama fecha_nacimiento
    $genero = $_POST['genero'];

    // Cifrar la contraseña ANTES de guardarla (MUY IMPORTANTE)
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Asignar rol por defecto 'usuario'
    $rol_por_defecto = 'usuario';

    // 2. Preparar la consulta SQL de inserción
    // Las columnas deben coincidir con la tabla: nombre, correo, clave, edad, fecha_nacimiento, genero, rol
    $sql = "INSERT INTO usuarios (nombre, correo, clave, edad, fecha_nacimiento, genero, rol) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conexion->prepare($sql);
    
    if ($stmt === false) {
        die("Error en la preparación de la consulta SQL: " . $conexion->error);
    }

    // 3. Vincular parámetros
    // 'sssisss' indica: string, string, string(clave), integer, string(fecha_nacimiento), string(genero), string(rol)
    $stmt->bind_param("sssisss", $nombre, $correo, $hashed_password, $edad, $fecha, $genero, $rol_por_defecto);

    // 4. Ejecutar y verificar
    if ($stmt->execute()) {
        header("Location: formulario.php?mensaje=Registro exitoso!");
        exit(); 
    } else {
        die("Error al registrar: " . $stmt->error);
    }
    
    $stmt->close();
} else {
    header("Location: formulario.php");
    exit();
}

$conexion->close();
?>  