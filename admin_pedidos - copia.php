<?php
session_start();
require 'conexion.php';

// Verificar si es administrador
if (!isset($_SESSION['es_admin']) || $_SESSION['es_admin'] != 1) {
    header("Location: index.php");
    exit();
}

// Obtener todos los pedidos con información de usuarios (CORREGIDO)
$stmt = $pdo->prepare("
    SELECT p.*, u.nombre as usuario_nombre, u.email as usuario_email
    FROM pedidos p 
    JOIN usuarios u ON p.usuario_id = u.id 
    ORDER BY p.fecha_pedido DESC
");
$stmt->execute();
$pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Obtener estadísticas
$stmt_stats = $pdo->prepare("
    SELECT 
        COUNT(*) as total_pedidos,
        SUM(CASE WHEN estado = 'pendiente' THEN 1 ELSE 0 END) as pendientes,
        SUM(CASE WHEN estado = 'preparando' THEN 1 ELSE 0 END) as preparando,
        SUM(CASE WHEN estado = 'listo' THEN 1 ELSE 0 END) as listos,
        SUM(CASE WHEN estado = 'entregado' THEN 1 ELSE 0 END) as entregados
    FROM pedidos
");
$stmt_stats->execute();
$stats = $stmt_stats->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrar Pedidos - Delicias Ariss</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }

        body {
            background: #f5f5f5;
            padding: 20px;
        }

        .admin-container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #eee;
        }

        h1 {
            color: #333;
            margin-bottom: 10px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            border-left: 4px solid;
        }

        .stat-pendiente { border-left-color: #ff9800; }
        .stat-preparando { border-left-color: #2196F3; }
        .stat-listo { border-left-color: #4CAF50; }
        .stat-entregado { border-left-color: #2e7d32; }

        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .pedido-item {
            background: white;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }

        .pedido-item:hover {
            border-color: #ff6a00;
            box-shadow: 0 5px 15px rgba(255,106,0,0.1);
        }

        .pedido-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .pedido-info h3 {
            color: #333;
            margin-bottom: 5px;
        }

        .pedido-meta {
            color: #666;
            font-size: 0.9rem;
        }

        .estado-badge {
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 0.9rem;
            color: white;
        }

        .estado-pendiente { background: #ff9800; }
        .estado-confirmado { background: #2196F3; }
        .estado-preparando { background: #ff6a00; }
        .estado-listo { background: #4CAF50; }
        .estado-entregado { background: #2e7d32; }
        .estado-cancelado { background: #f44336; }

        .pedido-details {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
            margin-bottom: 15px;
        }

        .cliente-info, .pedido-resumen {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
        }

        .cliente-info h4, .pedido-resumen h4 {
            margin-bottom: 10px;
            color: #333;
        }

        .estado-form {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
        }

        .estado-form select {
            padding: 10px 15px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            min-width: 150px;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-primary {
            background: #ff6a00;
            color: white;
        }

        .btn-primary:hover {
            background: #e55a00;
            transform: translateY(-2px);
        }

        .btn-whatsapp {
            background: #25D366;
            color: white;
        }

        .btn-whatsapp:hover {
            background: #1da851;
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background: #5a6268;
        }

        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
        }

        .empty-state {
            text-align: center;
            padding: 40px;
            color: #666;
        }

        .empty-state i {
            font-size: 4rem;
            margin-bottom: 20px;
            color: #ddd;
        }

        @media (max-width: 768px) {
            .pedido-details {
                grid-template-columns: 1fr;
            }
            
            .pedido-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .stats-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 480px) {
            .admin-container {
                padding: 15px;
            }
            
            .estado-form {
                flex-direction: column;
                width: 100%;
            }
            
            .estado-form select {
                width: 100%;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="header">
            <div>
                <h1><i class="fas fa-concierge-bell"></i> Panel de Administración</h1>
                <p>Gestiona los pedidos de Delicias Ariss</p>
            </div>
            <div class="actions">
                <a href="index.php" class="btn btn-secondary">
                    <i class="fas fa-home"></i> Volver al Sitio
                </a>
            </div>
        </div>

        <?php if (isset($_GET['success'])): ?>
        <div class="success-message">
            <i class="fas fa-check-circle"></i> Estado actualizado correctamente.
        </div>
        <?php endif; ?>

        <!-- Estadísticas -->
        <div class="stats-grid">
            <div class="stat-card stat-pendiente">
                <div class="stat-number"><?php echo $stats['pendientes']; ?></div>
                <div class="stat-label">Pendientes</div>
            </div>
            <div class="stat-card stat-preparando">
                <div class="stat-number"><?php echo $stats['preparando']; ?></div>
                <div class="stat-label">En Preparación</div>
            </div>
            <div class="stat-card stat-listo">
                <div class="stat-number"><?php echo $stats['listos']; ?></div>
                <div class="stat-label">Listos</div>
            </div>
            <div class="stat-card stat-entregado">
                <div class="stat-number"><?php echo $stats['entregados']; ?></div>
                <div class="stat-label">Entregados</div>
            </div>
        </div>

        <!-- Lista de Pedidos -->
        <h2 style="margin-bottom: 20px;">Pedidos Recientes</h2>
        
        <?php if (empty($pedidos)): ?>
        <div class="empty-state">
            <i class="fas fa-clipboard-list"></i>
            <h3>No hay pedidos aún</h3>
            <p>Los pedidos aparecerán aquí cuando los clientes realicen sus compras.</p>
        </div>
        <?php else: ?>
            <?php foreach ($pedidos as $pedido): ?>
            <div class="pedido-item">
                <div class="pedido-header">
                    <div class="pedido-info">
                        <h3>Pedido #<?php echo str_pad($pedido['id'], 6, '0', STR_PAD_LEFT); ?></h3>
                        <div class="pedido-meta">
                            <strong><?php echo htmlspecialchars($pedido['usuario_nombre']); ?></strong> • 
                            <?php echo date('d/m/Y H:i', strtotime($pedido['fecha_pedido'])); ?> • 
                            $<?php echo number_format($pedido['total'], 2); ?>
                        </div>
                    </div>
                    <span class="estado-badge estado-<?php echo $pedido['estado']; ?>">
                        <?php echo ucfirst($pedido['estado']); ?>
                    </span>
                </div>

                <div class="pedido-details">
                    <div class="cliente-info">
                        <h4><i class="fas fa-user"></i> Información del Cliente</h4>
                        <p><strong>Nombre:</strong> <?php echo htmlspecialchars($pedido['usuario_nombre']); ?></p>
                        <p><strong>Teléfono:</strong> <?php echo htmlspecialchars($pedido['telefono']); ?></p>
                        <p><strong>Dirección:</strong> <?php echo htmlspecialchars($pedido['direccion_entrega']); ?></p>
                        <?php if (!empty($pedido['notas'])): ?>
                        <p><strong>Notas:</strong> <?php echo htmlspecialchars($pedido['notas']); ?></p>
                        <?php endif; ?>
                    </div>
                    
                    <div class="pedido-resumen">
                        <h4><i class="fas fa-receipt"></i> Resumen</h4>
                        <p><strong>Método de pago:</strong> <?php echo ucfirst($pedido['metodo_pago']); ?></p>
                        <p><strong>Total:</strong> $<?php echo number_format($pedido['total'], 2); ?></p>
                        <p><strong>Estado actual:</strong> <?php echo ucfirst($pedido['estado']); ?></p>
                    </div>
                </div>

                <div class="estado-form">
                    <form action="actualizar_estado.php" method="POST" style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                        <input type="hidden" name="pedido_id" value="<?php echo $pedido['id']; ?>">
                        <select name="nuevo_estado" required>
                            <option value="pendiente" <?php echo $pedido['estado']=='pendiente'?'selected':''; ?>>🕒 Pendiente</option>
                            <option value="confirmado" <?php echo $pedido['estado']=='confirmado'?'selected':''; ?>>✅ Confirmado</option>
                            <option value="preparando" <?php echo $pedido['estado']=='preparando'?'selected':''; ?>>👨‍🍳 Preparando</option>
                            <option value="listo" <?php echo $pedido['estado']=='listo'?'selected':''; ?>>🎉 Listo</option>
                            <option value="entregado" <?php echo $pedido['estado']=='entregado'?'selected':''; ?>>🚚 Entregado</option>
                            <option value="cancelado" <?php echo $pedido['estado']=='cancelado'?'selected':''; ?>>❌ Cancelado</option>
                        </select>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-sync-alt"></i> Actualizar Estado
                        </button>
                    </form>

                    <a href="https://wa.me/52<?php echo preg_replace('/[^0-9]/', '', $pedido['telefono']); ?>?text=Hola <?php echo urlencode($pedido['usuario_nombre']); ?>,%20soy%20Delicias%20Ariss.%20Tu%20pedido%20#<?php echo $pedido['id']; ?>%20está%20en%20estado:%20<?php echo urlencode($pedido['estado']); ?>." 
                       class="btn btn-whatsapp" target="_blank">
                        <i class="fab fa-whatsapp"></i> Notificar por WhatsApp
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html>