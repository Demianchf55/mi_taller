<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Escribir Nueva Reseña</title>
  <style>
    /* ----------------------------------------------------- */
    /* COPIA COMPLETA DE LOS ESTILOS DE reseñas.html */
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

    /* Estilos del formulario de reseñas */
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

    form input, form textarea {
      width: 100%;
      padding: 10px;
      border: 1px solid #999;
      border-radius: 6px;
      font-size: 14px;
      box-sizing: border-box;
      margin-bottom: 15px;
    }

    form textarea {
      resize: none;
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
    
    .cancel-button {
        display: inline-block;
        padding: 10px 20px;
        background-color: #ccc;
        color: black;
        border-radius: 6px;
        font-size: 15px;
        text-decoration: none;
        margin-left: 10px;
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
      <a href="reseñas.php"><button>Reseñas</button></a>
    </nav>
  </header>

  <main>
    <h1>✍️ Escribir Nueva Reseña</h1>
    
    <form action="guardar_reseña.php" method="POST">
      <label for="nombre">Nombre:</label>
      <input type="text" id="nombre" name="nombre" placeholder="Tu nombre" required>

      <label for="mensaje">Reseña:</label>
      <textarea id="mensaje" name="mensaje" rows="4" placeholder="Escribe tu opinión aquí..." required></textarea>

      <button type="submit">Enviar Reseña</button>
      <a href="reseñas.php" class="cancel-button">Cancelar</a>
    </form>
  </main>

  <footer>
    <a href="#">Contacto</a>
    <a href="#">Acerca de nosotros</a>
  </footer>
</body>
</html>