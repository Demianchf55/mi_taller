<?php
session_start();
include("conexion.php");

// Manejo del formulario de inicio de sesión
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login'])) {
    $correo = $_POST['correo'];
    $password = $_POST['password'];

    // 1. Prepara la consulta para buscar el usuario por correo
    $stmt = $conexion->prepare("SELECT id, nombre, clave, rol FROM usuarios WHERE correo = ?");
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($usuario = $resultado->fetch_assoc()) {
        // 2. Verifica la contraseña
        if (password_verify($password, $usuario['clave'])) {
            
            // 3. Inicio de sesión exitoso: Almacena datos en la sesión
            $_SESSION['loggedin'] = true;
            $_SESSION['id_usuario'] = $usuario['id'];
            $_SESSION['nombre_usuario'] = $usuario['nombre'];
            $_SESSION['rol'] = $usuario['rol'];
            
            // Redirigir
            if ($usuario['rol'] == 'admin') {
                header("Location: formulario.php"); // ABM de Usuarios para Admin
            } else       {
                header("Location: reseñas.php"); // ABM de Reseñas para usuario regular
            }
            exit();

        } else {
            $error = "Correo o contraseña incorrectos.";
        }
    } else {
        $error = "Correo o contraseña incorrectos.";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #b0b0b0; margin: 0; padding: 0; }
        main { max-width: 400px; margin: 100px auto; padding: 30px; background-color: #d9d9d9; border-radius: 6px; }
        form input { width: 100%; padding: 10px; margin-bottom: 15px; border-radius: 4px; border: 1px solid #ccc; }
        form button { background-color: black; color: white; padding: 10px; border: none; border-radius: 4px; cursor: pointer; width: 100%; }
        .error { color: red; margin-bottom: 10px; text-align: center; font-weight: bold; }
    </style>
</head>
<body>
<main>
    <h2>Iniciar Sesión</h2>
    <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>

    <form action="login.php" method="POST">
        <input type="hidden" name="login" value="1">
        
        <label for="correo">Correo electrónico:</label>
        <input type="email" id="correo" name="correo" required>
        
        <label for="password">Contraseña:</label>
        <input type="password" id="password" name="password" required>
        
        <button type="submit">Entrar</button>
    </form>
</main>
</body>
</html>
<?php $conexion->close(); ?>