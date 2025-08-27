<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualizar Usuarios</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
  <h1>Actualizar Usuario</h1>

  <form action="editar.php?id=<?php echo $usuario['id']; ?>" method="POST">
  
    <label for="nombre">Nombre:</label>
    <input type="text" name="nombre" id="nombre" value="<?php echo $usuario['nombre']; ?>" required>

    <label for="comentario">Email:</label>
    <input type="email" name="email" id="email" value="<?php echo $usuario['email']; ?>" required>

    <button type="submit">Actualizar</button>
  </form>
  <a href="index.php" class="btn">Volver</a>

</body>
</html>