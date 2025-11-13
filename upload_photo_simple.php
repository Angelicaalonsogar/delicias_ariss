<?php
session_start();

// CONFIGURACIÓN DE BASE DE DATOS DIRECTA EN EL ARCHIVO
$host = 'localhost';
$dbname = 'mi_sitio'; // Cambia por tu nombre de BD
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

// Para pruebas, usar usuario temporal
if (!isset($_SESSION['usuario_id'])) {
    $_SESSION['usuario_id'] = 1;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['foto'])) {
    $usuario_id = $_SESSION['usuario_id'];
    $descripcion = $_POST['descripcion'] ?? '';
    
    // Configuración de la subida
    $directorio = "uploads/concurso/";
    if (!is_dir($directorio)) {
        mkdir($directorio, 0777, true);
    }
    
    $nombre_original = basename($_FILES['foto']['name']);
    $extension = pathinfo($nombre_original, PATHINFO_EXTENSION);
    $nombre_archivo = time() . '_' . uniqid() . '.' . $extension;
    $ruta_completa = $directorio . $nombre_archivo;
    
    // Validar tipo de archivo
    $tipo_permitido = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $tipo_archivo = $_FILES['foto']['type'];
    
    if (!in_array($tipo_archivo, $tipo_permitido)) {
        echo "Error: Solo se permiten imágenes JPEG, PNG, GIF y WebP.";
        exit();
    }
    
    // Validar tamaño (máximo 5MB)
    if ($_FILES['foto']['size'] > 5 * 1024 * 1024) {
        echo "Error: La imagen no puede ser mayor a 5MB.";
        exit();
    }
    
    // Mover archivo
    if (move_uploaded_file($_FILES['foto']['tmp_name'], $ruta_completa)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO concurso_fotos (usuario_id, foto_url, descripcion, estado) VALUES (?, ?, ?, 'aprobada')");
            if ($stmt->execute([$usuario_id, $ruta_completa, $descripcion])) {
                echo "success";
            } else {
                echo "Error al guardar en la base de datos.";
            }
        } catch (PDOException $e) {
            echo "Error de BD: " . $e->getMessage();
        }
    } else {
        echo "Error al subir la imagen.";
    }
} else {
    echo "No se recibió ninguna imagen.";
}
?>