<?php
session_start();
if (!isset($_SESSION['usuario_nombre'])) {
    header("Location: seccion.html");
    exit();
}

// ✅ AGREGADO: Conexión a la base de datos
require 'conexion.php';

// Guardamos el nombre del usuario
$nombreUsuario = $_SESSION['usuario_nombre'] ?? 'Invitado';
$usuario_id = $_SESSION['usuario_id'] ?? null;

// ✅ AGREGADO: Obtener número de pedidos pendientes (CORREGIDO)
$total_pendientes = 0;
if ($usuario_id) {
    try {
        $stmt_pendientes = $pdo->prepare("
            SELECT COUNT(*) as total_pendientes 
            FROM pedidos 
            WHERE usuario_id = ? AND estado IN ('pendiente', 'confirmado', 'preparando')
        ");
        $stmt_pendientes->execute([$usuario_id]);
        $pendientes = $stmt_pendientes->fetch(PDO::FETCH_ASSOC);
        $total_pendientes = $pendientes['total_pendientes'] ?? 0;
    } catch (PDOException $e) {
        $total_pendientes = 0;
        error_log("Error al contar pedidos pendientes: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <title>Delicias Ariss - Inicio</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css" />
    <link rel="stylesheet" href="style.css">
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

        <style>
.menu {
    display: flex;
    align-items: center;
    gap: 15px;
    list-style: none;
    flex-wrap: wrap;
}

.menu li {
    display: flex;
    align-items: center;
}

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

/* Para pantallas pequeñas */
@media (max-width: 768px) {
    .menu {
        gap: 8px;
    }
    
    .user-actions {
        flex-direction: column;
        gap: 5px;
    }
    
    .user-name {
        font-size: 12px;
    }
}
</style>

<ul class="menu">
    <li><a href="index.php" class="item">INICIO</a></li>
    <li><a href="servicios.php" class="item">MENÚ</a></li>
    <li><a href="blog.html" class="item">BLOG</a></li>
    <li><a href="contacto.php" class="item">CONTACTO</a></li>
    <!-- NUEVO: CONCURSO DE FOTOS (PÁGINA SEPARADA) -->
    <li><a href="concurso.php" class="item" style="color: #ffcb00; font-weight: bold;">📸 CONCURSO</a></li>
    
    <!-- MIS PEDIDOS -->
    <li>
        <a href="mis_pedidos.php" class="item">
            MIS PEDIDOS 
            <?php if ($total_pendientes > 0): ?>
            <span style="background: #ff6a00; color: white; padding: 2px 8px; border-radius: 10px; font-size: 0.8rem; margin-left: 5px;">
                <?php echo $total_pendientes; ?>
            </span>
            <?php endif; ?>
        </a>
    </li>

    <!-- MIS MENSAJES (para usuarios normales) -->
    <?php if (isset($_SESSION['usuario_id'])): ?>
    <li>
        <a href="ver_respuestas.php" class="item">MIS MENSAJES</a>
    </li>
    <?php endif; ?>

    <!-- BOTONES DE ADMIN (separados) -->
    <?php if (isset($_SESSION['es_admin']) && $_SESSION['es_admin'] == 1): ?>
    <li>
        <a href="admin_pedidos.php" class="item" style="color: #ff6a00; font-weight: bold;">
            <i class="fas fa-cog"></i> PANEL ADMIN
        </a>
    </li>
    <li>
        <a href="admin_mensajes.php" class="item" style="color: #28a745; font-weight: bold;">
            <i class="fas fa-envelope"></i> MENSAJES CLIENTES
        </a>
    </li>
    <?php endif; ?>

    <!-- Usuario y acciones en contenedor unificado -->
    <li class="user-actions">
        <div class="user-info">
            <img src="imagenes/mono.jpg" alt="Usuario" width="35" height="35" style="border-radius:50%;">
            <span class="user-name"><?php echo htmlspecialchars($nombreUsuario); ?></span>
        </div>
        <div class="action-buttons">
            <a href="logout.php" class="btn logout-btn">
                <i class="fas fa-sign-out-alt"></i> Salir
            </a>
        </div>
    </li>

    <!-- Carrito -->
    <li class="cart-item">
        <a href="servicios.php" class="cart-link">
            <img src="imagenes/carrito.jpg" alt="Carrito" width="35" height="35">
        </a>
    </li>

    <!-- Horario -->
    <li><a href="#horario" class="btn">Horario</a></li>

    <!-- Modo oscuro -->
    <li>
        <button class="switch" id="switch">
            <span class="fas fa-sun"></span>
            <span class="fas fa-moon"></span>
        </button>
    </li>
</ul>
    </header>

    <div class="header-container">
        <div class="swiper mySwiper-1">
            <div class="swiper-wrapper">

                <div class="swiper-slide">
                    <div class="slider">
                        <div class="slider-txt">
                            <h1>Comida rapida</h1>
                            <p>
                                Rápido, fresco y lleno de sabor: aquí encuentras la comida que te da energía, te hace
                                sonreír y convierte cualquier pausa en un momento delicioso.
                            </p>
                            <div class="botones">
                                <a href="#informes" class="btn-1">INFORMES</a>
                                <a href="servicios.php" class="btn-1">MENU</a>
                            </div>
                        </div>
                        <div class="slider-img">
                            <img src="imagenes/nueva.png" alt="">
                        </div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="slider">
                        <div class="slider-txt">
                            <h1>SIEMPRE A TU DISPOSICION</h1>
                            <p>
                                Disfruta nuestras hamburguesas, papas y salchipapas, hechas con ingredientes frescos y
                                llenas de sabor que siempre te dejan con ganas de más.
                            </p>
                            <div class="botones">
                                <a href="#informes" class="btn-1">INFORMES</a>
                                <a href="servicios.php" class="btn-1">MENU</a>
                            </div>
                        </div>
                        <div class="slider-img">
                            <img src="imagenes/papas.png" alt="">
                        </div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="slider">
                        <div class="slider-txt">
                            <h1>25 AÑOS DE EXPERIENCIA</h1>
                            <p>
                                Con más de 25 años de experiencia, preparamos hamburguesas, papas y salchipapas con
                                ingredientes frescos y de calidad. Disfruta de nuestros sabores únicos y descubre por
                                qué seguimos siendo la elección favorita de quienes aman la comida rápida.
                            </p>
                            <div class="botones">
                                <a href="#informes" class="btn-1">INFORMES</a>
                                <a href="servicios.php" class="btn-1">MENU</a>
                            </div>
                        </div>
                        <div class="slider-img">
                            <img src="imagenes/iniciohamburguesa.png" alt="">
                        </div>
                    </div>
                </div>

            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-pagination"></div>
        </div>
    </div>

    <section class="saludo-section">
        <div class="saludo-usuario">
            Bienvenido, <?php echo htmlspecialchars($nombreUsuario); ?> 👋
        </div>
    </section>

    <style>
    .saludo-section {
        display: flex;
        justify-content: center;
        margin: 20px 0;
    }

    .saludo-usuario {
        background: linear-gradient(135deg, #ff6a00, #ffcb00);
        color: #000000;
        font-size: 1.5rem;
        font-weight: 700;
        padding: 15px 30px;
        border-radius: 20px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        animation: fadeIn 1s ease-in-out;
        transition: transform 0.3s ease;
    }

    .saludo-usuario:hover {
        transform: scale(1.05);
    }

    @keyframes fadeIn {
        from {opacity: 0; transform: translateY(-20px);}
        to {opacity: 1; transform: translateY(0);}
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

    <main class="Servicios">
        <div class="tabs container">
            <input type="radio" name="tabs" id="tab1" checked="checked" class="tabInput" value="1">
            <label for="tab1">Hamburgesas</label>
            <div class="tab">

                <div class="swiper mySwiper-2" id="swiper1">
                    <div class="swiper-wrapper">

                        <div class="swiper-slide">
                            <div class="Servicios">
                                <div class="Servicios-img">
                                    <h4>$150</h4>
                                    <img src="imagenes/piña.png" alt="">
                                </div>
                                <div class="Servicios-txt">
                                    <h4>hamburguesa hawaiana</h4>
                                    <p>Ingredientes: tocino, piña, lechuga, jitomate, cebolla morada, queso amarillo y chile en vinagre.</p>
                                </div>
                            </div>
                        </div>

                        <div class="swiper-slide">
                            <div class="Servicios">
                                <div class="Servicios-img">
                                    <h4>$150</h4>
                                    <img src="imagenes/arrachera.png" alt="">
                                </div>
                                <div class="Servicios-txt">
                                    <h4>Hamburguesa de Arrachera</h4>
                                    <p>Ingredientes: lechuga, jitomate, cebolla morada, queso amarillo y chile en vinagre.</p>
                                </div>
                            </div>
                        </div>

                        <div class="swiper-slide">
                            <div class="Servicios">
                                <div class="Servicios-img">
                                    <h4>$120</h4>
                                    <img src="imagenes/sencilla.png" alt="">
                                </div>
                                <div class="Servicios-txt">
                                    <h4>Hamburguesa Sencilla</h4>
                                    <p>lechuga, jitomate, cebolla morada y queso amarillo.</p>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                </div>
            </div>

            <input type="radio" name="tabs" id="tab2" class="tabInput" value="2">
            <label for="tab2">Papas</label>
            <div class="tab">

                <div class="swiper mySwiper-2" id="swiper2">
                    <div class="swiper-wrapper">

                        <div class="swiper-slide">
                            <div class="Servicios">
                                <div class="Servicios-img">
                                    <h4>$90</h4>
                                    <img src="imagenes/papas2.png" alt="">
                                </div>
                                <div class="Servicios-txt">
                                    <h4>Papas a la francesa</h4>
                                    <p>Incluye 1/4 de papas a la francesa. Aderezos aparte.</p>
                                </div>
                            </div>
                        </div>

                        <div class="swiper-slide">
                            <div class="Servicios">
                                <div class="Servicios-img">
                                    <h4>$110</h4>
                                    <img src="imagenes/salchipapas.png" alt="">
                                </div>
                                <div class="Servicios-txt">
                                    <h4>Salchipapas</h4>
                                    <p>Incluyen 1/4 de papas a la francesa y 2 salchichas. Aderezos aparte.</p>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                </div>
            </div>
        </div>
    </main>

    <section class="info container">
        <div class="info-img">
            <img src="imagenes/logo comida.jpg" alt="">
        </div>

        <div class="info-txt" id="informes" style="text-align: justify; line-height: 1.6;">
            <h2>INFORMACION</h2>
            <p>
                En Delicias Ariss, estamos ubicados en Avenida Salk 1925, entre las calles de Edison y Marconi, a pocos
                pasos de Lucarios Pizza. Con más de 25 años de experiencia en la preparación de hamburguesas deliciosas,
                nos hemos ganado la preferencia de nuestros clientes gracias a nuestro sabor auténtico y calidad
                excepcional.
                <br><br>
                Aunque nuestro menú es limitado, nos enfocamos en lo que mejor sabemos hacer: preparar hamburguesas
                irresistibles con ingredientes frescos y una sazón que te hace regresar siempre. Cada bocado es una
                explosión de sabor, hecho con pasión y dedicación.
                <br><br>
                Te invitamos a visitar Delicias Ariss y disfrutar de un sabor único. ¡Te esperamos con el mejor sabor de
                la zona!
            </p>

            <a href="Blog.html" class="btn-2">Promos</a>
        </div>
    </section>

    <section class="horario">
        <div class="horario-info container" id="horario">
            <h2>Horario</h2>
            <div class="horario-txt">
                <div class="txt">
                    <h4>Direccion</h4>
                    <p>SALK 1925 COL PROGRESO, SAN LUIS POTOSI, 78370</p>
                </div>

                <div class="txt">
                    <h4>Horario</h4>
                    <p>Martes - Viernes 05:00 pm - 11:59 pm</p>
                    <p>Sabado - Domingo 03:00 pm - 01:00 am</p>
                    <p>Lunes Cerrado</p>
                </div>

                <div class="txt">
                    <a href="http://wa.me/4444908644">
                        <h4>Teléfonos</h4>
                        <p>444-938-2866</p>
                        <p>444-420-8544</p>
                    </a>
                </div>

                <div class="txt">
                    <h4>Correo Electronico</h4>
                    <p>deliciasariss@.com.mx</p>
                    <p>delicias@outlook.com</p>
                </div>
                
                <div class="txt">
                    <h4>Redes Sociales</h4>
                    <div class="socials">
                        <a href="http://wa.me/4444908644" class="social" aria-label="WhatsApp">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                        <a href="https://www.facebook.com/Reymsaa/" class="social" aria-label="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section>
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1848.0294446854725!2d-100.94895248385984!3d22.123730294757802!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x842aa245ed24e4fb%3A0x624a2f0ce737b93d!2sAv%20Salk%201925%2C%20Progreso%2C%2078370%20San%20Luis%20Potos%C3%AD%2C%20S.L.P.!5e0!3m2!1ses-419!2smx!4v1759522341817!5m2!1ses-419!2smx"
            width="100%" height="500" style="border:0;" allowfullscreen="" loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"></iframe>
    </section>

    <footer class="footer container">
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

    <script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>
    <script src="script1.js"></script>
    <script src="boton.js"></script>

    <script>
        window.addEventListener('mouseover', initLandbot, { once: true });
        window.addEventListener('touchstart', initLandbot, { once: true });
        var myLandbot;
        function initLandbot() {
            if (!myLandbot) {
                var s = document.createElement('script');
                s.type = "module"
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
    </script>
</body>
</html>