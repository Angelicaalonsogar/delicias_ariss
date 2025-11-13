<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: seccion.html");
    exit();
}

$usuario_id = $_SESSION['usuario_id'];
$nombreUsuario = $_SESSION['usuario_nombre'];

// Obtener pedidos del usuario
try {
    $stmt = $pdo->prepare("
        SELECT p.*, 
               COUNT(pi.id) as total_items,
               SUM(pi.subtotal) as total_calculado
        FROM pedidos p 
        LEFT JOIN pedidos_items pi ON p.id = pi.pedido_id 
        WHERE p.usuario_id = ? 
        GROUP BY p.id 
        ORDER BY p.fecha_pedido DESC
    ");
    $stmt->execute([$usuario_id]);
    $pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $pedidos = [];
    error_log("Error al obtener pedidos: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Pedidos - Delicias Ariss</title>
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

        .pedidos-container {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .section-title {
            color: #333;
            margin-bottom: 25px;
            padding-bottom: 10px;
            border-bottom: 2px solid #ff6a00;
            font-size: 1.5rem;
        }

        .pedido-card {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            border-left: 4px solid #ff6a00;
            transition: transform 0.3s;
        }

        .pedido-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .pedido-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .pedido-numero {
            font-size: 1.2rem;
            font-weight: bold;
            color: #333;
        }

        .pedido-fecha {
            color: #666;
            font-size: 0.9rem;
        }

        .pedido-estado {
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 0.9rem;
        }

        .estado-pendiente { background: #fff3e0; color: #ff6a00; }
        .estado-confirmado { background: #e3f2fd; color: #1976d2; }
        .estado-preparando { background: #fff8e1; color: #ff8f00; }
        .estado-listo { background: #e8f5e8; color: #2e7d32; }
        .estado-entregado { background: #f3e5f5; color: #7b1fa2; }
        .estado-cancelado { background: #ffebee; color: #c62828; }

        .pedido-detalles {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 15px;
        }

        .detalle-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px dashed #eee;
        }

        .detalle-label {
            font-weight: bold;
            color: #555;
        }

        .detalle-valor {
            color: #333;
        }

        .pedido-total {
            text-align: right;
            font-size: 1.3rem;
            font-weight: bold;
            color: #ff6a00;
            margin-top: 10px;
        }

        .pedido-acciones {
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

        .btn-primary {
            background: #ff6a00;
            color: white;
        }

        .btn-whatsapp {
            background: #25D366;
            color: white;
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 3px 10px rgba(0,0,0,0.2);
        }

        .no-pedidos {
            text-align: center;
            padding: 40px;
            color: #666;
        }

        .no-pedidos i {
            font-size: 3rem;
            margin-bottom: 15px;
            color: #ddd;
        }

        .progress-bar {
            display: flex;
            justify-content: space-between;
            margin: 20px 0;
            position: relative;
        }

        .progress-step {
            text-align: center;
            flex: 1;
            position: relative;
            z-index: 2;
        }

        .step-icon {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: #e0e0e0;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 8px;
            transition: all 0.3s;
            font-size: 0.9rem;
        }

        .step-active .step-icon {
            background: #ff6a00;
            color: white;
        }

        .step-completed .step-icon {
            background: #4CAF50;
            color: white;
        }

        .progress-bar::before {
            content: '';
            position: absolute;
            top: 17px;
            left: 10%;
            right: 10%;
            height: 3px;
            background: #e0e0e0;
            z-index: 1;
        }

        @media (max-width: 768px) {
            .pedido-detalles {
                grid-template-columns: 1fr;
            }
            
            .pedido-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .progress-bar {
                flex-direction: column;
                gap: 15px;
            }
            
            .progress-bar::before {
                display: none;
            }
        }

        @media (max-width: 480px) {
            .container {
                padding: 10px;
            }
            
            .pedidos-container {
                padding: 20px 15px;
            }
            
            .pedido-acciones {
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
            <h1><i class="fas fa-clipboard-list"></i> Mis Pedidos</h1>
            <p>Hola <?php echo htmlspecialchars($nombreUsuario); ?>, aquí puedes consultar el estado de tus pedidos</p>
        </div>

        <div class="pedidos-container">
            <h2 class="section-title"><i class="fas fa-history"></i> Historial de Pedidos</h2>
            
            <?php if (!empty($pedidos)): ?>
                <?php foreach ($pedidos as $pedido): ?>
                    <?php
                    $fecha_pedido = date('d/m/Y H:i', strtotime($pedido['fecha_pedido']));
                    $numero_pedido = str_pad($pedido['id'], 6, '0', STR_PAD_LEFT);
                    $estado_clase = 'estado-' . $pedido['estado'];
                    ?>
                    
                    <div class="pedido-card">
                        <div class="pedido-header">
                            <div class="pedido-numero">
                                <i class="fas fa-receipt"></i> Pedido #<?php echo $numero_pedido; ?>
                            </div>
                            <div class="pedido-fecha">
                                <i class="fas fa-calendar"></i> <?php echo $fecha_pedido; ?>
                            </div>
                            <div class="pedido-estado <?php echo $estado_clase; ?>">
                                <?php echo ucfirst($pedido['estado']); ?>
                            </div>
                        </div>

                        <!-- Barra de progreso -->
                        <div class="progress-bar">
                            <?php
                            $estados = ['pendiente', 'confirmado', 'preparando', 'listo', 'entregado'];
                            $estado_actual = $pedido['estado'];
                            
                            foreach ($estados as $index => $estado) {
                                $clase = '';
                                if ($estado === $estado_actual) {
                                    $clase = 'step-active';
                                } elseif (array_search($estado, $estados) < array_search($estado_actual, $estados)) {
                                    $clase = 'step-completed';
                                }
                                
                                $iconos = [
                                    'pendiente' => 'fa-clock',
                                    'confirmado' => 'fa-check',
                                    'preparando' => 'fa-utensils',
                                    'listo' => 'fa-box',
                                    'entregado' => 'fa-truck'
                                ];
                                ?>
                                <div class="progress-step <?php echo $clase; ?>">
                                    <div class="step-icon">
                                        <i class="fas <?php echo $iconos[$estado]; ?>"></i>
                                    </div>
                                    <small><?php echo ucfirst($estado); ?></small>
                                </div>
                            <?php } ?>
                        </div>

                        <div class="pedido-detalles">
                            <div>
                                <div class="detalle-item">
                                    <span class="detalle-label">Método de pago:</span>
                                    <span class="detalle-valor">
                                        <i class="fas fa-<?php echo $pedido['metodo_pago'] === 'efectivo' ? 'money-bill-wave' : ($pedido['metodo_pago'] === 'tarjeta' ? 'credit-card' : 'university'); ?>"></i>
                                        <?php echo ucfirst($pedido['metodo_pago']); ?>
                                    </span>
                                </div>
                                <div class="detalle-item">
                                    <span class="detalle-label">Dirección:</span>
                                    <span class="detalle-valor"><?php echo htmlspecialchars($pedido['direccion_entrega']); ?></span>
                                </div>
                                <?php if (!empty($pedido['telefono'])): ?>
                                <div class="detalle-item">
                                    <span class="detalle-label">Teléfono:</span>
                                    <span class="detalle-valor"><?php echo htmlspecialchars($pedido['telefono']); ?></span>
                                </div>
                                <?php endif; ?>
                            </div>
                            <div>
                                <div class="detalle-item">
                                    <span class="detalle-label">Items:</span>
                                    <span class="detalle-valor"><?php echo $pedido['total_items']; ?> productos</span>
                                </div>
                                <?php if (!empty($pedido['notas'])): ?>
                                <div class="detalle-item">
                                    <span class="detalle-label">Notas:</span>
                                    <span class="detalle-valor"><?php echo htmlspecialchars($pedido['notas']); ?></span>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="pedido-total">
                            Total: $<?php echo number_format($pedido['total'], 2); ?>
                        </div>

                        <div class="pedido-acciones">
                            <a href="confirmacion_pedido.php?id=<?php echo $pedido['id']; ?>" class="btn btn-primary">
                                <i class="fas fa-eye"></i> Ver Detalles
                            </a>
                            <a href="https://wa.me/52734132373?text=Hola Delicias Ariss,%20me%20gustaría%20saber%20el%20estado%20de%20mi%20pedido%20(#<?php echo $pedido['id']; ?>)%20Mi%20nombre%20es%20<?php echo urlencode($nombreUsuario); ?>." 
                               class="btn btn-whatsapp" target="_blank">
                                <i class="fab fa-whatsapp"></i> Consultar por WhatsApp
                            </a>
                            <?php if ($pedido['estado'] === 'pendiente'): ?>
                            <a href="servicios.php" class="btn btn-secondary">
                                <i class="fas fa-plus"></i> Hacer Otro Pedido
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-pedidos">
                    <i class="fas fa-clipboard-list"></i>
                    <h3>No tienes pedidos aún</h3>
                    <p>Realiza tu primer pedido y aparecerá aquí</p>
                    <a href="servicios.php" class="btn btn-primary" style="margin-top: 15px;">
                        <i class="fas fa-utensils"></i> Hacer Mi Primer Pedido
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Animación de entrada
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.pedido-card');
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