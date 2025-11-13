<?php
session_start();
require 'conexion.php';

// Verificar si es administrador
if (!isset($_SESSION['es_admin']) || $_SESSION['es_admin'] != 1) {
    header("Location: index.php");
    exit();
}

// Marcar mensaje como leído
if (isset($_GET['marcar_leido'])) {
    $mensaje_id = $_GET['marcar_leido'];
    try {
        $stmt = $pdo->prepare("UPDATE mensajes_contacto SET leido = 1 WHERE id = ?");
        $stmt->execute([$mensaje_id]);
        header("Location: admin_mensajes.php?success=1");
        exit();
    } catch (PDOException $e) {
        error_log("Error al marcar mensaje como leído: " . $e->getMessage());
    }
}

// Eliminar mensaje
if (isset($_GET['eliminar'])) {
    $mensaje_id = $_GET['eliminar'];
    try {
        $stmt = $pdo->prepare("DELETE FROM mensajes_contacto WHERE id = ?");
        $stmt->execute([$mensaje_id]);
        header("Location: admin_mensajes.php?success=2");
        exit();
    } catch (PDOException $e) {
        error_log("Error al eliminar mensaje: " . $e->getMessage());
    }
}

// Responder mensaje
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['responder'])) {
    $mensaje_id = $_POST['mensaje_id'];
    $respuesta = trim($_POST['respuesta']);
    
    if (!empty($respuesta)) {
        try {
            $stmt = $pdo->prepare("UPDATE mensajes_contacto SET respuesta = ?, fecha_respuesta = NOW(), leido = 1 WHERE id = ?");
            $stmt->execute([$respuesta, $mensaje_id]);
            header("Location: admin_mensajes.php?success=3");
            exit();
        } catch (PDOException $e) {
            error_log("Error al responder mensaje: " . $e->getMessage());
        }
    }
}

