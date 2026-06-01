<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Control - DodoFood</title>
    <link rel="stylesheet" href="<?= base_url('css/styles.css') ?>">
    <style>
        .grid-panel { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 30px; }
        .opcion-card { 
            background: white; padding: 30px; border-radius: 12px; 
            border: 1px solid #E9D8A6; text-decoration: none; color: inherit;
            transition: 0.3s;
        }
        .opcion-card:hover { transform: translateY(-5px); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .icon { font-size: 40px; display: block; margin-bottom: 10px; }
    </style>
</head>
<body class="fondo-animado">
    <div class="navbar">
        <div class="navbar-top">
            <div class="logo-badge">
                <div class="logo-icon"><img src="<?= base_url('img/dodo_realista.png') ?>" alt="Dodo Logo"></div>
                <div class="logo-text">Dodo<span>Food</span></div>
            </div>

            <div class="nav-user-links">
                <?php if(session('isLoggedIn')): ?>
                    <a href="<?= base_url('usuario/perfil') ?>" title="Mi Perfil"><i class="fas fa-user-circle"></i> Mi perfil</a>
                    <a href="<?= base_url('logout') ?>" style="color: #FFD166;">Cerrar Sesión</a>
                <?php else: ?>
                    <a href="<?= base_url('login') ?>">Iniciar Sesión</a>
                    <a href="<?= base_url('registro') ?>" style="color: #FFD166;">Crear Cuenta</a>
                <?php endif; ?>
            </div>
        </div>
        <div class="navbar-bottom">
            <a href="<?= base_url('/') ?>"><i class="fas fa-home"></i> Inicio</a>
            <a href="<?= base_url('locales') ?>"><i class="fas fa-store"></i> Catálogo</a>
            <form class="search-bar" action="<?= base_url('locales') ?>" method="GET">
                <input type="text" name="q" placeholder="Buscar negocio..." required>
                <button type="submit"><i class="fas fa-search"></i></button>
            </form>
        </div>
    </div>

    <div class="contenedor">
        <h2>¿Qué deseas gestionar hoy?</h2>
        
        <div class="grid-panel">
            <!-- Opción para Perfil -->
            <a href="<?= base_url('dueno/perfil') ?>" class="opcion-card">
                <span class="icon">🏪</span>
                <h3>Perfil del Negocio</h3>
                <p>Sube la foto y actualiza la información de tu restaurante.</p>
            </a>

            <!-- Opción para Alimentos -->
            <a href="<?= base_url('dueno/platillos') ?>" class="opcion-card">
                <span class="icon">🍔</span>
                <h3>Gestionar Alimentos</h3>
                <p>Ver todos tus platillos, agregar nuevos, editar precios o eliminarlos.</p>
            </a>

            <!-- Opción para Pedidos -->
            <a href="<?= base_url('pedidos/pendientes') ?>" class="opcion-card">
                <span class="icon">📜</span>
                <h3>Ver Pedidos</h3>
                <p>Revisa las órdenes entrantes y cambia su estatus en tiempo real.</p>
            </a>
        </div>
    </div>
</body>
</html>