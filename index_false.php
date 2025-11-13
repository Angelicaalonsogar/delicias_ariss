<?php
// Configuración de la conexión a la base de datos
$servidor = "localhost";
$usuario = "root";
$clave = "";
$baseDeDatos = "pagina";

session_start();

// Conexión
$enlace = mysqli_connect($servidor, $usuario, $clave, $baseDeDatos);
if (!$enlace) {
    die("Error al conectar con la base de datos: " . mysqli_connect_error());
}

$mensaje = ""; // variable para mostrar mensajes

// --------- BLOQUE LOGIN ----------
if (isset($_POST['login'])) {
    $email_login = mysqli_real_escape_string($enlace, $_POST['email_login']);
    $contrasena_login = $_POST['contrasena_login'];

    // Buscar el usuario
    $consulta = "SELECT * FROM datos WHERE email='$email_login' LIMIT 1";
    $resultado = mysqli_query($enlace, $consulta);

    if (mysqli_num_rows($resultado) > 0) {
        $usuario = mysqli_fetch_assoc($resultado);

        // Verificar contraseña
        if (password_verify($contrasena_login, $usuario['contrasena'])) {
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nombre'] = $usuario['nombre'];

            // Redirigir si es correcto
            echo "<script>
                alert('¡Inicio de sesión exitoso! Bienvenido, " . $usuario['nombre'] . "');
                window.location.href='index.html';
            </script>";
            exit;
        } else {
            // Contraseña incorrecta
            $mensaje = "Correo o contraseña incorrectos.";
        }
    } else {
        // Usuario no encontrado
        $mensaje = "Correo o contraseña incorrectos.";
    }
}

// --------- BLOQUE REGISTRO ----------
if (isset($_POST['registro'])) {
    $nombre = mysqli_real_escape_string($enlace, $_POST['nombre']);
    $email = mysqli_real_escape_string($enlace, $_POST['email']);
    $contrasena = $_POST['contrasena'];
    $direccion = mysqli_real_escape_string($enlace, $_POST['direccion']);

    // Verificar si ya existe el correo
    $verificarEmail = mysqli_query($enlace, "SELECT * FROM datos WHERE email='$email' LIMIT 1");
    if (mysqli_num_rows($verificarEmail) > 0) {
        $mensaje = "Este correo ya está registrado.";
    } else {
        $contrasena_hash = password_hash($contrasena, PASSWORD_DEFAULT);
        $insertar = "INSERT INTO datos (nombre, email, contrasena, direccion)
                     VALUES ('$nombre', '$email', '$contrasena_hash', '$direccion')";
        if (mysqli_query($enlace, $insertar)) {
            $mensaje = "Registro completado con éxito. ¡Ya puedes iniciar sesión!";
        } else {
            $mensaje = "Error al registrar: " . mysqli_error($enlace);
        }
    }
}

mysqli_close($enlace);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link rel="stylesheet" href="seccion.css">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</head>
<body>
    <div class="container">

        <!-- Mostrar mensajes -->
        <?php if (!empty($mensaje)): ?>
            <div style="background-color:#ffdddd; color:red; padding:10px; border-radius:10px; text-align:center; margin-bottom:15px;">
                <?php echo $mensaje; ?>
            </div>
        <?php endif; ?>

        <!-- FORMULARIO LOGIN -->
        <div class="container-form">
            <form class="sign-in" method="POST">
                <h2>Iniciar Sesión</h2>
                <div class="social-networks">
                    <ion-icon name="logo-twitch"></ion-icon>
                    <ion-icon name="logo-twitter"></ion-icon>
                    <ion-icon name="logo-instagram"></ion-icon>
                    <ion-icon name="logo-tiktok"></ion-icon>
                </div>
                <span>Use su correo y contraseña</span>

                <div class="container-input">
                    <ion-icon name="mail-outline"></ion-icon>
                    <input type="text" name="email_login" placeholder="Email" required>
                </div>

                <div class="container-input">
                    <ion-icon name="lock-closed-outline"></ion-icon>
                    <input type="password" name="contrasena_login" placeholder="Contraseña" required>
                </div>

                <a href="#">¿Olvidaste tu contraseña?</a>
                <button type="submit" name="login" class="button">Iniciar sesión</button>
            </form>
        </div>

        <!-- FORMULARIO REGISTRO -->
        <div class="container-form">
            <form class="sign-up" method="POST">
                <h2>Registrarse</h2>
                <span>Use su correo electrónico para registrarse</span>

                <div class="container-input">
                    <ion-icon name="person-outline"></ion-icon>
                    <input type="text" name="nombre" placeholder="Nombre" required>
                </div>

                <div class="container-input">
                    <ion-icon name="mail-outline"></ion-icon>
                    <input type="text" name="email" placeholder="Email" required>
                </div>

                <div class="container-input">
                    <ion-icon name="lock-closed-outline"></ion-icon>
                    <input type="password" name="contrasena" placeholder="Password" required>
                </div>

                <div class="container-input">
                    <ion-icon name="home-outline"></ion-icon>
                    <input type="text" name="direccion" placeholder="Dirección">
                </div>

                <button type="submit" name="registro" class="button">Registrarse</button>
            </form>
        </div>

        <!-- PANEL DE BIENVENIDA -->
        <div class="container-welcome">
            <div class="welcome-sign-up welcome">
                <h3>¡Bienvenido!</h3>
                <p>Ingrese sus datos personales para usar todas las funciones del sitio</p>
                <button class="button" id="btn-sign-up">Registrarse</button>
            </div>

            <div class="welcome-sign-in welcome">
                <h3>¡Hola!</h3>
                <p>Regístrese con sus datos personales para usar todas las funciones del sitio</p>
                <button class="button" id="btn-sign-in">Iniciar Sesión</button>
            </div>
        </div>
    </div>

    <script src="seccion.js"></script>
    
</body>
</html>