// Obtener mensajes
try {
    $stmt = $pdo->query("
        SELECT * FROM mensajes_contacto 
        ORDER BY leido ASC, fecha_creacion DESC
    ");
    $mensajes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Contar mensajes no leídos
    $stmt_no_leidos = $pdo->query("SELECT COUNT(*) as total FROM mensajes_contacto WHERE leido = 0");
    $no_leidos = $stmt_no_leidos->fetch(PDO::FETCH_ASSOC);
    $total_no_leidos = $no_leidos['total'];
} catch (PDOException $e) {
    $mensajes = [];
    $total_no_leidos = 0;
    error_log("Error al obtener mensajes: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mensajes de Clientes - Admin</title>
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
            max-width: 1200px;
            margin: 0 auto;
        }

        .header {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .header h1 {
            color: #333;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .stat-label {
            color: #666;
            font-size: 0.9rem;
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
            border-left: 4px solid #28a745;
            transition: transform 0.3s;
        }

        .mensaje-card.no-leido {
            border-left-color: #dc3545;
            background: #fff5f5;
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

        .estado-leido { background: #d4edda; color: #155724; }
        .estado-no-leido { background: #f8d7da; color: #721c24; }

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
        }

        .respuesta-section {
            background: #e8f5e8;
            padding: 15px;
            border-radius: 8px;
            margin-top: 15px;
            border-left: 4px solid #28a745;
        }

        .respuesta-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .respuesta-label {
            font-weight: bold;
            color: #155724;
        }

        .respuesta-fecha {
            color: #2e7d32;
            font-size: 0.9rem;
        }

        .respuesta-texto {
            color: #2e7d32;
            line-height: 1.5;
        }

        .mensaje-acciones {
            display: flex;
            gap: 10px;
            margin-top: 15px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 8px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.9rem;
        }

        .btn-success { background: #28a745; color: white; }
        .btn-danger { background: #dc3545; color: white; }
        .btn-warning { background: #ffc107; color: #212529; }
        .btn-info { background: #17a2b8; color: white; }
        .btn-secondary { background: #6c757d; color: white; }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 3px 10px rgba(0,0,0,0.2);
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

        .form-respuesta {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-top: 15px;
            border: 2px solid #e9ecef;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
        }

        .form-control {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            resize: vertical;
            min-height: 100px;
        }

        .form-control:focus {
            outline: none;
            border-color: #28a745;
        }

        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
            text-align: center;
        }

        .nav-buttons {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .filtros {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .filtro-btn {
            padding: 8px 16px;
            border: 2px solid #ddd;
            background: white;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .filtro-btn.active {
            background: #007bff;
            color: white;
            border-color: #007bff;
        }

        .filtro-btn:hover {
            transform: translateY(-1px);
        }

        @media (max-width: 768px) {
            .mensaje-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .mensaje-acciones {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
            
            .nav-buttons {
                flex-direction: column;
            }
            
            .filtros {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-envelope"></i> Mensajes de Clientes</h1>
            <p>Gestiona los mensajes recibidos a través del formulario de contacto</p>
            
            <!-- Mostrar mensajes de éxito -->
            <?php if (isset($_GET['success'])): ?>
                <?php if ($_GET['success'] == 1): ?>
                    <div class="success-message">
                        <i class="fas fa-check-circle"></i> Mensaje marcado como leído
                    </div>
                <?php elseif ($_GET['success'] == 2): ?>
                    <div class="success-message">
                        <i class="fas fa-check-circle"></i> Mensaje eliminado correctamente
                    </div>
                <?php elseif ($_GET['success'] == 3): ?>
                    <div class="success-message">
                        <i class="fas fa-check-circle"></i> Respuesta enviada correctamente
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>

        <div class="stats">
            <div class="stat-card">
                <div class="stat-number"><?php echo count($mensajes); ?></div>
                <div class="stat-label">Total Mensajes</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" style="color: #dc3545;"><?php echo $total_no_leidos; ?></div>
                <div class="stat-label">No Leídos</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" style="color: #28a745;"><?php echo count($mensajes) - $total_no_leidos; ?></div>
                <div class="stat-label">Leídos</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" style="color: #17a2b8;">
                    <?php 
                    $con_respuesta = 0;
                    foreach ($mensajes as $mensaje) {
                        if (!empty($mensaje['respuesta'])) $con_respuesta++;
                    }
                    echo $con_respuesta;
                    ?>
                </div>
                <div class="stat-label">Con Respuesta</div>
            </div>
        </div>

        <div class="nav-buttons">
            <a href="index.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Volver al Inicio
            </a>
            <a href="admin_pedidos.php" class="btn btn-info">
                <i class="fas fa-clipboard-list"></i> Ver Pedidos
            </a>
        </div>

        <div class="mensajes-container">
            <?php if (!empty($mensajes)): ?>
                <?php foreach ($mensajes as $mensaje): ?>
                    <div class="mensaje-card <?php echo $mensaje['leido'] ? '' : 'no-leido'; ?>">
                        <div class="mensaje-header">
                            <div class="mensaje-info">
                                <h3><?php echo htmlspecialchars($mensaje['nombre']); ?></h3>
                                <div class="mensaje-meta">
                                    <i class="fas fa-envelope"></i> <?php echo htmlspecialchars($mensaje['email']); ?>
                                    <br>
                                    <i class="fas fa-clock"></i> <?php echo date('d/m/Y H:i', strtotime($mensaje['fecha_creacion'])); ?>
                                </div>
                            </div>
                            <div class="mensaje-estado <?php echo $mensaje['leido'] ? 'estado-leido' : 'estado-no-leido'; ?>">
                                <?php echo $mensaje['leido'] ? 'Leído' : 'No Leído'; ?>
                            </div>
                        </div>

                        <div class="mensaje-contenido">
                            <div class="mensaje-asunto">
                                <i class="fas fa-tag"></i> <?php echo htmlspecialchars($mensaje['asunto']); ?>
                            </div>
                            <div class="mensaje-texto">
                                <?php echo nl2br(htmlspecialchars($mensaje['mensaje'])); ?>
                            </div>
                        </div>

                        <?php if (!empty($mensaje['respuesta'])): ?>
                            <div class="respuesta-section">
                                <div class="respuesta-header">
                                    <span class="respuesta-label">
                                        <i class="fas fa-reply"></i> Tu respuesta:
                                    </span>
                                    <span class="respuesta-fecha">
                                        <?php echo date('d/m/Y H:i', strtotime($mensaje['fecha_respuesta'])); ?>
                                    </span>
                                </div>
                                <div class="respuesta-texto">
                                    <?php echo nl2br(htmlspecialchars($mensaje['respuesta'])); ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="mensaje-acciones">
                            <?php if (!$mensaje['leido']): ?>
                                <a href="admin_mensajes.php?marcar_leido=<?php echo $mensaje['id']; ?>" class="btn btn-success">
                                    <i class="fas fa-check"></i> Marcar como Leído
                                </a>
                            <?php endif; ?>
                            
                            <?php if (empty($mensaje['respuesta'])): ?>
                                <button type="button" class="btn btn-warning" onclick="mostrarFormRespuesta(<?php echo $mensaje['id']; ?>)">
                                    <i class="fas fa-reply"></i> Responder
                                </button>
                            <?php else: ?>
                                <button type="button" class="btn btn-info" onclick="mostrarFormRespuesta(<?php echo $mensaje['id']; ?>)">
                                    <i class="fas fa-edit"></i> Editar Respuesta
                                </button>
                            <?php endif; ?>
                            
                            <a href="admin_mensajes.php?eliminar=<?php echo $mensaje['id']; ?>" class="btn btn-danger" 
                               onclick="return confirm('¿Estás seguro de eliminar este mensaje?')">
                                <i class="fas fa-trash"></i> Eliminar
                            </a>
                        </div>

                        <!-- Formulario de respuesta (oculto inicialmente) -->
                        <div id="form-respuesta-<?php echo $mensaje['id']; ?>" class="form-respuesta" style="display: none;">
                            <form method="POST">
                                <input type="hidden" name="mensaje_id" value="<?php echo $mensaje['id']; ?>">
                                <div class="form-group">
                                    <label for="respuesta-<?php echo $mensaje['id']; ?>">
                                        <i class="fas fa-reply"></i> Escribe tu respuesta para <?php echo htmlspecialchars($mensaje['nombre']); ?>
                                    </label>
                                    <textarea name="respuesta" id="respuesta-<?php echo $mensaje['id']; ?>" 
                                              class="form-control" placeholder="Escribe aquí tu respuesta..." required><?php echo !empty($mensaje['respuesta']) ? htmlspecialchars($mensaje['respuesta']) : ''; ?></textarea>
                                </div>
                                <div class="mensaje-acciones">
                                    <button type="submit" name="responder" class="btn btn-success">
                                        <i class="fas fa-paper-plane"></i> <?php echo !empty($mensaje['respuesta']) ? 'Actualizar Respuesta' : 'Enviar Respuesta'; ?>
                                    </button>
                                    <button type="button" class="btn btn-secondary" onclick="ocultarFormRespuesta(<?php echo $mensaje['id']; ?>)">
                                        <i class="fas fa-times"></i> Cancelar
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-mensajes">
                    <i class="fas fa-envelope-open"></i>
                    <h3>No hay mensajes de contacto</h3>
                    <p>Los mensajes enviados por los clientes aparecerán aquí</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Mostrar/ocultar formulario de respuesta
        function mostrarFormRespuesta(mensajeId) {
            document.getElementById('form-respuesta-' + mensajeId).style.display = 'block';
            // Hacer scroll al formulario
            document.getElementById('form-respuesta-' + mensajeId).scrollIntoView({ 
                behavior: 'smooth',
                block: 'center'
            });
        }

        function ocultarFormRespuesta(mensajeId) {
            document.getElementById('form-respuesta-' + mensajeId).style.display = 'none';
        }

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

        // Auto-expand textarea
        document.addEventListener('input', function(e) {
            if (e.target.tagName.toLowerCase() === 'textarea') {
                e.target.style.height = 'auto';
                e.target.style.height = (e.target.scrollHeight) + 'px';
            }
        });
    </script>
</body>
</html>