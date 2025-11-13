<?php
session_start();
require 'conexion.php';

// Verificar si es administrador
if (!isset($_SESSION['es_admin']) || $_SESSION['es_admin'] != 1) {
    die("No autorizado");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pedido_id = $_POST['pedido_id'];
    $nuevo_estado = $_POST['nuevo_estado'];
    
    try {
        // Actualizar el estado del pedido
        $stmt = $pdo->prepare("UPDATE pedidos SET estado = ? WHERE id = ?");
        $stmt->execute([$nuevo_estado, $pedido_id]);
        
        // Registrar el cambio en un log (opcional)
        error_log("Pedido #$pedido_id actualizado a estado: $nuevo_estado - Admin: " . $_SESSION['usuario_nombre']);
        
        // Redirigir con mensaje de éxito
        header("Location: admin_pedidos.php?success=1");
        exit();
        
    } catch (PDOException $e) {
        // En caso de error
        error_log("Error al actualizar pedido #$pedido_id: " . $e->getMessage());
        header("Location: admin_pedidos.php?error=1");
        exit();
    }
} else {
    header("Location: admin_pedidos.php");
    exit();
}
?>