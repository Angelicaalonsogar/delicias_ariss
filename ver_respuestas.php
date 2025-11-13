<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: seccion.html");
    exit();
}

$usuario_id = $_SESSION['usuario_id'];
$nombreUsuario = $_SESSION['usuario_nombre'];
$emailUsuario = $_SESSION['usuario_email'] ?? '';

// Obtener mensajes del usuario con respuestas
try {
    $stmt = $pdo->prepare("
        SELECT * FROM mensajes_contacto 
        WHERE email = ? 
        ORDER BY fecha_creacion DESC
    ");
    $stmt->execute([$emailUsuario]);
    $mensajes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $mensajes = [];
    error_log("Error al obtener mensajes del usuario: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Mensajes - Delicias Ariss</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
        }

        .header {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
        }

        .header h1 {
            color: #333;
            margin-bottom: 10px;
        }

        .mensajes-container {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .mensaje-card {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            border-left: 4px solid #007bff;
            transition: transform 0.3s;
        }

        .mensaje-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .mensaje-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .mensaje-info h3 {
            color: #333;
            margin-bottom: 5px;
        }

        .mensaje-meta {
            color: #666;
            font-size: 0.9rem;
        }

        .mensaje-estado {
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 0.8rem;
        }

        .estado-respondido { background: #d4edda; color: #155724; }
        .estado-pendiente { background: #fff3cd; color: #856404; }

        .mensaje-contenido {
            margin-bottom: 15px;
        }

        .mensaje-asunto {
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
            font-size: 1.1rem;
        }

        .mensaje-texto {
            color: #555;
            line-height: 1.5;
            background: white;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #e9ecef;
            margin-bottom: 15px;
        }

        .respuesta-section {
            background: #e8f5e8;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #28a745;
            margin-top: 15px;
        }

        .respuesta-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .respuesta-label {
            font-weight: bold;
            color: #155724;
            font-size: 1.1rem;
        }

        .respuesta-fecha {
            color: #2e7d32;
            font-size: 0.9rem;
        }

        .respuesta-texto {
            color: #2e7d32;
            line-height: 1.5;
            font-size: 1rem;
        }

        .no-respuesta {
            background: #fff3cd;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            color: #856404;
            border-left: 4px solid #ffc107;
        }

        .no-mensajes {
            text-align: center;
            padding: 40px;
            color: #666;
        }

        .no-mensajes i {
            font-size: 3rem;
            margin-bottom: 15px;
            color: #ddd;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            font-size: 1rem;
        }

        .btn-primary {
            background: #007bff;
            color: white;
        }

        .btn-success {
            background: #28a745;
            color: white;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .nav-buttons {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        @media (max-width: 768px) {
            .mensaje-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .nav-buttons {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-envelope"></i> Mis Mensajes</h1>
            <p>Hola <?php echo htmlspecialchars($nombreUsuario); ?>, aquí puedes ver las respuestas a tus mensajes</p>
        </div>

        <div class="nav-buttons">
            <a href="index.php" class="btn btn-primary">
                <i class="fas fa-arrow-left"></i> Volver al Inicio
            </a>
            <a href="contacto.php" class="btn btn-success">
                <i class="fas fa-paper-plane"></i> Enviar Nuevo Mensaje
            </a>
            <a href="mis_pedidos.php" class="btn" style="background: #6c757d; color: white;">
                <i class="fas fa-clipboard-list"></i> Mis Pedidos
            </a>
        </div>

        <div class="mensajes-container">
            <?php if (!empty($mensajes)): ?>
                <?php foreach ($mensajes as $mensaje): ?>
                    <div class="mensaje-card">
                        <div class="mensaje-header">
                            <div class="mensaje-info">
                                <h3>Mensaje enviado el <?php echo date('d/m/Y', strtotime($mensaje['fecha_creacion'])); ?></h3>
                                <div class="mensaje-meta">
                                    <strong>Asunto:</strong> <?php echo htmlspecialchars($mensaje['asunto']); ?>
                                </div>
                            </div>
                            <div class="mensaje-estado <?php echo !empty($mensaje['respuesta']) ? 'estado-respondido' : 'estado-pendiente'; ?>">
                                <?php echo !empty($mensaje['respuesta']) ? 'Respondido' : 'Pendiente'; ?>
                            </div>
                        </div>

                        <div class="mensaje-contenido">
                            <div class="mensaje-asunto">
                                <i class="fas fa-tag"></i> Tu mensaje:
                            </div>
                            <div class="mensaje-texto">
                                <?php echo nl2br(htmlspecialchars($mensaje['mensaje'])); ?>
                            </div>
                        </div>

                        <?php if (!empty($mensaje['respuesta'])): ?>
                            <div class="respuesta-section">
                                <div class="respuesta-header">
                                    <span class="respuesta-label">
                                        <i class="fas fa-reply"></i> Respuesta de Delicias Ariss:
                                    </span>
                                    <span class="respuesta-fecha">
                                        <?php echo date('d/m/Y H:i', strtotime($mensaje['fecha_respuesta'])); ?>
                                    </span>
                                </div>
                                <div class="respuesta-texto">
                                    <?php echo nl2br(htmlspecialchars($mensaje['respuesta'])); ?>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="no-respuesta">
                                <i class="fas fa-clock"></i> 
                                <strong>Tu mensaje está siendo revisado</strong>
                                <p>Te responderemos pronto. Gracias por tu paciencia.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-mensajes">
                    <i class="fas fa-envelope-open"></i>
                    <h3>No has enviado mensajes aún</h3>
                    <p>Envía tu primer mensaje a través del formulario de contacto</p>
                    <a href="contacto.php" class="btn btn-success" style="margin-top: 15px;">
                        <i class="fas fa-paper-plane"></i> Enviar Mi Primer Mensaje
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Animación de entrada
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.mensaje-card');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    card.style.transition = 'all 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });
    </script>
</body>
</html>