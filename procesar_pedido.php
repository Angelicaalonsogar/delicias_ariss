<?php
session_start();
require 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: servicios.php");
    exit();
}

if (!isset($_SESSION['usuario_id'])) {
    header("Location: seccion.html");
    exit();
}

try {
    // Obtener datos del formulario
    $usuario_id = $_SESSION['usuario_id'];
    $nombre = trim($_POST['nombre']);
    $telefono = trim($_POST['telefono']);
    $direccion = trim($_POST['direccion']);
    $notas = trim($_POST['notas'] ?? '');
    $metodo_pago = $_POST['metodo_pago'];
    $carrito = json_decode($_POST['carrito_json'], true);
    $total = floatval($_POST['total']);

    // Validaciones básicas
    if (empty($carrito) || $total <= 0) {
        throw new Exception("Carrito vacío o total inválido");
    }

    if (empty($telefono) || empty($direccion)) {
        throw new Exception("Teléfono y dirección son obligatorios");
    }

    // Iniciar transacción
    $pdo->beginTransaction();

    // Insertar pedido
    $stmt_pedido = $pdo->prepare("
        INSERT INTO pedidos (usuario_id, total, metodo_pago, direccion_entrega, telefono, notas) 
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $stmt_pedido->execute([$usuario_id, $total, $metodo_pago, $direccion, $telefono, $notas]);
    $pedido_id = $pdo->lastInsertId();

    // Insertar items del pedido
    $stmt_item = $pdo->prepare("
        INSERT INTO pedidos_items (pedido_id, producto_id, producto_nombre, cantidad, precio_unitario, subtotal) 
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    foreach ($carrito as $item) {
        $subtotal = $item['precio'] * $item['cantidad'];
        $stmt_item->execute([
            $pedido_id, 
            $item['id'], 
            $item['nombre'],
            $item['cantidad'], 
            $item['precio'], 
            $subtotal
        ]);
    }

    // Confirmar transacción
    $pdo->commit();

    // Preparar datos para la confirmación
    $_SESSION['ultimo_pedido'] = [
        'id' => $pedido_id,
        'total' => $total,
        'metodo_pago' => $metodo_pago,
        'direccion' => $direccion
    ];

    // Redirigir a confirmación
    header("Location: confirmacion_pedido.php?id=" . $pedido_id);
    exit();

} catch (Exception $e) {
    // Revertir transacción en caso de error
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    
    // Mostrar error
    echo "<script>
        alert('Error al procesar el pedido: " . addslashes($e->getMessage()) . "');
        window.history.back();
    </script>";
    exit();
}
?>