<?php
// Datos de conexión
$servername = "localhost";
$username = "root";
$password = "";
$database = "carrito";

// Crear la conexión
$conn = new mysqli($servername, $username, $password, $database);

// Verificar si hay errores
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Consulta SQL para obtener los productos
$sql = "SELECT * FROM productos";
$result = $conn->query($sql);

// Comprobar si hay resultados
if ($result->num_rows > 0) {
    $productos = array();
    while ($row = $result->fetch_assoc()) {
        $productos[] = $row;
    }

    

    // Devolver en formato JSON (útil si lo vas a usar con JavaScript)
    echo json_encode($productos, JSON_UNESCAPED_UNICODE);
} else {
    echo json_encode(array("mensaje" => "No hay productos disponibles"));
}

// Cerrar la conexión
$conn->close();
?>
