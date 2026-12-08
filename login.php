
<?php
session_start();
require_once "config/conexion.php";

$mensaje = "";

if (isset($_GET["registro"])) {
    $mensaje = "¡Tu cuenta fue creada! Ya puedes iniciar sesión.";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $correo = trim($_POST["correo"] ?? "");
    $password = $_POST["password"] ?? "";

    $consulta = $conexion->prepare(
        "SELECT id, nombre, correo, password, rol
         FROM usuarios
         WHERE correo = ?"
    );

    $consulta->execute([$correo]);

    $cliente = $consulta->fetch(PDO::FETCH_ASSOC);

    if (
        $cliente &&
        $cliente["rol"] === "cliente" &&
        password_verify($password, $cliente["password"])
    ) {

        session_regenerate_id(true);

        $_SESSION["cliente_id"] = $cliente["id"];
        $_SESSION["cliente_nombre"] = $cliente["nombre"];
        $_SESSION["cliente_correo"] = $cliente["correo"];

        header("Location: catalogo.html");
        exit;

    } else {
        $mensaje = "Correo o contraseña incorrectos.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión | Un Rinconsito de Soph</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f9edf3;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .contenedor {
            background: white;
            padding: 35px;
            border-radius: 15px;
            width: 340px;
            max-width: calc(100% - 70px);
            box-shadow: 0 4px 15px #00000015;
        }

        h2 {
            color: #c4779e;
            text-align: center;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 8px 0 15px;
            box-sizing: border-box;
            border: 1px solid #ddd;
            border-radius: 7px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #d98caf;
            color: white;
            border: none;
            border-radius: 7px;
            cursor: pointer;
        }

        a {
            color: #c4779e;
        }

        .mensaje {
            color: #b33b65;
            text-align: center;
        }
    </style>
</head>

<body>

<div class="contenedor">

    <h2>Iniciar sesión</h2>
    <p>Bienvenida de nuevo 💗</p>

    <?php if ($mensaje): ?>
        <p class="mensaje">
            <?= htmlspecialchars($mensaje) ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <label>Correo electrónico</label>
        <input type="email" name="correo" required>

        <label>Contraseña</label>
        <input type="password" name="password" required>

        <button type="submit">Entrar</button>

    </form>

    <p>¿No tienes cuenta?
        <a href="registro.php">Regístrate aquí</a>
    </p>

</div>

</body>
</html>
