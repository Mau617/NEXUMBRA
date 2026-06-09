<?php
// 1. Datos de conexión a XAMPP (Por defecto son estos)
$servidor = "localhost";
$usuario = "root";
$password = "";
$base_datos = "nexumbra";

// 2. Crear la conexión con la base de datos
$conexion = new mysqli($servidor, $usuario, $password, $base_datos, 3096);

// Verificar si la conexión falló
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// 3. Verificar si el alumno envió el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recibimos lo que el alumno escribió en el HTML
    $nombre_grupo = $_POST['nombre_grupo'];
    $descripcion = $_POST['descripcion_grupo'];

    // 4. Orden SQL para insertar el nuevo grupo en la cocina (Base de datos)
    $sql = "INSERT INTO grupos (nombre, icono) VALUES ('$nombre_grupo', '$icono_grupo')";

    if ($conexion->query($sql) === TRUE) {
        // Si se guardó con éxito, regresa automáticamente al dashboard
        header("Location: dashboard.php");
    } else {
        echo "Error al crear el grupo: " . $conexion->error;
    }
}

$conexion->close();
?>