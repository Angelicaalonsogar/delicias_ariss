<?php
session_start();
require 'conexion.php';

header('Content-Type: application/json');

if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(['success' => false, 'message' => 'Debes iniciar sesión']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['foto_id'])) {
    $foto_id = intval($_POST['foto_id']);
    $usuario_id = $_SESSION['usuario_id'];
    
    try {
        // Verificar si la foto existe
        $stmt = $pdo->prepare("SELECT id FROM concurso_fotos WHERE id = ?");
        $stmt->execute([$foto_id]);
        
        if ($stmt->rowCount() === 0) {
            echo json_encode(['success' => false, 'message' => 'Foto no encontrada']);
            exit();
        }
        
        // Verificar si ya dio like
        $stmt = $pdo->prepare("SELECT id FROM foto_likes WHERE foto_id = ? AND usuario_id = ?");
        $stmt->execute([$foto_id, $usuario_id]);
        
        if ($stmt->rowCount() > 0) {
            // Quitar like
            $pdo->beginTransaction();
            
            $stmt = $pdo->prepare("DELETE FROM foto_likes WHERE foto_id = ? AND usuario_id = ?");
            $stmt->execute([$foto_id, $usuario_id]);
            
            $stmt = $pdo->prepare("UPDATE concurso_fotos SET likes_count = GREATEST(0, likes_count - 1) WHERE id = ?");
            $stmt->execute([$foto_id]);
            
            $pdo->commit();
            
            echo json_encode([
                'success' => true, 
                'action' => 'unlike', 
                'message' => 'Like removido'
            ]);
            
        } else {
            // Dar like
            $pdo->beginTransaction();
            
            $stmt = $pdo->prepare("INSERT INTO foto_likes (foto_id, usuario_id) VALUES (?, ?)");
            $stmt->execute([$foto_id, $usuario_id]);
            
            $stmt = $pdo->prepare("UPDATE concurso_fotos SET likes_count = likes_count + 1 WHERE id = ?");
            $stmt->execute([$foto_id]);
            
            $pdo->commit();
            
            echo json_encode([
                'success' => true, 
                'action' => 'like', 
                'message' => '¡Like agregado!'
            ]);
        }
        
    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Error en like_photo.php: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Error del servidor']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Datos inválidos']);
}
?>