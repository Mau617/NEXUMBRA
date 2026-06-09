<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nexumbra - Panel de Estudiantes</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>

    <div class="interface-container">
        
        <aside class="ads-sidebar">
            <div class="ads-title">Publicidad</div>
            <div class="ad-banner">
                <p>Anuncio Disponible</p>
                <span>Tu Marca Aquí</span>
            </div>
            <div class="ad-banner">
                <p>Anuncio Disponible</p>
                <span>Espacio Gamer</span>
            </div>
        </aside>

        <main class="main-content">
            <header class="content-header">
                <h1>Bienvenido a las Sombras, Estudiante</h1>
                <button class="toggle-chats-btn" onclick="toggleChats()">💬 Ver Chats</button>
            </header>
            
            <section class="welcome-box">
                <h2>Panel Principal de Nexumbra</h2>
                <p>Aquí irá el contenido principal de tu carrera, cursos o herramientas de estudio. Explora tus opciones y mantente conectado.</p>
            </section>

            <section class="welcome-box" style="margin-top: 20px;">
                <h2>🧙‍♂️ Crear un Nuevo Círculo / Grupo</h2>
                <br>
                <form action="crear_grupo.php" method="POST" style="display: flex; flex-direction: column; gap: 15px;">
                    <div>
                        <label style="display:block; margin-bottom:5px; color:#a3a1ab; font-size: 14px;">Nombre del Grupo:</label>
                        <input type="text" name="nombre_grupo" placeholder="Ej: Club de Programación" required style="width:100%; padding:12px; background:#1a1824; border:1px solid #2e2a3d; color:white; border-radius:6px; outline: none;">
                    </div>
                    <div>
                        <div style="margin-top: 15px;"> <label style="display:block; margin-bottom:5px; color:#a3a1ab; font-size: 14px;">Descripción del Grupo:</label>
                        <input type="text" name="descripcion_grupo" placeholder="Ej: Grupo de estudio para desarrollo web o repaso de clases" required style="width:100%; padding:12px; background:#1a1824; border:1px solid #2e2a3d; color:white; border-radius:6px; outline: none;">
                    </div>
                    <br>
                    <button type="submit" style="background:#8c52ff; color:white; border:none; padding:14px; font-weight:bold; border-radius:6px; cursor:pointer; text-transform:uppercase; letter-spacing:1px; transition: background 0.3s;">Crear Grupo e Inscribirme</button>
                </form>
            </section>
            <br>
            
        </main>

            <aside class="chats-sidebar" id="chatsSidebar">
                <button class="close-chats-btn" onclick="toggleChats()">✕ Cerrar</button>

                <div class="chats-header">
                    <h3>Mis Chats</h3>
                    <span class="active-badge">Online</span>
                </div>

                <div class="search-container">
                    <input type="text" id="chatSearch" placeholder="🔍 Buscar nuevos chats para inscribirte..." onkeyup="filterChats()">
                </div>

                <div class="lista-grupos-lateral" style="margin-top: 15px; padding: 0 15px; max-height: calc(100vh - 180px); overflow-y: auto;">
                    <?php include 'ver_grupos_lateral.php'; ?>
                </div>
            </aside>
        
    </div>
</div>
        </aside>

    </div>

    <script>
        // Función para abrir y cerrar el panel lateral de chats en móviles (Derecha a Izquierda)
        function toggleChats() {
            const sidebar = document.getElementById('chatsSidebar');
            sidebar.classList.toggle('open');
        }

        // Función para filtrar los chats de la lista en tiempo real mediante la barra de búsqueda
        function filterChats() {
            const input = document.getElementById('chatSearch');
            const filter = input.value.toLowerCase();
            const chatItems = document.querySelectorAll('.chat-item');

            chatItems.forEach(item => {
                const chatName = item.querySelector('h4').textContent.toLowerCase();
                if (chatName.includes(filter)) {
                    item.style.display = "flex"; // Muestra el chat si coincide con la búsqueda
                } else {
                    item.style.display = "none";  // Oculta el chat si no coincide
                }
            });
        }
    </script>
</body>
</html>