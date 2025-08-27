<?php
$host = 'localhost';
$dbname = 'usuarios_idat';
$username = 'root';
$password = '';

try {
    $conexion = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $nombre = $_POST["nombre"];
        $email  = $_POST["email"];

        if (!empty($_POST["id"])) {

            $id = $_POST["id"];
            $sql = "UPDATE usuarios SET nombre = :nombre, email = :email WHERE id = :id";
            $statement = $conexion->prepare($sql);
            $statement->execute([
                "nombre" => $nombre,
                "email"  => $email,
                "id"     => $id
            ]);
        } else {

            $sql = "INSERT INTO usuarios (nombre, email) VALUES (:nombre, :email)";
            $statement = $conexion->prepare($sql);
            $statement->execute([
                "nombre" => $nombre,
                "email"  => $email
            ]);
        }

        header("Location: index.php");
        exit;
    }

    if (isset($_GET["eliminar"])) {
        $id = $_GET["eliminar"];
        $sql = "DELETE FROM usuarios WHERE id = :id";
        $statement = $conexion->prepare($sql);
        $statement->execute(["id" => $id]);

        header("Location: index.php");
        exit;
    }

    $statement = $conexion->query("SELECT * FROM usuarios");
    $usuarios = $statement->fetchAll();

} catch (PDOException $error) {
    echo "Error: " . $error->getMessage();
    exit;
}

require "index.view.php";
?>