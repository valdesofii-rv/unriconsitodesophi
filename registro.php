
<?php
require_once "config/conexion.php";

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombre = trim($_POST["nombre"] ?? "");
    $correo = trim($_POST["correo"] ?? "");
    $telefono = trim($_POST["telefono"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($nombre === "" || $correo === "" || $password === "") {
        $mensaje = "Completa todos los campos obligatorios.";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $mensaje = "Escribe un correo válido.";
    } elseif (strlen($password) < 8) {
        $mensaje = "La contraseña debe tener al menos 8 caracteres.";
    } else {
        try {
            $passwordSeguro = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO usuarios
                    (nombre, correo, telefono, password, rol)
                    VALUES (?, ?, ?, ?, 'cliente')";

            $consulta = $conexion->prepare($sql);
            $consulta->execute([
                $nombre,
                $correo,
                $telefono,
                $passwordSeguro
            ]);

            header("Location: login.php?registro=exitoso");
            exit;

        } catch (PDOException $error) {
            if ($error->getCode() == "23000") {
                $mensaje = "Este correo ya está registrado.";
            } else {
                $mensaje = "Ocurrió un error al crear la cuenta.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear cuenta | Un Rinconsito de Soph</title>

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

    <h2>Crear mi cuenta</h2>
    <p>Bienvenida a Un Rinconsito de Soph 💗</p>

    <?php if ($mensaje): ?>
        <p class="mensaje">
            <?= htmlspecialchars($mensaje) ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <label>Nombre completo</label>
        <input type="text" name="nombre" required>

        <label>Correo electrónico</label>
        <input type="email" name="correo" required>

        <label>Teléfono</label>
        <input type="tel" name="telefono">

        <label>Contraseña</label>
        <input type="password" name="password"
               minlength="8" required>

        <button type="submit">Registrarme</button>

    </form>

    <p>¿Ya tienes cuenta?
        <a href="login.php">Inicia sesión</a>
    </p>

</div>

</body>
</html>
