<!-- app/Views/navbar.php -->
 <link rel="icon" type="image/png" href="<?= base_url('img/dodo_realista.png?v=' . time()) ?>">
<style>
    /* Estilos para el sistema de Notificaciones */
    .nav-user-links { display: flex; align-items: center; flex-wrap: wrap; justify-content: center; gap: 10px; }
    .notif-container { position: relative; margin-left: 10px; }
    .notif-bell { 
        background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); 
        color: #FFD166; width: 42px; height: 42px; border-radius: 50%; 
        display: flex; align-items: center; justify-content: center; 
        font-size: 18px; cursor: pointer; transition: 0.3s; position: relative; 
    }
    .notif-bell:hover { background: rgba(255,255,255,0.25); transform: scale(1.05); }
    
    /* El punto rojo */
    .notif-dot { 
        position: absolute; top: 0px; right: 0px; width: 12px; height: 12px; 
        background: #e63946; border-radius: 50%; border: 2px solid #C1121F; 
        display: none; animation: latido 1.5s infinite;
    }
    
    @keyframes latido {
        0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(230, 57, 70, 0.7); }
        70% { transform: scale(1.2); box-shadow: 0 0 0 5px rgba(230, 57, 70, 0); }
        100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(230, 57, 70, 0); }
    }

    /* Caja desplegable */
    .notif-dropdown { 
        position: absolute; top: 55px; right: -50px; width: 320px; 
        background: white; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); 
        display: none; flex-direction: column; overflow: hidden; z-index: 9999; border: 1px solid #eee; 
    }
    .notif-dropdown.show { display: flex; animation: slideDownNotif 0.3s ease; }
    .notif-header { background: #f8f9fa; padding: 15px; font-weight: 900; color: #C1121F; border-bottom: 1px solid #eee; text-align: center; font-size: 15px; }
    .notif-body { max-height: 350px; overflow-y: auto; }
    
    .notif-item { 
        padding: 15px; border-bottom: 1px solid #f0f0f0; display: flex; gap: 15px; 
        align-items: center; text-decoration: none; color: #444; transition: 0.2s; 
    }
    .notif-item:hover { background: #f8f9fa; }
    .notif-item i { font-size: 22px; width: 25px; text-align: center; }
    .notif-empty { padding: 30px 20px; text-align: center; color: #888; font-size: 14px; }
    
    @keyframes slideDownNotif { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
    
    @media (max-width: 600px) {
        .notif-dropdown { right: -100px; width: 280px; }
    }
</style>

<div class="navbar">
    <div class="navbar-top">
        <div class="logo-badge">
            <div class="logo-icon"><img src="<?= base_url('img/dodo_realista.png') ?>" alt="Dodo Logo"></div>
            <div class="logo-text">Dodo<span>Food</span></div>
        </div>
        
        <div class="nav-user-links">
            <?php if(session('isLoggedIn')): ?>
                <div style="display: flex; gap: 15px; align-items: center;">
                    <a href="<?= base_url('usuario/perfil') ?>" title="Mi Perfil"><i class="fas fa-user-circle"></i> Mi perfil</a>
                    <a href="<?= base_url('logout') ?>" style="color: #FFD166;">Cerrar Sesión</a>
                </div>
                
                <!-- CAMPANA DE NOTIFICACIONES -->
                <div class="notif-container" id="notifContainer">
                    <div class="notif-bell" onclick="toggleNotifs()">
                        <i class="fas fa-bell"></i>
                        <div class="notif-dot" id="notifDot"></div>
                    </div>
                    <div class="notif-dropdown" id="notifDropdown">
                        <div class="notif-header"><i class="fas fa-bell"></i> Tus Notificaciones</div>
                        <div class="notif-body" id="notifBody">
                            <div class="notif-empty"><i class="fas fa-spinner fa-spin"></i> Cargando...</div>
                        </div>
                    </div>
                </div>

            <?php else: ?>
                <a href="<?= base_url('login') ?>">Iniciar Sesión</a>
                <a href="<?= base_url('registro') ?>" style="color: #FFD166;">Crear Cuenta</a>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Menú dinámico dependiendo del rol del usuario -->
    <?php if(session('rol') === 'dueno'): ?>
        <div class="navbar-bottom" style="justify-content: center; gap: 15px; flex-wrap: wrap;">
            <a href="<?= base_url('panel_dueno') ?>" style="background: rgba(255,255,255,0.1); padding: 5px 15px; border-radius: 20px;">
                <i class="fas fa-chart-pie"></i> Mi Panel
            </a>
            <a href="<?= base_url('pedidos/pendientes') ?>" style="background: rgba(255,255,255,0.1); padding: 5px 15px; border-radius: 20px;">
                <i class="fas fa-clipboard-list"></i> Órdenes
            </a>
            <a href="<?= base_url('dueno/platillos') ?>" style="background: rgba(255,255,255,0.1); padding: 5px 15px; border-radius: 20px;">
                <i class="fas fa-utensils"></i> Mi Menú
            </a>
            <a href="<?= base_url('dueno/perfil') ?>" style="background: rgba(255,255,255,0.1); padding: 5px 15px; border-radius: 20px;">
                <i class="fas fa-store"></i> Perfil del Negocio
            </a>
        </div>
    <?php elseif(session('rol') !== 'admin'): ?>
        <div class="navbar-bottom">
            <a href="<?= base_url('/') ?>"><i class="fas fa-home"></i> Inicio</a>
            <a href="<?= base_url('locales') ?>"><i class="fas fa-store"></i> Todos los locales</a>
            <form class="search-bar" action="<?= base_url('locales') ?>" method="GET">
                <input type="text" name="q" placeholder="Buscar negocio..." required>
                <button type="submit"><i class="fas fa-search"></i></button>
            </form>
        </div>
    <?php endif; ?>
</div>

<!-- Scripts de la Campana de Notificaciones -->
<?php if(session('isLoggedIn')): ?>
<script>
    // Recuperamos la última huella (hash) de notificaciones que vio el usuario
    let id_usuario_actual = "<?= session('usuario_id') ?>";
    let currentNotifsHash = localStorage.getItem('notifHash_' + id_usuario_actual) || '';

    // Ejecutar el buscador cada 5 segundos silenciosamente
    setInterval(fetchNotificaciones, 5000);
    // Ejecutarlo de inmediato al cargar la página
    fetchNotificaciones();

    function fetchNotificaciones() {
        fetch('<?= base_url("pedidos/notificaciones_json") ?>')
            .then(r => r.json())
            .then(data => {
                if(data.error) return;

                let html = '';
                if (!data.notificaciones || data.notificaciones.length === 0) {
                    html = '<div class="notif-empty"><i class="fas fa-box-open" style="font-size:30px; color:#ddd; margin-bottom:10px; display:block;"></i>No tienes notificaciones recientes</div>';
                } else {
                    data.notificaciones.forEach(n => {
                        // Desactivamos el cursor si el rol es cliente (url = #)
                        let linkStyle = (n.url === '#') ? 'cursor: default; pointer-events: none;' : '';
                        
                        html += `
                            <a href="${n.url}" class="notif-item" style="${linkStyle}">
                                <i class="${n.icono}" style="color: ${n.color};"></i>
                                <div style="font-size: 13px; line-height: 1.4;">${n.mensaje}</div>
                            </a>
                        `;
                    });
                }

                document.getElementById('notifBody').innerHTML = html;

                // Verificamos si los datos cambiaron (Nuevo pedido o cambio de estado)
                let newHash = JSON.stringify(data.notificaciones);
                
                if (newHash !== currentNotifsHash && data.notificaciones.length > 0) {
                    // Si la campana NO está abierta, prendemos el foco rojo
                    if (!document.getElementById('notifDropdown').classList.contains('show')) {
                        document.getElementById('notifDot').style.display = 'block';
                    }
                }
                
                // Guardamos el hash nuevo temporalmente
                window.tempNotifHash = newHash;
            })
            .catch(e => console.log("Error al cargar notificaciones en segundo plano."));
    }

    function toggleNotifs() {
        let dropdown = document.getElementById('notifDropdown');
        dropdown.classList.toggle('show');
        
        // Al abrir la campana, apagamos el foco y actualizamos el almacenamiento local
        if(dropdown.classList.contains('show')) {
            document.getElementById('notifDot').style.display = 'none';
            if(window.tempNotifHash) {
                currentNotifsHash = window.tempNotifHash;
                localStorage.setItem('notifHash_' + id_usuario_actual, currentNotifsHash);
            }
        }
    }

    // Cerrar el menú si hacemos clic afuera de la campana
    document.addEventListener('click', function(event) {
        let container = document.getElementById('notifContainer');
        if (container && !container.contains(event.target)) {
            document.getElementById('notifDropdown').classList.remove('show');
        }
    });
</script>
<?php endif; ?>