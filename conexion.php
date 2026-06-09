<?php
// 1. Leemos el archivo .env línea por línea
if (file_exists(__DIR__ . '/.env')) {
    $lineas = file(__DIR__ . '/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lineas as $linea) {
        if (strpos(trim($linea), '#') === 0) continue; // Ignorar comentarios
        list($nombre, $valor) = explode('=', $linea, 2);
        $_ENV[trim($nombre)] = trim($valor);
    }
}

// 2. Extraemos las variables que acabas de guardar en tu archivo
$host      = $_ENV['DB_HOST'] ?? 'localhost';
$usuario   = $_ENV['DB_USER'] ?? 'root';
$password  = $_ENV['DB_PASSWORD'] ?? '';
$base_datos= $_ENV['DB_NAME'] ?? 'nexumbra';
$puerto    = $_ENV['DB_PORT'] ?? 3306;

// 3. Conectamos a MySQL (Ya sea local o Railway)
$conn = new mysqli($host, $usuario, $password, $base_datos, $puerto);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>