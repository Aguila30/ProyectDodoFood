<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DodoFood</title>
    
    <!-- Aquí conectamos nuestro archivo de estilos externo -->
    <link rel="stylesheet" href="<?= base_url('css/styles.css?v=' . time()) ?>">
    <!-- Conectamos FontAwesome para iconos profesionales -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* --- ANIMACIONES --- */
        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        @keyframes floatItem {
            0% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(15deg); }
            100% { transform: translateY(0px) rotate(0deg); }
        }
        @keyframes heroFadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* --- HERO SECTION --- */
        .hero-section {
            background: linear-gradient(-45deg, #C1121F, #D62828, #F77F00, #780000);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            color: white;
            padding: 100px 20px;
            text-align: center;
            border-radius: 0 0 50px 50px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            margin-top: 0;
            position: relative;
            overflow: hidden;
        }
        .bg-shape {
            position: absolute;
            opacity: 0.15;
            animation: floatItem 6s ease-in-out infinite;
            z-index: 1;
        }
        .shape-1 { top: 15%; left: 10%; font-size: 5rem; animation-delay: 0s; color: #FFD166; }
        .shape-2 { top: 60%; right: 10%; font-size: 6rem; animation-delay: 2s; color: #CAF0F8; }
        .shape-3 { bottom: 10%; left: 20%; font-size: 4rem; animation-delay: 4s; color: #8AC926; }
        .shape-4 { top: 20%; right: 25%; font-size: 3rem; animation-delay: 1s; color: #FF9F1C; }

        .hero-content {
            position: relative;
            z-index: 2;
            animation: heroFadeIn 1s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
        }
        .hero-section h2 {
            color: #FFFFFF;
            font-size: 3.5rem;
            margin-bottom: 20px;
            text-shadow: 0 4px 10px rgba(0,0,0,0.3);
            font-weight: 900;
        }
        .hero-section p {
            color: #E0FBFC;
            font-size: 1.3rem;
            max-width: 650px;
            margin: 0 auto 40px auto;
            line-height: 1.6;
            text-shadow: 0 2px 5px rgba(0,0,0,0.3);
        }

        /* --- BOTÓN HERO ANIMADO --- */
        .btn-hero {
            text-decoration: none;
            display: inline-block;
            padding: 18px 45px;
            font-size: 1.3rem;
            background: linear-gradient(45deg, #FF9F1C, #FFD166);
            color: #780000;
            border-radius: 50px;
            font-weight: 900;
            box-shadow: 0 10px 20px rgba(255, 159, 28, 0.4);
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 3px solid transparent;
        }
        .btn-hero:hover {
            transform: translateY(-8px) scale(1.05);
            box-shadow: 0 15px 30px rgba(255, 159, 28, 0.6);
            color: #780000;
        }
        .btn-hero i {
            margin-left: 8px;
            transition: transform 0.3s;
        }
        .btn-hero:hover i {
            transform: translateX(5px);
        }

        /* --- TARJETAS BENEFICIOS --- */
        .features {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-top: 50px;
            flex-wrap: wrap;
        }
        .feature-card {
            background: white;
            padding: 40px 20px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            width: 260px;
            text-align: center;
            border: none;
            border-top: 5px solid #F77F00;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .feature-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }
        .feature-icon {
            font-size: 3.5rem;
            margin-bottom: 15px;
            color: #F77F00;
            transition: transform 0.3s ease;
        }
        .feature-card:hover .feature-icon { transform: scale(1.1) rotate(5deg); }
        .feature-card h3 {
            color: #C1121F;
            margin-bottom: 10px;
        }
        .feature-card p {
            color: #555;
            font-size: 0.95rem;
        }

        /* --- CATEGORÍAS --- */
        .categorias {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 40px;
            flex-wrap: wrap;
        }
        .categoria-card {
            background: rgba(255, 255, 255, 0.15);
            padding: 12px 25px;
            border-radius: 50px;
            color: white;
            text-decoration: none;
            font-weight: bold;
            border: 1px solid rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(5px);
            transition: all 0.3s ease;
        }
        .categoria-card:hover {
            background: white;
            color: #C1121F;
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        /* --- FOOTER ANIMADO --- */
        .footer-animado {
            position: relative;
            background: linear-gradient(45deg, #780000, #C1121F);
            color: #CAF0F8;
            padding: 60px 20px 20px;
            margin-top: 80px;
            text-align: center;
            overflow: hidden;
            border-radius: 50px 50px 0 0;
            box-shadow: 0 -10px 30px rgba(0,0,0,0.1);
        }
        .footer-animado::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,209,102,0.15) 0%, transparent 60%);
            animation: rotateGlow 15s linear infinite;
            z-index: 0;
        }
        @keyframes rotateGlow {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .footer-content { position: relative; z-index: 1; }
        .social-icons { display: flex; justify-content: center; gap: 20px; margin: 25px 0; }
        .social-icon {
            display: inline-flex; align-items: center; justify-content: center;
            width: 50px; height: 50px; background: rgba(255, 255, 255, 0.1);
            border-radius: 50%; color: #FFD166; font-size: 22px; text-decoration: none;
            transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            backdrop-filter: blur(5px); border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .social-icon:hover {
            transform: translateY(-10px) scale(1.15) rotate(360deg);
            background: #FFD166; color: #C1121F;
            box-shadow: 0 10px 20px rgba(255, 209, 102, 0.4);
        }
        .footer-text {
            font-size: 0.95rem; margin-top: 20px; border-top: 1px solid rgba(255, 255, 255, 0.1); padding-top: 20px; color: #90E0EF;
        }
    </style>
</head>
<body>

    <!-- Menú de navegación principal -->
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

    <!-- Hero Section -->
    <div class="hero-section">
        <i class="fas fa-hamburger bg-shape shape-1"></i>
        <i class="fas fa-pizza-slice bg-shape shape-2"></i>
        <i class="fas fa-ice-cream bg-shape shape-3"></i>
        <i class="fas fa-hotdog bg-shape shape-4"></i>
        
        <div class="hero-content">
            <h2>Los mejores antojitos, listos para recoger 🛍️</h2>
            <p>Encuentra taquerías, fondas y los restaurantes más deliciosos de tu zona. ¡Pide ahora en línea y pasa a recoger sin hacer filas!</p>
            <a href="<?= base_url('locales') ?>" class="btn-hero">¡Ver menú de locales! <i class="fas fa-arrow-right"></i></a>
            
            <div class="categorias">
                <a href="<?= base_url('locales') ?>" class="categoria-card">🌮 Tacos</a>
                <a href="<?= base_url('locales') ?>" class="categoria-card">🍔 Hamburguesas</a>
                <a href="<?= base_url('locales') ?>" class="categoria-card">🍕 Pizzas</a>
                <a href="<?= base_url('locales') ?>" class="categoria-card">🥗 Saludable</a>
            </div>
        </div>
    </div>

    <!-- Restaurantes Destacados -->
    <div class="contenedor" style="margin-top: 20px;">
        <h2 style="color: #C1121F; font-size: 2rem;">Restaurantes Destacados ⭐</h2>
        <p>Pide ahora mismo de los lugares favoritos de la comunidad.</p>
        
        <div class="grid-locales">
            <?php if(!empty($restaurantes)): ?>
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
                        
                        <?php if($local['estatus'] == 'abierto'): ?>
                            <span class="etiqueta-estado estado-abierto">Abierto Ahora</span>
                        <?php else: ?>
                            <span class="etiqueta-estado estado-cerrado">Cerrado</span>
                        <?php endif; ?>
                        <br><br>
                        <a href="<?= base_url('menu/' . $local['id_restaurante']) ?>" class="btn-llamativo" style="padding: 10px 15px; font-size: 14px; text-decoration: none;">Ver Menú</a>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <br>
        <a href="<?= base_url('locales') ?>" class="btn-llamativo" style="text-decoration: none; display: inline-block;">Ver todos los restaurantes</a>
    </div>

    <!-- Beneficios / Características -->
    <div class="contenedor">
        <h2 style="color: #C1121F; font-size: 2rem;">¿Por qué elegir DodoFood?</h2>
        
        <div class="features">
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-shopping-bag"></i></div>
                <h3>Recolección Rápida</h3>
                <p>Tu comida se prepara al instante para que te la lleves calientita. ¡Solo llega, recoge y disfruta!</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-utensils"></i></div>
                <h3>Apoya lo Local</h3>
                <p>Al pedir con nosotros, apoyas directamente a los negocios y familias de tu propia comunidad.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-credit-card"></i></div>
                <h3>Pago Seguro</h3>
                <p>Paga fácilmente en línea con tu tarjeta de crédito o débito con total tranquilidad y seguridad.</p>
            </div>
        </div>
    </div>

    <!-- Footer Animado -->
    <footer class="footer-animado">
        <div class="footer-content">
            <div class="logo-badge" style="margin-bottom: 10px; transform: scale(0.9);">
                <div class="logo-icon"><img src="<?= base_url('img/dodo_realista.png') ?>" alt="Dodo Logo"></div>
                <div class="logo-text">Dodo<span>Food</span></div>
            </div>
            <p style="max-width: 500px; margin: 10px auto; color: #CAF0F8;">
                El mejor sazón local listo para que pases por él. Rápido, seguro y delicioso.
            </p>
            
            <div class="social-icons">
                <a href="#" class="social-icon" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="social-icon" title="Instagram"><i class="fab fa-instagram"></i></a>
                <a href="#" class="social-icon" title="Twitter/X"><i class="fab fa-twitter"></i></a>
                <a href="#" class="social-icon" title="TikTok"><i class="fab fa-tiktok"></i></a>
            </div>

            <div class="footer-text">
                &copy; <?= date('Y') ?> DodoFood. Todos los derechos reservados.
            </div>
        </div>
    </footer>
</body>
</html>