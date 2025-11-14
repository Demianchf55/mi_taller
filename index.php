<?php
$nombre = "Alumno";
$hora = date("H:i");
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Hola</title></head>
<body>
  <h1>Hola, <?= htmlspecialchars($nombre) ?>!</h1>
  <p>Son las <?= $hora ?></p>
</body>
</html>
 