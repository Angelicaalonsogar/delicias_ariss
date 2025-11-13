<?php
session_start();
if (!isset($_SESSION['usuario_nombre'])) {
    header("Location: seccion.html");
    exit();
}

require 'conexion.php';

$nombreUsuario = $_SESSION['usuario_nombre'] ?? 'Invitado';
$usuario_id = $_SESSION['usuario_id'] ?? null;

// Obtener fotos del concurso
$fotos_concurso = [];
try {
    $stmt_fotos = $pdo->query("
        SELECT cf.*, u.nombre as usuario_nombre 
        FROM concurso_fotos cf 
        LEFT JOIN usuarios u ON cf.usuario_id = u.id 
        WHERE cf.estado = 'aprobada' 
        ORDER BY cf.likes_count DESC, cf.fecha_subida DESC 
        LIMIT 12
    ");
    $fotos_concurso = $stmt_fotos->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Error al cargar fotos del concurso: " . $e->getMessage());
}

// Verificar si el usuario ya dio like a cada foto
$fotos_con_likes = [];
foreach ($fotos_concurso as $foto) {
    $foto['user_has_liked'] = false;
    
    if ($usuario_id) {
        try {
            $stmt = $pdo->prepare("SELECT id FROM foto_likes WHERE foto_id = ? AND usuario_id = ?");
            $stmt->execute([$foto['id'], $usuario_id]);
            $foto['user_has_liked'] = $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            error_log("Error verificando like: " . $e->getMessage());
        }
    }
    
    $fotos_con_likes[] = $foto;
}
$fotos_concurso = $fotos_con_likes;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <title>Concurso de Fotos - Delicias Ariss</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Estilos específicos para la página del concurso */
        .concurso-hero {
            background: linear-gradient(135deg, #ff6a00, #ffcb00);
            padding: 80px 20px;
            text-align: center;
            color: #000;
        }

        .concurso-hero h1 {
            font-size: 3.5rem;
            font-weight: bold;
            margin-bottom: 20px;
            text-shadow: 3px 3px 6px rgba(255,255,255,0.5);
        }

        .concurso-hero p {
            font-size: 1.3rem;
            margin-bottom: 30px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .concurso-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        .concurso-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-bottom: 50px;
        }

        .concurso-info {
            background: #f8f9fa;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .concurso-rules {
            margin-bottom: 30px;
        }

        .concurso-rules h2 {
            color: #ff6a00;
            margin-bottom: 20px;
            font-size: 1.8rem;
        }

        .rules-list {
            list-style: none;
            padding: 0;
        }

        .rules-list li {
            padding: 15px 0;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            align-items: center;
            gap: 15px;
            font-size: 1.1rem;
        }

        .rules-list li:before {
            content: "🎯";
            font-size: 1.5rem;
        }

        .prize-section {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            margin-top: 20px;
        }

        .prize-section h3 {
            font-size: 1.5rem;
            margin-bottom: 10px;
        }

        .btn-concurso {
            background: #ff6a00;
            color: white;
            padding: 15px 40px;
            border: none;
            border-radius: 30px;
            font-size: 1.2rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
            margin-top: 20px;
        }

        .btn-concurso:hover {
            background: #e55a00;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(255,106,0,0.4);
        }

        .concurso-gallery {
            margin-top: 30px;
        }

        .gallery-title {
            text-align: center;
            font-size: 2.5rem;
            color: #333;
            margin-bottom: 40px;
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
        }

        .gallery-item {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            position: relative;
        }

        .gallery-item:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
        }

        .gallery-item img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .gallery-item:hover img {
            transform: scale(1.05);
        }

        .gallery-info {
            padding: 20px;
            text-align: center;
        }

        .gallery-info .user {
            font-weight: bold;
            color: #333;
            font-size: 1.1rem;
            margin-bottom: 5px;
        }

        .gallery-info .date {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 15px;
        }

        .winner-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: gold;
            color: black;
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 0.9rem;
            box-shadow: 0 4px 15px rgba(255,215,0,0.4);
            z-index: 2;
        }

        .no-photos {
            text-align: center;
            padding: 60px 20px;
            color: #666;
            grid-column: 1 / -1;
        }

        .no-photos h3 {
            font-size: 2rem;
            margin-bottom: 20px;
            color: #ff6a00;
        }

        .no-photos p {
            font-size: 1.1rem;
            margin-bottom: 30px;
        }

        .upload-section {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            padding: 50px;
            border-radius: 20px;
            text-align: center;
            margin-top: 40px;
        }

        .upload-section h2 {
            font-size: 2.2rem;
            margin-bottom: 20px;
        }

        /* Estilos para el sistema de likes */
        .like-section {
            margin: 15px 0;
        }

        .like-btn {
            background: #f8f9fa;
            border: 2px solid #e9ecef;
            border-radius: 25px;
            padding: 8px 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 1rem;
            margin: 0 auto;
        }

        .like-btn:hover {
            background: #fff5f5;
            border-color: #ff6a00;
            transform: scale(1.05);
        }

        .like-btn.liked {
            background: #fff5f5;
            border-color: #ff6a00;
            color: #ff6a00;
        }

        .like-btn.liked .like-icon {
            animation: heartBeat 0.6s ease;
        }

        .like-icon {
            font-size: 1.2rem;
            transition: transform 0.3s ease;
        }

        .like-count {
            font-weight: bold;
            color: #333;
            min-width: 20px;
            text-align: center;
        }

        .like-btn.liked .like-count {
            color: #ff6a00;
        }

        @keyframes heartBeat {
            0% { transform: scale(1); }
            25% { transform: scale(1.3); }
            50% { transform: scale(1); }
            75% { transform: scale(1.2); }
            100% { transform: scale(1); }
        }

        .like-message {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #28a745;
            color: white;
            padding: 15px 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            z-index: 1000;
            animation: slideInRight 0.5s ease;
        }

        .like-message.error {
            background: #dc3545;
        }

        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .description {
            font-style: italic;
            color: #555;
            margin-top: 10px;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #ff6a00;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .concurso-content {
                grid-template-columns: 1fr;
            }
            
            .concurso-hero h1 {
                font-size: 2.5rem;
            }
            
            .gallery-grid {
                grid-template-columns: 1fr;
            }
            
            .concurso-info {
                padding: 25px;
            }
        }

        /* Animaciones */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fadeInUp 0.6s ease-out;
        }

        /* Estadísticas del concurso */
        .stats-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 40px 0;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border: 2px solid #ff6a00;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #ff6a00;
            margin-bottom: 10px;
        }

        .stat-label {
            color: #666;
            font-size: 1rem;
        }
    </style>
