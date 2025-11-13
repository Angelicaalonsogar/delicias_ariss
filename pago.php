<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: seccion.html");
    exit();
}

require 'conexion.php';

$nombreUsuario = $_SESSION['usuario_nombre'];
$usuario_id = $_SESSION['usuario_id'];

// Obtener carrito del localStorage (se pasa por POST desde servicios.php)
$carrito = isset($_POST['carrito']) ? json_decode($_POST['carrito'], true) : [];
$total = isset($_POST['total']) ? floatval($_POST['total']) : 0;

// Si no hay carrito, redirigir al menú
if (empty($carrito)) {
    echo "<script>
        alert('Tu carrito está vacío');
        window.location.href = 'servicios.php';
    </script>";
    exit();
}

// Obtener información del usuario
$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->execute([$usuario_id]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Delicias Ariss</title>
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
            text-align: center;
        }

        .header h1 {
            color: #333;
            margin-bottom: 10px;
        }

        .checkout-grid {
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 20px;
        }

        @media (max-width: 968px) {
            .checkout-grid {
                grid-template-columns: 1fr;
            }
        }

        .form-section, .summary-section {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .section-title {
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #ff6a00;
            font-size: 1.5rem;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #555;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #ddd;
            border-radius: 10px;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        .form-control:focus {
            outline: none;
            border-color: #ff6a00;
        }

        .payment-methods {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 15px;
            margin: 20px 0;
        }

        .payment-method {
            text-align: center;
            padding: 20px 15px;
            border: 2px solid #ddd;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .payment-method:hover {
            border-color: #ff6a00;
            transform: translateY(-2px);
        }

        .payment-method.selected {
            border-color: #ff6a00;
            background: #fff3e0;
        }

        .payment-icon {
            font-size: 2rem;
            margin-bottom: 10px;
            color: #666;
        }

        .payment-method.selected .payment-icon {
            color: #ff6a00;
        }

        .order-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }

        .order-item:last-child {
            border-bottom: none;
        }

        .item-info h4 {
            color: #333;
            margin-bottom: 5px;
        }

        .item-quantity {
            color: #666;
            font-size: 0.9rem;
        }

        .item-price {
            font-weight: bold;
            color: #ff6a00;
        }

        .order-total {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px solid #eee;
            text-align: center;
        }

        .total-amount {
            font-size: 1.8rem;
            font-weight: bold;
            color: #ff6a00;
        }

        .btn-confirm {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #ff6a00, #ffcb00);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.2rem;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.3s;
            margin-top: 20px;
        }

        .btn-confirm:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 106, 0, 0.3);
        }

        .btn-back {
            display: inline-block;
            width: 100%;
            padding: 12px;
            background: #6c757d;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            text-align: center;
            text-decoration: none;
            margin-top: 10px;
            cursor: pointer;
        }

        .info-box {
            background: #e8f5e8;
            padding: 15px;
            border-radius: 10px;
            margin-top: 20px;
            border-left: 4px solid #4CAF50;
        }

        .card-details {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            margin-top: 10px;
            display: none;
        }

        .card-details.active {
            display: block;
        }

        .transfer-details {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 10px;
    margin-top: 10px;
    display: none;
}

.transfer-details.active {
    display: block;
}

.bank-info {
    background: white;
    padding: 15px;
    border-radius: 8px;
    border: 1px solid #e0e0e0;
    line-height: 1.8;
}

.bank-info strong {
    color: #333;
    min-width: 80px;
    display: inline-block;
}

.qr-code {
    text-align: center;
    margin: 15px 0;
}

