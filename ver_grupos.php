<?php
$conn = new mysqli('localhost', 'root', '', 'nexumbra', 3096);

if ($conn->connect_error) {
    die("<p style='color: #ef4444;'>Error de conexión: " . $conn->connect_error . "</p>");
}

$sql = "SELECT id, nombre, descripcion FROM grupos"; 
$resultado = $conn->query($sql);

if ($resultado->num_rows > 0) {
    // Contenedor que alinea las tarjetas en filas de forma responsiva
    echo "<div style='display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 15px; margin-top: 15px;'>";
    
    while($fila = $resultado->fetch_assoc()) {
        // Tarjeta con fondo oscuro semi-transparente y borde sutil
        echo "<div style='background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(168, 85, 247, 0.2); padding: 20px; border-radius: 12px; backdrop-filter: blur(5px); transition: transform 0.2s;'>";
        
        // Título del grupo en color blanco brillante
        echo "<h4 style='margin: 0 0 8px 0; color: #ffffff; font-size: 16px; font-weight: 600;'>" . htmlspecialchars($fila['nombre']) . "</h4>";
        
        // Descripción en un tono gris claro/morado tenue
        echo "<p style='margin: 0; color: #9ca3af; font-size: 14px; line-height: 1.4;'>" . htmlspecialchars($fila['descripcion']) . "</p>";
        
        echo "</div>";
    }
    
    echo "</div>";
} else {
    echo "<p style='color: #9ca3af; font-style: italic;'>No tienes grupos creados aún.</p>";
}

$conn->close();
?>