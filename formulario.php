<?php 
// Permite el acceso a sesiones y a la conexión
session_start();
include 'conexion.php'; 

// 1. Determina si el usuario es administrador (usado para mostrar la tabla ABM)
$es_admin = (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin');
// 2. Determina si el usuario está logueado (usado para el botón "Cerrar Sesión")
$esta_logueado = isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true;

// Nota: No hay bloque de redirección aquí, por lo que la página es pública.
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registro y Gestión de Usuarios</title>
  <style>
    /* ----------------------------------------------------- */
    /* ESTILOS (Asegúrate de que coincidan con tus otros archivos) */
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
      padding: 20px;
      background-color: #d9d9d9;
      border-radius: 6px;
    }
    
    /* Estilos de tabla */
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
      background-color: white;
    }
    th, td {
      border: 1px solid #999;
      padding: 8px;
      text-align: left;
    }
    th {
      background-color: #333;
      color: white;
    }

    /* Estilos del formulario de registro */
    form {
      margin-top: 20px;
      padding: 20px;
      background: #f4f4f4;
      border-radius: 5px;
    }
    form label {
      display: block;
      font-weight: bold;
      margin-top: 10px;
      margin-bottom: 5px;
    }
    form input, form select {
      width: 100%;
      padding: 10px;
      border: 1px solid #999;
      border-radius: 6px;
      font-size: 14px;
      box-sizing: border-box;
      margin-bottom: 15px;
    }
    form button {
      padding: 10px 20px;
      background-color: black;
      color: white;
      border: none;
      border-radius: 6px;
      font-size: 15px;
      cursor: pointer;
    }
    form button:hover {
      background-color: #333;
    }
    
    h2 {
        margin-top: 30px;
        border-bottom: 2px solid #ccc;
        padding-bottom: 10px;
    }
  </style>
</head>
<body>
  <header>
    <nav>
      <a href="Novedades.html"><button>Novedades</button></a>
      <a href="tienda-de-prod.html"><button>Productos</button></a>
      <a href="index.html"><button>Inicio</button></a>
      <a href="Noticias.html"><button>Noticias</button></a>
      <a href="reseñas.php"><button>Reseñas</button></a>
      <?php if ($esta_logueado): ?>
        <a href="logout.php" style="margin-left: 15px;"><button>Cerrar Sesión (<?php echo htmlspecialchars($_SESSION['rol']); ?>)</button></a>
      <?php else: ?>
        <a href="login.php" style="margin-left: 15px;"><button>Iniciar Sesión</button></a>
      <?php endif; ?>
    </nav>
  </header>

  <main>
    
    <?php if ($es_admin): ?>
        <h1>👥 Gestión de Usuarios Registrados</h1>
        
        <?php
        // Consulta para la tabla ABM (necesita el ID para Editar/Eliminar)
        $sql = "SELECT id, nombre, correo, edad, genero FROM usuarios";
        $result = mysqli_query($conexion, $sql);

        if (mysqli_num_rows($result) > 0) {
          echo "<table>";
          echo "<tr><th>ID</th><th>Nombre</th><th>Correo</th><th>Edad</th><th>Género</th><th>Acciones</th></tr>";
          
          while($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row["id"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["nombre"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["correo"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["edad"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["genero"]) . "</td>";
            echo "<td>
                    <a href='editar_usuario.php?id=" . htmlspecialchars($row['id']) . "' style='color: blue;'>Editar</a> |
                    <a href='eliminar_usuario.php?id=" . htmlspecialchars($row['id']) . "' onclick='return confirm(\"¿Seguro que deseas eliminar a este usuario?\")' style='color: red;'>Eliminar</a>
                  </td>";
            echo "</tr>";
          }
          echo "</table>";
        } else {
          echo "<p>No hay usuarios registrados aún.</p>";
        }
        
        // Liberar el resultado de la consulta si existe
        if ($result) {
            mysqli_free_result($result);
        }
        ?>
    <?php endif; // Fin del bloque solo para administradores ?>
    
    <?php if (!$es_admin): ?>
        <h1>✍️ Registro de Nuevo Usuario</h1>
    <?php endif; ?>

    <h2>Regístrate</h2>
    <form action="guardar_usuario.php" method="POST">
      <label>Nombre:</label>
      <input type="text" name="nombre" required>

      <label>Correo electrónico:</label>
      <input type="email" name="correo" required>

      <label>Contraseña:</label>
      <input type="password" name="password" required>

      <label>Edad:</label>
      <input type="number" name="edad" min="1">

      <label>Fecha de nacimiento:</label>
      <input type="date" name="fecha">

      <label>Género:</label>
      <select name="genero">
        <option value="">Seleccione...</option>
        <option value="M">Masculino</option>
        <option value="F">Femenino</option>
        <option value="O">Otro</option>
      </select>

      <button type="submit">Registrarse</button>
    </form>
    
  </main>

  <footer>
    <a href="#">Contacto</a>
    <a href="#">Acerca de nosotros</a>
  </footer>
</body>
</html>

<?php 
// Se cierra la conexión a la base de datos
mysqli_close($conexion);
?>