</head>
<body>

    <!-- Header -->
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
            <li><a href="concurso.php" class="item" style="color: #ffcb00; font-weight: bold;">📸 CONCURSO</a></li>
            
            <!-- MIS PEDIDOS -->
            <li>
                <a href="mis_pedidos.php" class="item">MIS PEDIDOS</a>
            </li>

            <!-- MIS MENSAJES -->
            <?php if (isset($_SESSION['usuario_id'])): ?>
            <li>
                <a href="ver_respuestas.php" class="item">MIS MENSAJES</a>
            </li>
            <?php endif; ?>

            <!-- BOTONES DE ADMIN -->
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

            <!-- Usuario y acciones -->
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

    <!-- Hero Section del Concurso -->
    <section class="concurso-hero">
        <div class="concurso-container">
            <h1>🎉 CONCURSO DE FOTOS</h1>
            <p>¡Tómate una foto en nuestro local, compártela en redes sociales y gana un ENVÍO GRATIS!</p>
            <a href="#participar" class="btn-concurso">📸 PARTICIPAR AHORA</a>
        </div>
    </section>

    <!-- Estadísticas del Concurso -->
    <div class="concurso-container">
        <div class="stats-section">
            <div class="stat-card">
                <div class="stat-number"><?php echo count($fotos_concurso); ?></div>
                <div class="stat-label">Fotos Participando</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">3</div>
                <div class="stat-label">Ganadores Posibles</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">1000</div>
                <div class="stat-label">Likes para Ganar</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">🚚</div>
                <div class="stat-label">Envío Gratis</div>
            </div>
        </div>
    </div>

    <!-- Contenido Principal del Concurso -->
    <div class="concurso-container">
        <div class="concurso-content animate-fade-in">
            <div class="concurso-info">
                <div class="concurso-rules">
                    <h2>🎯 Cómo Participar</h2>
                    <ul class="rules-list">
                        <li>Visita nuestro local y tómate una foto</li>
                        <li>Sube la foto a tus redes sociales (Facebook/Instagram)</li>
                        <li>Etiquétanos @DeliciasAriss y usa #DeliciasArissConcurso</li>
                        <li>Si tu foto supera los 1000 me gusta</li>
                        <li>Las primeras 3 personas en lograrlo ganan</li>
                    </ul>
                </div>

                <div class="prize-section">
                    <h3>🏆 PREMIO ESPECIAL</h3>
                    <p>🚚 <strong>ENVÍO GRATIS</strong> en tu próximo pedido</p>
                    <p>+ Reconocimiento especial en nuestras redes</p>
                </div>

                <a href="blog.html" class="btn-concurso">📸 SUBIR MI FOTO</a>
            </div>

            <div class="concurso-gallery">
                <h2 class="gallery-title">📸 Fotos de Nuestros Clientes</h2>
                <p style="text-align: center; color: #666; margin-bottom: 30px;">
                    ¡Da like a tus fotos favoritas! ❤️
                </p>
                
                <div class="gallery-grid">
                    <?php if (!empty($fotos_concurso)): ?>
                        <?php foreach ($fotos_concurso as $foto): ?>
                            <div class="gallery-item animate-fade-in" data-foto-id="<?php echo $foto['id']; ?>">
                                <?php if ($foto['ganador']): ?>
                                    <div class="winner-badge">🏆 GANADOR</div>
                                <?php endif; ?>
                                <img src="<?php echo htmlspecialchars($foto['foto_url']); ?>" 
                                     alt="Foto de <?php echo htmlspecialchars($foto['usuario_nombre'] ?? 'Cliente'); ?>"
                                     onerror="this.src='imagenes/placeholder.jpg'">
                                <div class="gallery-info">
                                    <div class="user">👤 <?php echo htmlspecialchars($foto['usuario_nombre'] ?? 'Anónimo'); ?></div>
                                    
                                    <!-- BOTÓN DE LIKE -->
                                    <div class="like-section">
                                        <button class="like-btn <?php echo $foto['user_has_liked'] ? 'liked' : ''; ?>" 
                                                data-foto-id="<?php echo $foto['id']; ?>">
                                            <span class="like-icon">❤️</span>
                                            <span class="like-count"><?php echo $foto['likes_count'] ?? 0; ?></span>
                                        </button>
                                    </div>
                                    
                                    <div class="date">📅 <?php echo date('d/m/Y', strtotime($foto['fecha_subida'])); ?></div>
                                    <?php if (!empty($foto['descripcion'])): ?>
                                        <p class="description">"<?php echo htmlspecialchars($foto['descripcion']); ?>"</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="no-photos">
                            <h3>🎉 ¡Sé el primero en participar!</h3>
                            <p>Sube tu foto y podrás aparecer aquí como estrella del concurso</p>
                            <a href="blog.html" class="btn-concurso">📸 SUBIR MI FOTO</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Sección para subir fotos -->
        <div class="upload-section" id="participar">
            <h2>¿Listo para participar?</h2>
            <p>Ve a nuestra sección del blog y sube tu foto para entrar al concurso</p>
            <a href="blog.html" class="btn-concurso" style="background: white; color: #007bff;">
                📸 IR A SUBIR FOTO
            </a>
        </div>
    </div>

    <!-- Footer -->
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
        // Sistema de likes
        document.addEventListener('DOMContentLoaded', function() {
            const likeButtons = document.querySelectorAll('.like-btn');
            
            likeButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const fotoId = this.getAttribute('data-foto-id');
                    const likeCount = this.querySelector('.like-count');
                    const likeIcon = this.querySelector('.like-icon');
                    
                    // Animación inmediata
                    this.classList.toggle('liked');
                    
                    fetch('like_photo.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: `foto_id=${fotoId}`
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Actualizar contador
                            const currentCount = parseInt(likeCount.textContent);
                            if (data.action === 'like') {
                                likeCount.textContent = currentCount + 1;
                                showMessage('❤️ ¡Like agregado!', 'success');
                            } else {
                                likeCount.textContent = Math.max(0, currentCount - 1);
                                showMessage('💔 Like removido', 'info');
                            }
                            
                            // Animación del corazón
                            likeIcon.style.animation = 'none';
                            setTimeout(() => {
                                likeIcon.style.animation = 'heartBeat 0.6s ease';
                            }, 10);
                            
                        } else {
                            // Revertir cambio visual si hay error
                            this.classList.toggle('liked');
                            showMessage('❌ ' + data.message, 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        this.classList.toggle('liked');
                        showMessage('❌ Error de conexión', 'error');
                    });
                });
            });
            
            function showMessage(message, type = 'success') {
                // Remover mensaje anterior si existe
                const existingMessage = document.querySelector('.like-message');
                if (existingMessage) {
                    existingMessage.remove();
                }
                
                // Crear nuevo mensaje
                const messageDiv = document.createElement('div');
                messageDiv.className = `like-message ${type === 'error' ? 'error' : ''}`;
                messageDiv.textContent = message;
                
                document.body.appendChild(messageDiv);
                
                // Auto-remover después de 3 segundos
                setTimeout(() => {
                    messageDiv.style.animation = 'slideInRight 0.5s ease reverse';
                    setTimeout(() => {
                        messageDiv.remove();
                    }, 500);
                }, 3000);
            }
            
            // Verificar si el usuario está logueado para mostrar mensaje
            const likeSection = document.querySelector('.like-section');
            if (likeSection) {
                likeSection.addEventListener('click', function(e) {
                    if (e.target.classList.contains('like-btn')) {
                        <?php if (!isset($_SESSION['usuario_id'])): ?>
                        e.preventDefault();
                        showMessage('🔐 Inicia sesión para dar likes', 'error');
                        <?php endif; ?>
                    }
                });
            }

            // Animación de aparición suave
            const animatedElements = document.querySelectorAll('.animate-fade-in');
            animatedElements.forEach((element, index) => {
                element.style.animationDelay = `${index * 0.1}s`;
            });
        });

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