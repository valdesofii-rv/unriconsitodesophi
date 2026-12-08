
<?php
$servidor = "localhost";
$baseDatos = "rinconsitodesoph";
$usuario = "root";
$password = "";

try {
    $conexion = new PDO(
        "mysql:host=$servidor;dbname=$baseDatos;charset=utf8mb4",
        $usuario,
        $password
    );

    $conexion->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch (PDOException $error) {
    die("Error de conexión: " . $error->getMessage());
}
?>
