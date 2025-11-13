<?php
// CONFIGURACIÓN DE BASE DE DATOS DIRECTA EN EL ARCHIVO
$host = 'localhost';
$dbname = 'mi_sitio'; // Cambia por tu nombre de BD
$username = 'root';
$password = '';

header('Content-Type: application/json');

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $stmt = $pdo->query("
        SELECT cf.*, u.nombre as usuario_nombre 
        FROM concurso_fotos cf 
        LEFT JOIN usuarios u ON cf.usuario_id = u.id 
        WHERE cf.estado = 'aprobada' 
        ORDER BY cf.likes DESC, cf.fecha_subida DESC 
        LIMIT 12
    ");

    $photos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($photos ?: []);
    
} catch (PDOException $e) {
    echo json_encode([]);
}
?>