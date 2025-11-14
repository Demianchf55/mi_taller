<?php
// 1. INICIO DE SESIÓN Y PROTECCIÓN DE ACCESO
session_start(); 
include("conexion.php");

// VERIFICACIÓN CLAVE: Si el usuario NO está logueado, lo redirige al login
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit();
}

// 2. CONSULTA DE DATOS
$sql = "SELECT * FROM reseñas ORDER BY fecha DESC";
$resultado = $conexion->query($sql);

if (!$resultado) {
    die("Error en la consulta SQL: " . $conexion->error);
}

// Determina si el usuario actual es administrador (para restringir las acciones)
$es_admin = (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin');
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Reseñas Comunidad (Gestión)</title>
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
      max-width: 900px;
      margin: 30px auto;
      display: block;
      padding: 20px;
      background-color: #d9d9d9;
      border-radius: 6px;
    }

    h1 {
      text-align: center;
      margin-bottom: 20px;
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
      padding: 10px;
      text-align: left;
    }
    th {
      background-color: #333;
      color: white;
    }
    
    /* Estilo para mensajes de éxito/error */
    .mensaje-exito {
        padding: 10px;
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
        border-radius: 4px;
        margin-bottom: 20px;
        text-align: center;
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
      <a href="formulario.php"><button>Formulario</button></a>
      <a href="logout.php"><button>Cerrar Sesión (<?php echo htmlspecialchars($_SESSION['rol']); ?>)</button></a>
    </nav>
  </header>

  <main>
    <h1>⭐ Gestión y Reseñas de nuestra comunidad</h1>

    <?php
    // Muestra mensaje de éxito después de una acción (si existe)
    if (isset($_GET['mensaje'])) {
        echo '<p class="mensaje-exito">' . htmlspecialchars($_GET['mensaje']) . '</p>';
    }
    ?>

    <h2>Reseñas enviadas</h2>
    <p><a href="formulario_reseña.php">Agregar nueva reseña</a></p> 

    <?php
    // 3. GENERACIÓN DE LA TABLA
    if ($resultado->num_rows > 0) {
        
        echo "<table>";
        // Encabezado de la tabla: la columna Acciones solo se agrega si es Admin
        echo "<tr><th>ID</th><th>Nombre</th><th>Mensaje</th><th>Fecha</th>";
        if ($es_admin) {
             echo "<th>Acciones</th>";
        }
        echo "</tr>"; 

        while ($fila = $resultado->fetch_assoc()) {
            echo "<tr>";
            echo "<td>".htmlspecialchars($fila['id'])."</td>";
            echo "<td>".htmlspecialchars($fila['nombre'])."</td>";
            
            // CORRECCIÓN: Usar $fila['mensaje'] para mostrar el contenido
            echo "<td>".htmlspecialchars($fila['mensaje'])."</td>"; 
            
            echo "<td>".htmlspecialchars($fila['fecha'])."</td>";
            
            // RESTRICCIÓN ABM: Solo muestra los enlaces si el rol es 'admin'
            if ($es_admin) {
                echo "<td>
                        <a href='editar.php?id=".htmlspecialchars($fila['id'])."' style='color: blue;'>Editar</a> |
                        <a href='eliminar.php?id=".htmlspecialchars($fila['id'])."' onclick='return confirm(\"¿Seguro que deseas eliminar esta reseña?\")' style='color: red;'>Eliminar</a>
                      </td>";
            }
            echo "</tr>";
        }

        echo "</table>";
    } else {
        echo "<p>No hay reseñas todavía.</p>";
    }
    
    // Cierra la conexión
    $conexion->close();
    ?>
  </main>

  <footer>
    <a href="#">Contacto</a>
    <a href="#">Acerca de nosotros</a>
  </footer>
</body>
</html>