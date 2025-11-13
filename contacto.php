<?php
session_start();
require 'conexion.php';

// Procesar el formulario de contacto
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $asunto = trim($_POST['asunto'] ?? '');
    $mensaje = trim($_POST['mensaje'] ?? '');
    
    // Validar campos
    if (!empty($nombre) && !empty($email) && !empty($asunto) && !empty($mensaje)) {
        try {
            // Insertar mensaje en la base de datos
            $stmt = $pdo->prepare("
                INSERT INTO mensajes_contacto (nombre, email, asunto, mensaje, fecha_creacion) 
                VALUES (?, ?, ?, ?, NOW())
            ");
            $stmt->execute([$nombre, $email, $asunto, $mensaje]);
            
            $mensaje_exito = "¡Mensaje enviado correctamente! Te contactaremos pronto.";
            
            // Opcional: Enviar email de notificación
            // enviarEmailNotificacion($nombre, $email, $asunto, $mensaje);
            
        } catch (PDOException $e) {
            $mensaje_error = "Error al enviar el mensaje. Por favor, intenta nuevamente.";
            error_log("Error en contacto: " . $e->getMessage());
        }
    } else {
        $mensaje_error = "Por favor, completa todos los campos.";
    }
}

// Verificar si el usuario está logueado para pre-llenar datos
if (isset($_SESSION['usuario_nombre'])) {
    $nombreUsuario = $_SESSION['usuario_nombre'];
    $emailUsuario = $_SESSION['usuario_email'] ?? '';
} else {
    $nombreUsuario = '';
    $emailUsuario = '';
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto - Delicias Ariss</title>
    <link rel="stylesheet" href="contacto.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
</head>

<body>

    <header id="Heder">
        <div id="sfc6btyncm8y8n94n619fwcz4yraguppmzm"></div>
        <script type="text/javascript"
            src="https://counter8.optistats.ovh/private/counter.js?c=6btyncm8y8n94n619fwcz4yraguppmzm&down=async"
            async></script>
        <br><a href="https://www.contadorvisitasgratis.com"></a><noscript><a
                href="https://www.contadorvisitasgratis.com" title=""><img
                    src="https://counter8.optistats.ovh/private/contadorvisitasgratis.php?c=6btyncm8y8n94n619fwcz4yraguppmzm"
                    border="0" title="" alt=""></a></noscript>

        <h1 class="animated-heading"></h1>
        <h1 class="animated-heading">Delicias Ariss</h1>

        <img src="imagenes/logo-removebg-preview.png" class="logo" alt="">
        <input type="checkbox" id="menu" />
        <label for="menu">
            <img src="imagenes/menu.png" class="menu-icono">
        </label>

        <ul class="menu">
            <li><a href="index.php" class="item">INICIO</a></li>
            <li><a href="servicios.php" class="item">MENÚ</a></li>
            <li><a href="blog.html" class="item">BLOG</a></li>
            <li><a href="contacto.php" class="item">CONTACTO</a></li>
            
            <!-- Enlace a Mis Pedidos si está logueado -->
            <?php if (isset($_SESSION['usuario_id'])): ?>
            <li>
                <a href="mis_pedidos.php" class="item">MIS PEDIDOS</a>
            </li>
            <?php endif; ?>
            
            <!-- Usuario y acciones -->
            <?php if (isset($_SESSION['usuario_nombre'])): ?>
            <li class="user-actions">
                <div class="user-info">
                    <img src="imagenes/mono.jpg" alt="Usuario" width="35" height="35" style="border-radius:50%;">
                    <span class="user-name"><?php echo htmlspecialchars($nombreUsuario); ?></span>
                </div>
                <div class="action-buttons">
                    <?php if (isset($_SESSION['es_admin']) && $_SESSION['es_admin'] == 1): ?>
                    <a href="admin_pedidos.php" class="btn admin-btn">
                        <i class="fas fa-cog"></i> ADMIN
                    </a>
                    <?php endif; ?>
                    <a href="logout.php" class="btn logout-btn">
                        <i class="fas fa-sign-out-alt"></i> Salir
                    </a>
                </div>
            </li>
            <?php else: ?>
            <li><a href="seccion.html" class="btn">Iniciar Sesión</a></li>
            <?php endif; ?>

            <!-- Carrito -->
            <li class="cart-item">
                <a href="servicios.php" class="cart-link">
                    <img src="imagenes/carrito.jpg" alt="Carrito" width="35" height="35">
                </a>
            </li>

            <!-- Horario -->
            <li><a href="index.php#horario" class="btn">Horario</a></li>

            <!-- Modo oscuro -->
            <li>
                <button class="switch" id="switch">
                    <span class="fas fa-sun"></span>
                    <span class="fas fa-moon"></span>
                </button>
            </li>
        </ul>
    </header>

    <div class="container">
        <div class="box-info">
            <h1>CONTÁCTATE CON NOSOTROS</h1>
            
            <!-- Mostrar mensajes de éxito o error -->
            <?php if (isset($mensaje_exito)): ?>
            <div class="mensaje-exito">
                <i class="fas fa-check-circle"></i> <?php echo $mensaje_exito; ?>
            </div>
            <?php endif; ?>
            
            <?php if (isset($mensaje_error)): ?>
            <div class="mensaje-error">
                <i class="fas fa-exclamation-circle"></i> <?php echo $mensaje_error; ?>
            </div>
            <?php endif; ?>
            
            <div class="data">
                <p><i class="fa-solid fa-phone"></i> 444-938-2866 <br>444-420-8544</p>
                <p><i class="fa-solid fa-envelope"></i> deliciasariss@.com.mx <br>delicias@outlook.com</p>
                <p><i class="fa-solid fa-location-dot"></i> SALK 1925 COL PROGRESO, SAN LUIS POTOSI 78370</p>
            </div>
            <div class="links">
                <a href="https://www.facebook.com/Reymsaa/"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="http://wa.me/4444908644"><i class="fa-brands fa-whatsapp"></i></a>
            </div>
            <?php if (isset($_SESSION['usuario_id'])): ?>
<li>
    <a href="ver_respuestas.php" class="item">
        MIS MENSAJES
        <?php 
        // Opcional: Mostrar badge si hay respuestas sin leer
        // Puedes implementar esta lógica si quieres
        ?>
    </a>
</li>
<?php endif; ?>
        </div>
        
        <form method="POST" action="">
            <div class="input-box">
                <input type="text" name="nombre" required placeholder="Nombre y apellido" 
                       value="<?php echo htmlspecialchars($nombreUsuario); ?>">
                <i class="fa-solid fa-user"></i>
            </div>
                
            <div class="input-box">
                <input type="email" name="email" required placeholder="Correo electrónico"
                       value="<?php echo htmlspecialchars($emailUsuario); ?>">
                <i class="fa-solid fa-envelope"></i>
            </div>
                
            <div class="input-box">
                <input type="text" name="asunto" required placeholder="Asunto">
                <i class="fa-solid fa-pen-to-square"></i>
            </div>
                
            <div class="input-box">
                <textarea name="mensaje" cols="30" rows="10" required placeholder="Escribe tu mensaje"></textarea>
            </div>
            <button type="submit">Enviar mensaje</button>
        </form>
    </div>

    <footer class="footer">
        <div class="links">
            <ul>
                <li><a href="#">Delicias Ariss S.A. © 2025 <br> Versión 1.16.131</a></li> 
                <li><a href="imagenes/Aviso.pdf">Aviso de Privacidad</a></li>
                <li><a href="Bseccion.html">Términos y Condiciones</a></li>
            </ul>
        </div>
        <div class="txt">
            <div class="socials">
                <a href="http://wa.me/4444908644" class="social" aria-label="WhatsApp">
                    <i class="fab fa-whatsapp"></i>
                </a>
                <a href="https://www.facebook.com/Reymsaa/" class="social" aria-label="Facebook">
                    <i class="fab fa-facebook-f"></i>
                </a>
            </div>
        </div>
    </footer>

    <style>
        /* Estilos para mensajes */
        .mensaje-exito {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 15px;
            border: 1px solid #c3e6cb;
            text-align: center;
        }

        .mensaje-error {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 15px;
            border: 1px solid #f5c6cb;
            text-align: center;
        }

        /* Estilos para el menú unificado del usuario */
        .user-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 5px 10px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .user-name {
            color: white;
            font-size: 14px;
            white-space: nowrap;
        }

        .action-buttons {
            display: flex;
            gap: 5px;
        }

        .admin-btn {
            background: #ff6a00;
            color: white;
            padding: 6px 10px;
            font-size: 12px;
            border-radius: 5px;
            text-decoration: none;
            transition: all 0.3s;
        }

        .admin-btn:hover {
            background: #e55a00;
            transform: translateY(-1px);
        }

        .logout-btn {
            background: #dc3545;
            color: white;
            padding: 6px 10px;
            font-size: 12px;
            border-radius: 5px;
            text-decoration: none;
            transition: all 0.3s;
        }

        .logout-btn:hover {
            background: #c82333;
            transform: translateY(-1px);
        }

        .cart-item {
            display: flex;
            align-items: center;
        }

        .cart-link {
            padding: 8px;
            transition: transform 0.3s;
        }

        .cart-link:hover {
            transform: scale(1.1);
        }
    </style>

    <script src="boton.js"></script>

    <script>
        window.addEventListener('mouseover', initLandbot, { once: true });
        window.addEventListener('touchstart', initLandbot, { once: true });

        var myLandbot;

        function initLandbot() {
            if (!myLandbot) {
                var s = document.createElement('script');
                s.type = "module";
                s.async = true;

                s.addEventListener('load', function() {
                    var myLandbot = new Landbot.Livechat({
                        configUrl: 'https://storage.googleapis.com/landbot.online/v3/H-3165113-4UFHMK2UDLZ73JCK/index.json',
                    });
                });

                s.src = 'https://cdn.landbot.io/landbot-3/landbot-3.0.0.mjs';

                var x = document.getElementsByTagName('script')[0];
                x.parentNode.insertBefore(s, x);
            }
        }

        // Animación de entrada para mensajes
        document.addEventListener('DOMContentLoaded', function() {
            const mensajes = document.querySelectorAll('.mensaje-exito, .mensaje-error');
            mensajes.forEach(mensaje => {
                mensaje.style.opacity = '0';
                mensaje.style.transform = 'translateY(-10px)';
                
                setTimeout(() => {
                    mensaje.style.transition = 'all 0.5s ease';
                    mensaje.style.opacity = '1';
                    mensaje.style.transform = 'translateY(0)';
                }, 100);
            });
        });
    </script>
</body>
</html>