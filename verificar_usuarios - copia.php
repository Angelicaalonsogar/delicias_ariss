<?php
// verificar_usuarios.php
// Uso: ejecutar UNA VEZ desde http://localhost/mi_sitio/verificar_usuarios.php
// Después de revisar, BORRA este archivo por seguridad.

// Seguridad básica: solo permitir ejecución desde localhost
if (!in_array($_SERVER['REMOTE_ADDR'], ['127.0.0.1','::1'])) {
    http_response_code(403);
    echo "Acceso denegado.";
    exit;
}

require 'conexion.php'; // debe definir $pdo

try {
    $stmt = $pdo->query("SELECT id, nombre, email, password_hash, fecha_registro FROM usuarios ORDER BY id ASC");
    $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!$usuarios) {
        echo "<h3>No se encontraron usuarios en la tabla.</h3>";
        exit;
    }

    echo "<h2>Diagnóstico de usuarios (ejecútalo solo localmente)</h2>";
    echo "<p>Esta prueba intentará verificar si el campo <code>password_hash</code> parece un hash y si coincide con la contraseña de prueba <strong>12345678</strong>.</p>";
    echo "<table border='1' cellpadding='6' cellspacing='0'>";
    echo "<tr style='background:#eee'><th>ID</th><th>Nombre</th><th>Email</th><th>Stored value (password_hash)</th><th>Algoritmo detectado</th><th>¿Parece hash?</th><th>password_verify('12345678')</th><th>Notas</th></tr>";

    foreach ($usuarios as $u) {
        $id = htmlspecialchars($u['id']);
        $nombre = htmlspecialchars($u['nombre']);
        $email = htmlspecialchars($u['email']);
        $stored = $u['password_hash'];
        $stored_esc = htmlspecialchars($stored);

        // Detectar info del hash
        $info = password_get_info($stored);
        $algo = $info['algoName'] ?: 'none';
        $isHash = ($algo !== 'unknown' && $algo !== 'none');

        // Detección por prefijo común (bcrypt)
        $pref_bcrypt = (is_string($stored) && (strpos($stored, '$2y$') === 0 || strpos($stored, '$2a$') === 0));
        $pref_argon = (is_string($stored) && (strpos($stored, '$argon2') === 0));

        // Intentar verificar con la contraseña de prueba (solo para diagnóstico)
        $test_password = '12345678';
        $verify_test = false;
        $verify_error = '';
        if (is_string($stored) && $stored !== '') {
            try {
                $verify_test = password_verify($test_password, $stored);
            } catch (Throwable $ex) {
                $verify_error = $ex->getMessage();
            }
        }

        // Notas
        $notas = [];
        if (!$isHash) $notas[] = 'No parece un hash generado por password_hash()';
        if ($pref_bcrypt) $notas[] = 'Prefijo bcrypt detectado';
        if ($pref_argon) $notas[] = 'Prefijo argon2 detectado';
        if ($verify_test) $notas[] = "Coincide con '12345678' (password_verify TRUE)";
        if (!$verify_test && $isHash) $notas[] = "No coincide con '12345678'";
        if ($verify_error) $notas[] = "Error verif: " . htmlspecialchars($verify_error);

        echo "<tr>";
        echo "<td style='text-align:center'>{$id}</td>";
        echo "<td>{$nombre}</td>";
        echo "<td>{$email}</td>";
        echo "<td style='font-family:monospace; max-width:420px; overflow:auto; word-break:break-all'>{$stored_esc}</td>";
        echo "<td style='text-align:center'>{$algo}</td>";
        echo "<td style='text-align:center'>" . ($isHash ? 'Sí' : 'No') . "</td>";
        echo "<td style='text-align:center'>" . ($verify_test ? 'TRUE' : 'FALSE') . "</td>";
        echo "<td>" . implode(' · ', $notas) . "</td>";
        echo "</tr>";
    }

    echo "</table>";

    echo "<hr>";
    echo "<p><strong>Interpretación rápida:</strong></p>";
    echo "<ul>";
    echo "<li>Si la columna '¿Parece hash?' dice 'No' → la contraseña está en texto plano y <code>password_verify</code> no funcionará.</li>";
    echo "<li>Si '¿Parece hash?' dice 'Sí' pero 'password_verify' es FALSE → la contraseña que ingresas en el formulario no coincide con ese hash.</li>";
    echo "<li>Si 'password_verify' es TRUE para algún usuario → ese usuario puede iniciar sesión con la contraseña <code>12345678</code>.</li>";
    echo "</ul>";

    echo "<p><strong>Después de revisar:</strong> BORRA este archivo (<code>verificar_usuarios.php</code>) por seguridad.</p>";

} catch (PDOException $e) {
    echo "Error al leer usuarios: " . htmlspecialchars($e->getMessage());
    exit;
}
?>
