<?php
// Configuración para Mau617 (Puerto 3096)
$conn = new mysqli('localhost', 'root', '', 'nexumbra', 3096);

// SI TUS COMPAÑEROS USAN EL PUERTO POR DEFECTO, diles que comenten la línea de arriba 
// y descomenten la línea de abajo borrando las dos barras (//):
// $conn = new mysqli('localhost', 'root', '', 'nexumbra'); 

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>