.qr-code img {
    max-width: 200px;
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 10px;
    background: white;
}

        .qr-code {
            text-align: center;
            margin: 15px 0;
        }

        .qr-code img {
            max-width: 200px;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 10px;
            background: white;
        }

        .whatsapp-btn {
            background: #25D366;
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            justify-content: center;
            margin-top: 10px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-shopping-bag"></i> Finalizar Pedido</h1>
            <p>Hola <?php echo htmlspecialchars($nombreUsuario); ?>, estás a un paso de disfrutar de Delicias Ariss</p>
        </div>

        <div class="checkout-grid">
            <!-- Formulario de entrega y pago -->
            <div class="form-section">
                <h2 class="section-title"><i class="fas fa-truck"></i> Información de Entrega</h2>
                
                <form id="checkout-form" action="procesar_pedido.php" method="POST">
                    <div class="form-group">
                        <label for="nombre">Nombre completo *</label>
                        <input type="text" id="nombre" name="nombre" class="form-control" 
                               value="<?php echo htmlspecialchars($usuario['nombre'] ?? $nombreUsuario); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="telefono">Teléfono *</label>
                        <input type="tel" id="telefono" name="telefono" class="form-control" 
                               placeholder="Ej: 4441234567" required>
                    </div>

                    <div class="form-group">
                        <label for="direccion">Dirección de entrega *</label>
                        <textarea id="direccion" name="direccion" class="form-control" 
                                  rows="3" placeholder="Calle, número, colonia, referencia..." required></textarea>
                    </div>

                    <div class="form-group">
                        <label for="notas">Notas adicionales (opcional)</label>
                        <textarea id="notas" name="notas" class="form-control" 
                                  rows="2" placeholder="Instrucciones especiales para la entrega..."></textarea>
                    </div>

                    <h2 class="section-title"><i class="fas fa-credit-card"></i> Método de Pago</h2>
                    
                    <div class="payment-methods">
                        <div class="payment-method selected" data-method="efectivo">
                            <div class="payment-icon">
                                <i class="fas fa-money-bill-wave"></i>
                            </div>
                            <div>Efectivo</div>
                            <small>Paga al recibir</small>
                        </div>
                        <div class="payment-method" data-method="tarjeta">
                            <div class="payment-icon">
                                <i class="fas fa-credit-card"></i>
                            </div>
                            <div>Tarjeta</div>
                            <small>Pago en línea</small>
                        </div>
                        <div class="payment-method" data-method="transferencia">
                            <div class="payment-icon">
                                <i class="fas fa-university"></i>
                            </div>
                            <div>Transferencia</div>
                            <small>Pago bancario</small>
                        </div>
                    </div>

                    <!-- Detalles de tarjeta (se muestra solo cuando se selecciona tarjeta) -->
                    <div class="card-details" id="card-details">
                        <h4><i class="fas fa-credit-card"></i> Datos de la Tarjeta</h4>
                        <div class="form-group">
                            <label for="numero_tarjeta">Número de tarjeta *</label>
                            <input type="text" id="numero_tarjeta" name="numero_tarjeta" class="form-control" 
                                   placeholder="1234 5678 9012 3456" maxlength="19">
                        </div>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                            <div class="form-group">
                                <label for="fecha_vencimiento">Fecha vencimiento *</label>
                                <input type="text" id="fecha_vencimiento" name="fecha_vencimiento" class="form-control" 
                                       placeholder="MM/AA" maxlength="5">
                            </div>
                            <div class="form-group">
                                <label for="cvv">CVV *</label>
                                <input type="text" id="cvv" name="cvv" class="form-control" 
                                       placeholder="123" maxlength="3">
                            </div>
                        </div>
                    </div>

                    <!-- Detalles de transferencia (se muestra solo cuando se selecciona transferencia) -->
                    <div class="transfer-details" id="transfer-details">
                        <div class="info-box" style="background: #e3f2fd; border-left: 4px solid #2196F3;">
                            <h4><i class="fas fa-university"></i> Información para Transferencia Bancaria</h4>
                            <div style="margin-top: 15px;">
                                <div class="bank-info">
                                    <strong>Banco:</strong> BBVA<br>
                                    <strong>Nombre:</strong> Delicias Ariss S.A. de C.V.<br>
                                    <strong>CLABE:</strong> 012 180 00123456789 1<br>
                                    <strong>Cuenta:</strong> 0123 4567 8910 1112<br>
                                    <strong>RFC:</strong> DEL240101XXX
                                </div>
                                
                                <div style="margin-top: 15px; padding: 15px; background: #fff3e0; border-radius: 8px;">
                                    <strong><i class="fas fa-exclamation-circle"></i> Instrucciones importantes:</strong>
                                    <ul style="margin-top: 10px; padding-left: 20px;">
                                        <li>Realiza la transferencia por el monto exacto de <strong>$<?php echo number_format($total, 2); ?></strong></li>
                                        <li>Envía el comprobante por WhatsApp al <strong>52 734 132 3713</strong></li>
                                        <li>Tu pedido se procesará una vez confirmado el pago</li>
                                        <li>Tiempo de confirmación: 15-30 minutos</li>
                                        <li>Incluye el número de pedido en el concepto</li>
                                    </ul>
                                </div>
                                
                                <div style="margin-top: 15px; text-align: center;">
                                    <a href="https://wa.me/527341323713?text=Hola,%20acabo%20de%20realizar%20una%20transferencia%20para%20mi%20pedido%20y%20quiero%20enviar%20el%20comprobante." 
                                       class="whatsapp-btn" target="_blank">
                                        <i class="fab fa-whatsapp"></i> Enviar comprobante por WhatsApp
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="hidden" id="metodo_pago" name="metodo_pago" value="efectivo">
                    
                    <!-- Datos del carrito -->
                    <input type="hidden" name="carrito_json" value='<?php echo json_encode($carrito); ?>'>
                    <input type="hidden" name="total" value="<?php echo $total; ?>">
                    
                    <button type="submit" class="btn-confirm">
                        <i class="fas fa-check-circle"></i> Confirmar Pedido - $<?php echo number_format($total, 2); ?>
                    </button>
                    
                    <a href="servicios.php" class="btn-back">
                        <i class="fas fa-arrow-left"></i> Volver al Menú
                    </a>
                </form>
            </div>

            <!-- Resumen del pedido -->
            <div class="summary-section">
                <h2 class="section-title"><i class="fas fa-receipt"></i> Tu Pedido</h2>
                
                <div class="order-items">
                    <?php foreach ($carrito as $item): ?>
                    <div class="order-item">
                        <div class="item-info">
                            <h4><?php echo htmlspecialchars($item['nombre']); ?></h4>
                            <div class="item-quantity">Cantidad: <?php echo $item['cantidad']; ?></div>
                        </div>
                        <div class="item-price">
                            $<?php echo number_format($item['precio'] * $item['cantidad'], 2); ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="order-total">
                    <strong>Total: <span class="total-amount">$<?php echo number_format($total, 2); ?></span></strong>
                </div>

                <div class="info-box">
                    <h4><i class="fas fa-info-circle"></i> Información importante</h4>
                    <ul style="margin-top: 10px; padding-left: 20px; color: #2e7d32;">
                        <li>Tiempo de entrega: 30-45 minutos</li>
                        <li>Horario: Martes a Domingo</li>
                        <li>Pago seguro y protegido</li>
                        <li>¡Gracias por tu preferencia!</li>
                    </ul>
                </div>

                <!-- Información de contacto -->
                <div style="margin-top: 20px; padding: 15px; background: #fff3e0; border-radius: 10px;">
                    <h4><i class="fas fa-headset"></i> ¿Necesitas ayuda?</h4>
                    <p style="margin-top: 10px;">
                        <strong>WhatsApp:</strong> 52 734 132 373<br>
                        <strong>Horario:</strong> Martes a Domingo 3:00 PM - 1:00 AM
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Selección de método de pago
        document.querySelectorAll('.payment-method').forEach(method => {
            method.addEventListener('click', function() {
                document.querySelectorAll('.payment-method').forEach(m => {
                    m.classList.remove('selected');
                });
                this.classList.add('selected');
                
                const metodo = this.dataset.method;
                document.getElementById('metodo_pago').value = metodo;
                
                // Mostrar/ocultar detalles de tarjeta
                const cardDetails = document.getElementById('card-details');
                if (metodo === 'tarjeta') {
                    cardDetails.classList.add('active');
                } else {
                    cardDetails.classList.remove('active');
                }
                
                // Mostrar/ocultar detalles de transferencia
                const transferDetails = document.getElementById('transfer-details');
                if (metodo === 'transferencia') {
                    transferDetails.classList.add('active');
                } else {
                    transferDetails.classList.remove('active');
                }
            });
        });

        // Formatear número de tarjeta
        document.getElementById('numero_tarjeta')?.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\s+/g, '').replace(/[^0-9]/gi, '');
            let formattedValue = value.match(/.{1,4}/g)?.join(' ');
            if (formattedValue) {
                e.target.value = formattedValue;
            }
        });

        // Formatear fecha de vencimiento
        document.getElementById('fecha_vencimiento')?.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\//g, '').replace(/[^0-9]/gi, '');
            if (value.length >= 2) {
                e.target.value = value.substring(0, 2) + '/' + value.substring(2, 4);
            }
        });

        // Solo números para CVV
        document.getElementById('cvv')?.addEventListener('input', function(e) {
            e.target.value = e.target.value.replace(/[^0-9]/gi, '');
        });

        // Validación del formulario
        document.getElementById('checkout-form').addEventListener('submit', function(e) {
            const telefono = document.getElementById('telefono').value;
            const direccion = document.getElementById('direccion').value;
            const metodoPago = document.getElementById('metodo_pago').value;
            
            if (!telefono || !direccion) {
                e.preventDefault();
                alert('Por favor completa todos los campos obligatorios.');
                return;
            }
            
            // Validar tarjeta si se seleccionó ese método
            if (metodoPago === 'tarjeta') {
                const numeroTarjeta = document.getElementById('numero_tarjeta').value;
                const fechaVencimiento = document.getElementById('fecha_vencimiento').value;
                const cvv = document.getElementById('cvv').value;
                
                if (!numeroTarjeta || !fechaVencimiento || !cvv) {
                    e.preventDefault();
                    alert('Por favor completa todos los datos de la tarjeta.');
                    return;
                }
            }
            
            // Mensaje especial para transferencia
            if (metodoPago === 'transferencia') {
                const confirmacion = confirm(
                    '⚠️ MÉTODO DE PAGO: TRANSFERENCIA BANCARIA\n\n' +
                    '• Realiza la transferencia por el monto exacto: $<?php echo number_format($total, 2); ?>\n' +
                    '• Envía el comprobante por WhatsApp al 52 734 132 373\n' +
                    '• Tu pedido se procesará al confirmar el pago\n' +
                    '• Tiempo de confirmación: 15-30 minutos\n\n' +
                    '¿Confirmas que realizarás la transferencia?'
                );
                
                if (!confirmacion) {
                    e.preventDefault();
                    return;
                }
            }
            
            // Mostrar confirmación final
            if (!confirm('¿Estás seguro de confirmar tu pedido?\n\nTotal: $<?php echo number_format($total, 2); ?>')) {
                e.preventDefault();
            }
        });

        // Mostrar instrucciones según el método de pago seleccionado
        function mostrarInstruccionesPago() {
            const metodoPago = document.getElementById('metodo_pago').value;
            const instrucciones = document.getElementById('instrucciones-pago');
            
            if (metodoPago === 'efectivo') {
                instrucciones.innerHTML = 'Paga en efectivo cuando recibas tu pedido.';
            } else if (metodoPago === 'tarjeta') {
                instrucciones.innerHTML = 'Procesaremos tu pago de forma segura.';
            } else if (metodoPago === 'transferencia') {
                instrucciones.innerHTML = 'Realiza la transferencia y envía el comprobante.';
            }
        }

        // Inicializar
        document.addEventListener('DOMContentLoaded', function() {
            mostrarInstruccionesPago();
        });
    </script>
</body>
</html>