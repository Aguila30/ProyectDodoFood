<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo - DodoFood</title>
    <link rel="stylesheet" href="<?= base_url('css/styles.css') ?>">
    <!-- Conectamos FontAwesome para el logo -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="fondo-animado">

    <!-- Menú de navegación (Reutilizando el diseño) -->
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
                <input type="text" name="q" placeholder="Buscar negocio..." value="<?= isset($_GET['q']) ? esc($_GET['q']) : '' ?>" required>
                <button type="submit"><i class="fas fa-search"></i></button>
            </form>
        </div>
    </div>

    <div class="contenedor">
        <h2>Restaurantes disponibles cerca de ti</h2>
        
        <!-- Contenedor principal de las tarjetas -->
        <div class="grid-locales">
            
            <?php if(!empty($restaurantes)): ?>
                <!-- El ciclo que pinta cada restaurante -->
                <?php foreach($restaurantes as $local): ?>
                    <div class="tarjeta-local">
                        
                        <?php if(!empty($local['imagen_url'])): ?>
                            <img src="<?= base_url('img/restaurantes/' . $local['imagen_url']) ?>" alt="Foto de <?= $local['nombre_negocio'] ?>" class="foto-restaurante">
                        <?php else: ?>
                            <div class="placeholder-img">
                                <i class="fas fa-store fa-4x"></i>
                            </div>
                        <?php endif; ?>

                        <h3><?= $local['nombre_negocio'] ?></h3>
                        <p><?= $local['descripcion'] ?></p>
                        <p><strong>📍 Ubicación:</strong> <?= $local['direccion'] ?></p>
                        
                        <!-- Mostramos una etiqueta dependiendo si está abierto o cerrado -->
                        <?php if($local['estatus'] == 'abierto'): ?>
                            <span class="etiqueta-estado estado-abierto">Abierto Ahora</span>
                        <?php else: ?>
                            <span class="etiqueta-estado estado-cerrado">Cerrado</span>
                        <?php endif; ?>
                        <br><br>
<a href="<?= base_url('menu/' . $local['id_restaurante']) ?>" class="btn-llamativo" style="padding: 10px 15px; font-size: 14px; text-decoration: none;">Ver Menú</a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Aún no hay restaurantes registrados en esta zona.</p>
            <?php endif; ?>

        </div>
        
        <div style="text-align: center; margin-top: 40px; margin-bottom: 20px;">
            <a href="<?= base_url('/') ?>" class="btn-volver"><i class="fas fa-arrow-left"></i> Volver al Inicio</a>
        </div>
    </div>

</body>
</html>