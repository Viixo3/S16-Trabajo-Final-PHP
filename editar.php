<?php

$host = 'localhost';
$dbname = 'usuarios_idat';
$username = 'root';
$password = '';

try {
    $conexion = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);

    if (isset($_GET['id'])) {

      $id = $_GET['id'];
 
      $sql = "SELECT * FROM usuarios WHERE id = :id";

      $statement = $conexion->prepare($sql);

      $statement->execute(['id' => $id]);

      $usuario = $statement->fetch();

      if ($_SERVER['REQUEST_METHOD'] == 'POST') {

          $nombre = $_POST['nombre'];
          $email = $_POST['email'];


          $sql = "UPDATE usuarios SET nombre = :nombre, email = :email WHERE id = :id";

          $statement = $conexion->prepare($sql);

          $statement->execute([
              'nombre' => $nombre,
              'email' => $email,
              'id' => $id
          ]);

          header("Location: index.php");
      }

    } else {
      echo "Email no encontrado.";
    }


} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}



require "editar.view.php"
?>
