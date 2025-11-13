<?php
session_start();

// CONFIGURACIÓN CON EL NOMBRE CORRECTO DE LA BD
$host = 'localhost';
$dbname = 'mi_sitio'; // ✅ Nombre corregido
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    $error_message = "Error de conexión a la base de datos: " . $e->getMessage();
    error_log($error_message);
    die($error_message);
}

// Usuario temporal para pruebas
if (!isset($_SESSION['usuario_id'])) {
    $_SESSION['usuario_id'] = 1;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['foto'])) {
    $usuario_id = $_SESSION['usuario_id'];
    $descripcion = trim($_POST['descripcion'] ?? '');
    
    // Configuración de la subida
    $directorio = "uploads/concurso/";
    if (!is_dir($directorio)) {
        if (!mkdir($directorio, 0777, true)) {
            echo "Error: No se pudo crear la carpeta de uploads.";
            exit();
        }
    }
    
    // Validar archivo
    $nombre_original = basename($_FILES['foto']['name']);
    $extension = strtolower(pathinfo($nombre_original, PATHINFO_EXTENSION));
    $extensiones_permitidas = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    
    if (!in_array($extension, $extensiones_permitidas)) {
        echo "Error: Solo se permiten imágenes JPG, PNG, GIF y WebP.";
        exit();
    }
    
    // Validar tipo MIME
    $tipo_permitido = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $tipo_archivo = $_FILES['foto']['type'];
    
    if (!in_array($tipo_archivo, $tipo_permitido)) {
        echo "Error: Tipo de archivo no permitido.";
        exit();
    }
    
    // Validar tamaño (5MB máximo)
    if ($_FILES['foto']['size'] > 5 * 1024 * 1024) {
        echo "Error: La imagen no puede ser mayor a 5MB.";
        exit();
    }
    
    // Generar nombre único
    $nombre_archivo = time() . '_' . uniqid() . '.' . $extension;
    $ruta_completa = $directorio . $nombre_archivo;
    
    // Mover archivo
    if (move_uploaded_file($_FILES['foto']['tmp_name'], $ruta_completa)) {
        // Guardar en base de datos
        try {
            $stmt = $pdo->prepare("INSERT INTO concurso_fotos (usuario_id, foto_url, descripcion, estado) VALUES (?, ?, ?, 'aprobada')");
            
            if ($stmt->execute([$usuario_id, $ruta_completa, $descripcion])) {
                echo "success";
            } else {
                // Eliminar archivo si falla la BD
                if (file_exists($ruta_completa)) {
                    unlink($ruta_completa);
                }
                echo "Error al guardar en la base de datos.";
            }
        } catch (PDOException $e) {
            // Eliminar archivo si hay error
            if (file_exists($ruta_completa)) {
                unlink($ruta_completa);
            }
            echo "Error de base de datos: " . $e->getMessage();
        }
    } else {
        echo "Error al subir la imagen. Código de error: " . $_FILES['foto']['error'];
    }
} else {
    echo "No se recibió ninguna imagen.";
}
?>