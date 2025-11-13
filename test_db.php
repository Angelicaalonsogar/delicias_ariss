<?php
// ARCHIVO DE PRUEBA - Verificar conexión y tabla
$host = 'localhost';
$dbname = 'mi_sitio'; // ✅ Nombre corregido
$username = 'root';
$password = '';

echo "<h2>🔍 Probando conexión a la base de datos</h2>";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ <strong>Conexión exitosa</strong> a la base de datos: <em>$dbname</em><br><br>";
    
    // Verificar tabla concurso_fotos
    $table_check = $pdo->query("SHOW TABLES LIKE 'concurso_fotos'")->rowCount();
    if ($table_check > 0) {
        echo "✅ <strong>Tabla 'concurso_fotos' existe</strong><br>";
        
        // Mostrar datos actuales
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM concurso_fotos");
        $count = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "📊 Fotos en la tabla: <strong>" . $count['total'] . "</strong><br>";
        
        // Mostrar últimas fotos
        $stmt = $pdo->query("SELECT id, foto_url, descripcion, fecha_subida FROM concurso_fotos ORDER BY id DESC LIMIT 5");
        $fotos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if (count($fotos) > 0) {
            echo "<br><strong>Últimas fotos subidas:</strong><br>";
            foreach ($fotos as $foto) {
                echo "- ID: {$foto['id']} | Fecha: {$foto['fecha_subida']} | Archivo: {$foto['foto_url']}<br>";
            }
        }
        
    } else {
        echo "❌ <strong>Tabla 'concurso_fotos' NO existe</strong><br>";
        echo "Ejecuta este SQL en phpMyAdmin:<br>";
        echo "<pre style='background: #f0f0f0; padding: 10px;'>";
        echo "CREATE TABLE concurso_fotos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    usuario_id INT,
    foto_url VARCHAR(255) NOT NULL,
    descripcion TEXT,
    likes INT DEFAULT 0,
    fecha_subida TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    estado ENUM('pendiente', 'aprobada', 'rechazada') DEFAULT 'pendiente',
    ganador BOOLEAN DEFAULT FALSE
);";
        echo "</pre>";
    }
    
} catch (PDOException $e) {
    echo "❌ <strong>Error de conexión:</strong> " . $e->getMessage() . "<br>";
    echo "Verifica que:<br>";
    echo "1. MySQL esté ejecutándose en XAMPP<br>";
    echo "2. La base de datos 'mi_sitio' exista<br>";
    echo "3. El usuario 'root' tenga acceso (password vacío)<br>";
}
?>