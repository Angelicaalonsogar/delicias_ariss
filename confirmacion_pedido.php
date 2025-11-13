<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: seccion.html");
    exit();
}

$pedido_id = $_GET['id'] ?? 0;

// Obtener información del pedido
$stmt = $pdo->prepare("
    SELECT p.*, u.nombre as usuario_nombre, u.email as usuario_email 
    FROM pedidos p 
    JOIN usuarios u ON p.usuario_id = u.id 
    WHERE p.id = ? AND p.usuario_id = ?
");
$stmt->execute([$pedido_id, $_SESSION['usuario_id']]);
$pedido = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pedido) {
    echo "<script>
        alert('Pedido no encontrado');
        window.location.href = 'servicios.php';
    </script>";
    exit();
}

// Obtener items del pedido con información del producto
$stmt_items = $pdo->prepare("
    SELECT pi.*, p.nombre as producto_nombre, p.imagen as producto_imagen, p.descripcion as producto_descripcion
    FROM pedidos_items pi 
    LEFT JOIN productos p ON pi.producto_id = p.id 
    WHERE pi.pedido_id = ?
    ORDER BY pi.id
");
$stmt_items->execute([$pedido_id]);
$items = $stmt_items->fetchAll(PDO::FETCH_ASSOC);

// Calcular total desde items por seguridad
$total_calculado = 0;
foreach ($items as $item) {
    $total_calculado += $item['subtotal'];
}

// Formatear datos
$fecha_pedido = date('d/m/Y H:i', strtotime($pedido['fecha_pedido']));
$numero_pedido = str_pad($pedido_id, 6, '0', STR_PAD_LEFT);
$estado_color = [
    'pendiente' => '#ff9800',
    'confirmado' => '#2196F3', 
    'preparando' => '#ff6a00',
    'listo' => '#4CAF50',
    'entregado' => '#2e7d32',
    'cancelado' => '#f44336'
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedido Confirmado - Delicias Ariss</title>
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
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .confirmation-container {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            max-width: 700px;
            width: 100%;
            text-align: center;
        }

        .success-icon {
            font-size: 4rem;
            color: #4CAF50;
            margin-bottom: 20px;
            animation: bounce 1s ease-in-out;
        }

        @keyframes bounce {
            0%, 20%, 60%, 100% { transform: translateY(0); }
            40% { transform: translateY(-10px); }
            80% { transform: translateY(-5px); }
        }

        h1 {
            color: #333;
            margin-bottom: 10px;
            font-size: 2.2rem;
        }

        .subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 1.1rem;
            line-height: 1.5;
        }

        .order-details {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 15px;
            margin: 25px 0;
            text-align: left;
            border: 2px solid #e9ecef;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            padding-bottom: 12px;
            border-bottom: 1px solid #dee2e6;
            align-items: center;
        }

        .detail-row:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }

        .detail-label {
            font-weight: bold;
            color: #555;
            min-width: 140px;
        }

        .detail-value {
            color: #333;
            text-align: right;
            flex: 1;
        }

        .total-amount {
            font-size: 1.8rem;
            font-weight: bold;
            color: #ff6a00;
        }

        .order-items {
            margin-top: 20px;
            background: white;
            padding: 20px;
            border-radius: 10px;
            border: 1px solid #e0e0e0;
        }

        .order-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
            padding: 12px 0;
            border-bottom: 1px dashed #eee;
        }

        .order-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }

        .item-info {
            flex: 1;
            text-align: left;
        }

        .item-name {
            font-weight: bold;
            color: #333;
            margin-bottom: 4px;
        }

        .item-details {
            color: #666;
            font-size: 0.9rem;
        }

        .item-price {
            font-weight: bold;
            color: #ff6a00;
            min-width: 100px;
            text-align: right;
        }

        .btn-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 30px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 15px 25px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 1rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, #ff6a00, #ffcb00);
            color: white;
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .whatsapp-btn {
            background: #25D366;
            color: white;
            margin-top: 15px;
            width: 100%;
        }

        .transfer-info {
            background: #e3f2fd;
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
            border-left: 4px solid #2196F3;
            text-align: left;
        }

        .transfer-info h4 {
            color: #1976D2;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .bank-details {
            background: white;
            padding: 15px;
            border-radius: 8px;
            margin: 10px 0;
            border: 1px solid #bbdefb;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 0.9rem;
        }

        .contact-info {
            background: #fff3e0;
            padding: 15px;
            border-radius: 10px;
            margin-top: 20px;
            text-align: center;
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
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e0e0e0;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 8px;
            transition: all 0.3s;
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
            top: 20px;
            left: 10%;
            right: 10%;
            height: 3px;
            background: #e0e0e0;
            z-index: 1;
        }

        @media (max-width: 768px) {
            .confirmation-container {
                padding: 25px 20px;
                margin: 10px;
            }
            
            .btn-group {
                grid-template-columns: 1fr;
            }
            
            .detail-row {
                flex-direction: column;
                align-items: flex-start;
                gap: 5px;
            }
            
            .detail-value {
                text-align: left;
            }
            
            .order-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }
            
            .item-price {
                text-align: left;
                min-width: auto;
            }
        }

        @media (max-width: 480px) {
            h1 {
                font-size: 1.8rem;
            }
            
            .success-icon {
                font-size: 3rem;
            }
            
            .order-details {
                padding: 15px;
            }
            
            .progress-bar {
                flex-direction: column;
                gap: 15px;
            }
            
            .progress-bar::before {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="confirmation-container">
        <div class="success-icon">
            <i class="fas fa-check-circle"></i>
        </div>
        
        <h1>¡Pedido Confirmado!</h1>
        <p class="subtitle">
            Gracias por tu compra, <strong><?php echo htmlspecialchars($pedido['usuario_nombre']); ?></strong><br>
            Tu pedido está siendo procesado y pronto estará en camino.
        </p>

        <!-- Barra de progreso del pedido -->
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
        
        <div class="order-details">
            <div class="detail-row">
                <span class="detail-label">Número de pedido:</span>
                <span class="detail-value">#<?php echo $numero_pedido; ?></span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Fecha y hora:</span>
                <span class="detail-value"><?php echo $fecha_pedido; ?></span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Total del pedido:</span>
                <span class="detail-value total-amount">$<?php echo number_format($pedido['total'], 2); ?></span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Método de pago:</span>
                <span class="detail-value">
                    <i class="fas fa-<?php echo $pedido['metodo_pago'] === 'efectivo' ? 'money-bill-wave' : ($pedido['metodo_pago'] === 'tarjeta' ? 'credit-card' : 'university'); ?>"></i>
                    <?php echo ucfirst($pedido['metodo_pago']); ?>
                </span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Estado actual:</span>
                <span class="detail-value">
                    <span class="status-badge" style="background: <?php echo $estado_color[$pedido['estado']]; ?>; color: white;">
                        <?php echo ucfirst($pedido['estado']); ?>
                    </span>
                </span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Dirección de entrega:</span>
                <span class="detail-value"><?php echo htmlspecialchars($pedido['direccion_entrega']); ?></span>
            </div>
            
            <?php if (!empty($pedido['telefono'])): ?>
            <div class="detail-row">
                <span class="detail-label">Teléfono de contacto:</span>
                <span class="detail-value"><?php echo htmlspecialchars($pedido['telefono']); ?></span>
            </div>
            <?php endif; ?>
            
            <?php if (!empty($items)): ?>
            <div class="order-items">
                <h4 style="margin-bottom: 15px; color: #333; text-align: center;">
                    <i class="fas fa-list"></i> Resumen de tu pedido
                </h4>
                <?php foreach ($items as $item): ?>
                <div class="order-item">
                    <div class="item-info">
                        <div class="item-name">
                            <?php echo htmlspecialchars($item['producto_nombre'] ?? 'Producto'); ?>
                        </div>
                        <div class="item-details">
                            Cantidad: <?php echo $item['cantidad']; ?> x $<?php echo number_format($item['precio_unitario'], 2); ?>
                        </div>
                    </div>
                    <div class="item-price">
                        $<?php echo number_format($item['subtotal'], 2); ?>
                    </div>
                </div>
                <?php endforeach; ?>
                
                <div class="order-item" style="border-top: 2px solid #ff6a00; padding-top: 15px; margin-top: 15px;">
                    <div class="item-info">
                        <div class="item-name" style="font-size: 1.1rem;">Total</div>
                    </div>
                    <div class="item-price" style="font-size: 1.2rem;">
                        $<?php echo number_format($pedido['total'], 2); ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Información específica por método de pago -->
        <?php if ($pedido['metodo_pago'] === 'transferencia'): ?>
        <div class="transfer-info">
            <h4><i class="fas fa-university"></i> Instrucciones para Transferencia</h4>
            <div class="bank-details">
                <strong>Realiza la transferencia por: $<?php echo number_format($pedido['total'], 2); ?></strong><br>
                <strong>Banco:</strong> BBVA<br>
                <strong>CLABE:</strong> 012 180 00123456789 1<br>
                <strong>Cuenta:</strong> 0123 4567 8910 1112<br>
                <strong>Beneficiario:</strong> Delicias Ariss S.A. de C.V.
            </div>
            <p style="margin: 10px 0; color: #1976D2;">
                <i class="fas fa-info-circle"></i> 
                <strong>Envía tu comprobante por WhatsApp para activar tu pedido</strong>
            </p>
        </div>
        <?php elseif ($pedido['metodo_pago'] === 'efectivo'): ?>
        <div style="background: #e8f5e8; padding: 15px; border-radius: 10px; margin-top: 15px; border-left: 4px solid #4CAF50;">
            <p style="margin: 0; color: #2e7d32;">
                <i class="fas fa-money-bill-wave"></i> 
                <strong>Paga en efectivo</strong> cuando recibas tu pedido. Ten el monto exacto preparado.
            </p>
        </div>
        <?php endif; ?>

        <div class="contact-info">
            <h4><i class="fas fa-clock"></i> Tiempo estimado de entrega</h4>
            <p style="margin: 10px 0; color: #666;">
                <strong>30-45 minutos</strong><br>
                <small>Puede variar según la demanda</small>
            </p>
        </div>

        <div class="btn-group">
            <a href="servicios.php" class="btn btn-primary">
                <i class="fas fa-utensils"></i> Hacer Otro Pedido
            </a>
            <a href="index.php" class="btn btn-secondary">
                <i class="fas fa-home"></i> Volver al Inicio
            </a>
        </div>

        <a href="https://wa.me/52734132373?text=Hola Delicias Ariss,%20acabo%20de%20hacer%20un%20pedido%20(#<?php echo $pedido_id; ?>)%20y%20me%20gustaría%20saber%20el%20estado.%20Mi%20nombre%20es%20<?php echo urlencode($pedido['usuario_nombre']); ?>." 
           class="btn whatsapp-btn" target="_blank">
            <i class="fab fa-whatsapp"></i> Consultar estado por WhatsApp
        </a>

        <?php if ($pedido['metodo_pago'] === 'transferencia'): ?>
        <a href="https://wa.me/527341323713?text=Hola,%20acabo%20de%20realizar%20la%20transferencia%20para%20mi%20pedido%20#<?php echo $pedido_id; ?>%20y%20quiero%20enviar%20el%20comprobante.%20Mi%20nombre%20es%20<?php echo urlencode($pedido['usuario_nombre']); ?>." 
           class="btn" style="background: #25D366; color: white; margin-top: 10px; width: 100%;" target="_blank">
            <i class="fab fa-whatsapp"></i> Enviar Comprobante de Transferencia
        </a>
        <?php endif; ?>
    </div>

    <script>
        // Limpiar carrito localStorage
        localStorage.removeItem('carrito');
        
        // Mostrar información de debug
        console.log('Pedido confirmado: #<?php echo $pedido_id; ?>');
        console.log('Estado: <?php echo $pedido['estado']; ?>');
        console.log('Método de pago: <?php echo $pedido['metodo_pago']; ?>');
        console.log('Total: $<?php echo number_format($pedido['total'], 2); ?>');
        
        // Animación de entrada
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.querySelector('.confirmation-container');
            container.style.opacity = '0';
            container.style.transform = 'translateY(20px)';
            
            setTimeout(() => {
                container.style.transition = 'all 0.5s ease';
                container.style.opacity = '1';
                container.style.transform = 'translateY(0)';
            }, 100);
        });
    </script>
</body>
</html>