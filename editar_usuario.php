<?php
// Incluye la conexión a la base de datos (debe usar $conexion)
include("conexion.php");

// 1. Verificar que se ha pasado un ID válido
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID de usuario no válido.");
}

$id = $_GET['id'];

// 2. Obtener los datos actuales del usuario
// Usamos mysqli en modo orientado a objetos ($conexion->query)
$sql = "SELECT id, nombre, correo, edad, genero FROM usuarios WHERE id = $id";
$resultado = $conexion->query($sql);

if (!$resultado) {
    die("Error en la consulta SQL para obtener el usuario: " . $conexion->error);
}

if ($resultado->num_rows === 0) {
    die("Usuario no encontrado.");
}

$usuario = $resultado->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Usuario</title>
  <style>
    /* ----------------------------------------------------- */
    /* COPIA COMPLETA DE LOS ESTILOS DE formulario.html */
    /* ----------------------------------------------------- */
    body {
      font-family: Arial, sans-serif;
      background-color: #b0b0b0;
      margin: 0;
      padding: 0;
    }

    header {
      background-color: black;
      padding: 15px 0;
      text-align: center;
    }

    nav button {
      background-color: white;
      border: none;
      padding: 10px 20px;
      margin: 0 5px;
      cursor: pointer;
      font-weight: bold;
      border-radius: 4px;
    }

    nav button:hover {
      background-color: #ccc;
    }

    main {
      max-width: 800px;
      margin: 30px auto;
      display: block; 
      padding: 20px;
      background-color: #d9d9d9;
      border-radius: 6px;
    }
    
    /* Estilos para el contenedor del formulario, adaptados para la edición */
    .registro-container {
      display: flex; 
      align-items: flex-start;
      gap: 30px;
      padding: 20px;
      background-color: #d9d9d9; /* Mismo fondo que main */
      border-radius: 6px;
    }
    
    form {
      flex: 1;
      padding: 10px;
      background-color: #f4f4f4; /* Fondo claro para destacar el formulario */
      border-radius: 6px;
    }

    form label {
      display: block;
      margin-bottom: 8px;
      font-weight: bold;
      margin-top: 15px;
    }

    form input, form select {
      width: 100%;
      padding: 6px;
      margin-bottom: 15px;
      border: 1px solid #999;
      border-radius: 4px;
    }

    form button {
      background-color: green;
      color: white;
      border: none;
      padding: 10px 20px;
      font-weight: bold;
      border-radius: 4px;
      cursor: pointer;
    }
    
    /* Estilo para el botón de Cancelar */
    .cancel-button {
        display: inline-block;
        padding: 10px 20px;
        background-color: #ccc;
        color: black;
        border-radius: 4px;
        font-weight: bold;
        text-decoration: none;
        margin-left: 10px;
        text-align: center;
    }

    .imagen {
      flex: 0 0 250px;
    }

    .imagen img {
      width: 100%;
      border-radius: 6px;
    }

    footer {
      text-align: center;
      margin: 20px 0;
    }

    footer a {
      margin: 0 15px;
      text-decoration: none;
      color: black;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <header>
    <nav>
      <button><a href="Novedades.html"></a>Novedades</button>
      <a href="tienda-de-prod.html"> <button>Productos</button> </a>
      <button>Inicio</button>
      <a href="Noticias.html"> <button>Noticias</button> </a>
      <a href="reseñas.html"><button>Reseñas</button></a>
    </nav>
  </header>

  <main>
    <h1>✏️ Editar Usuario: <?php echo htmlspecialchars($usuario['nombre']); ?></h1>
    
    <div class="registro-container">
        <form action="actualizar_usuario.php" method="POST">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($usuario['id']); ?>">

            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($usuario['nombre']); ?>" required>

            <label for="correo">Correo electrónico:</label>
            <input type="email" id="correo" name="correo" value="<?php echo htmlspecialchars($usuario['correo']); ?>" required>

            <label for="edad">Edad:</label>
            <input type="number" id="edad" name="edad" min="1" value="<?php echo htmlspecialchars($usuario['edad']); ?>">

            <label for="genero">Género:</label>
            <select id="genero" name="genero">
                <option value="">Seleccione...</option>
                <option value="M" <?php if ($usuario['genero'] == 'M') echo 'selected'; ?>>Masculino</option>
                <option value="F" <?php if ($usuario['genero'] == 'F') echo 'selected'; ?>>Femenino</option>
                <option value="O" <?php if ($usuario['genero'] == 'O') echo 'selected'; ?>>Otro</option>
            </select>
            
            <button type="submit">Guardar Cambios</button>
            <a href="formulario.php" class="cancel-button">Cancelar</a>
        </form>
        
        <div class="imagen">
             <p style="text-align: center; font-style: italic; color: #555; margin-top: 50px;">Modificando datos de usuario.</p>
        </div>
    </div>

  </main>

  <footer>
    <a href="#">Contacto</a>
    <a href="#">Acerca de nosotros</a>
  </footer>
</body>
</html>

<?php
$conexion->close();
?>