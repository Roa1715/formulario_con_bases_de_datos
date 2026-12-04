<?php
declare(strict_types=1);

// Los errores se registran, no se muestran al visitante.
ini_set('display_errors', '0');
error_reporting(E_ALL);

// Solo aceptamos envíos del formulario (POST).
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Método no permitido.');
}

// 1. Credenciales fuera del código: vienen de config.php (no se sube a Git).
$configRuta = __DIR__ . '/config.php';
if (!is_file($configRuta)) {
    error_log('Falta formulario/config.php (copia config.example.php).');
    http_response_code(500);
    exit('El servidor no está configurado.');
}
$config = require $configRuta;

// 2. Leer y validar los datos del formulario.
$nombre  = trim((string)($_POST['nombre_completo'] ?? ''));
$celular = trim((string)($_POST['numero_celular'] ?? ''));
$correo  = trim((string)($_POST['correo_electronico'] ?? ''));

$errores = [];
if ($nombre === '' || mb_strlen($nombre) > 100) {
    $errores[] = 'El nombre es obligatorio y debe tener máximo 100 caracteres.';
}
if (!preg_match('/^\+?[0-9]{7,15}$/', $celular)) {
    $errores[] = 'El celular debe tener entre 7 y 15 dígitos.';
}
if (!filter_var($correo, FILTER_VALIDATE_EMAIL) || mb_strlen($correo) > 150) {
    $errores[] = 'El correo no es válido.';
}
if ($errores) {
    http_response_code(400);
    header('Content-Type: text/html; charset=UTF-8');
    echo '<!DOCTYPE html><html lang="es"><meta charset="UTF-8"><title>Revisa los datos</title>';
    echo '<link rel="stylesheet" href="style.css"><h1>Revisa los datos</h1><ul>';
    foreach ($errores as $e) {
        echo '<li>' . htmlspecialchars($e, ENT_QUOTES, 'UTF-8') . '</li>';
    }
    echo '</ul><p><a href="index_formulario.html">Volver al formulario</a></p>';
    exit;
}

// 3. Conectar y guardar con consulta preparada (evita la inyección SQL).
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conexion = new mysqli($config['host'], $config['usuario'], $config['password'], $config['base']);
    $conexion->set_charset('utf8mb4');

    $stmt = $conexion->prepare(
        'INSERT INTO contactos (nombre_completo, numero_celular, correo_electronico) VALUES (?, ?, ?)'
    );
    $stmt->bind_param('sss', $nombre, $celular, $correo);
    $stmt->execute();
    $stmt->close();
    $conexion->close();
} catch (mysqli_sql_exception $e) {
    error_log('Error al guardar contacto: ' . $e->getMessage());
    http_response_code(500);
    exit('No pudimos guardar tus datos. Intenta de nuevo más tarde.');
}

header('Location: formulario_exitoso.html');
exit;
