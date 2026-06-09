<?php
// Conexión limpia (puerto 3096)
$conn = new mysqli('localhost', 'root', '', 'nexumbra', 3096);

if ($conn->connect_error) {
    die("<p style='color: #ef4444; font-size: 12px;'>Error</p>");
}

// Traemos los grupos de la base de datos
$sql = "SELECT id, nombre, descripcion FROM grupos"; 
$resultado = $conn->query($sql);

if ($resultado->num_rows > 0) {
    // Empezamos a recorrer los grupos creados
    while($fila = $resultado->fetch_assoc()) {
        ?>
        <div style="display: flex; align-items: center; gap: 15px; padding: 12px; background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(168, 85, 247, 0.1); border-radius: 8px; margin-bottom: 10px; cursor: pointer; transition: background 0.2s;" onmouseover="this.style.background='rgba(168, 85, 247, 0.1)'" onmouseout="this.style.background='rgba(255, 255, 255, 0.03)'">
            
            <div style="font-size: 20px; background: rgba(168, 85, 247, 0.2); width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                👥
            </div>
            
            <div style="flex: 1; min-width: 0;">
                <h4 style="margin: 0; color: #ffffff; font-size: 14px; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                    <?php echo htmlspecialchars($fila['nombre']); ?>
                </h4>
                <p style="margin: 3px 0 0 0; color: #a3a1ab; font-size: 12px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                    <?php echo htmlspecialchars($fila['descripcion']); ?>
                </p>
            </div>
        </div>
        <?php
    }
} else {
    echo "<p style='color: #a3a1ab; font-size: 13px; font-style: italic; text-align: center; padding: 10px;'>No te has unido a ningún círculo.</p>";
}

$conn->close();
?>