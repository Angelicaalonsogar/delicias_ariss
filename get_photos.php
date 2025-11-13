<?php
// CONFIGURACIÓN CON EL NOMBRE CORRECTO DE LA BD
$host = 'localhost';
$dbname = 'mi_sitio'; // ✅ Nombre corregido
$username = 'root';
$password = '';

header('Content-Type: application/json');

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Verificar si la tabla existe
    $table_check = $pdo->query("SHOW TABLES LIKE 'concurso_fotos'")->rowCount();
    
    if ($table_check > 0) {
        $stmt = $pdo->query("
            SELECT cf.*, u.nombre as usuario_nombre 
            FROM concurso_fotos cf 
            LEFT JOIN usuarios u ON cf.usuario_id = u.id 
            WHERE cf.estado = 'aprobada' 
            ORDER BY cf.likes DESC, cf.fecha_subida DESC 
            LIMIT 12
        ");

        $photos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Verificar que las fotos existen en el servidor
        foreach ($photos as &$photo) {
            if (!file_exists($photo['foto_url'])) {
                $photo['foto_url'] = 'imagenes/placeholder.jpg';
            }
        }
        
        echo json_encode($photos);
    } else {
        echo json_encode([]);
    }
    
} catch (PDOException $e) {
    // En caso de error, devolver array vacío
    echo json_encode([]);
}
?>
<style>
    .upload-section {
    background: #f9f9f9;
    padding: 20px;
    margin: 20px 0;
    border-radius: 10px;
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
}

.form-group input,
.form-group textarea {
    width: 100%;
    padding: 8px;
    border: 1px solid #ddd;
    border-radius: 5px;
}

.btn-submit {
    background: #ff6b6b;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.photo-gallery {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 15px;
    margin-top: 20px;
}

.photo-item {
    border: 1px solid #ddd;
    border-radius: 10px;
    overflow: hidden;
}

.photo-item img {
    width: 100%;
    height: 200px;
    object-fit: cover;
}

.photo-info {
    padding: 10px;
    background: white;
}

.winner-badge {
    background: gold;
    color: black;
    padding: 2px 8px;
    border-radius: 10px;
    font-weight: bold;
    font-size: 12px;
}
</style>