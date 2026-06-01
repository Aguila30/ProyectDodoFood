<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro - DodoFood</title>
    <link rel="stylesheet" href="<?= base_url('css/styles.css?v=' . time()) ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f4f7f6;
        }
        .login-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            max-width: 1000px;
            margin: 40px auto;
            gap: 60px;
            padding: 20px;
        }
        .login-illustration {
            flex: 1;
            text-align: center;
        }
        .animated-scene {
            position: relative;
            height: 250px;
            width: 100%;
            margin-top: 20px;
        }
        .floating-item {
            position: absolute;
            animation: float 3s ease-in-out infinite;
        }
        .item-1 { top: 20px; left: 20%; color: #FF9F1C; animation-delay: 0s; font-size: 70px; }
        .item-2 { top: 100px; left: 60%; color: #8AC926; animation-delay: 1s; font-size: 90px; }
        .item-3 { top: 150px; left: 10%; color: #C1121F; animation-delay: 2s; font-size: 60px; }
        
        @keyframes float {
            0% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(15deg); }
            100% { transform: translateY(0px) rotate(0deg); }
        }
        .login-card {
            background: white; 
            flex: 1;
            padding: 40px; 
            border-radius: 15px;
            max-width: 420px; 
            border: none;
            box-shadow: 0 15px 35px rgba(193, 18, 31, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .login-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(193, 18, 31, 0.12);
        }
        @media (max-width: 768px) {
            .login-wrapper { flex-direction: column; gap: 20px; }
            .login-illustration { display: none; }
            .login-card { max-width: 100%; margin-top: 20px; }
        }
        .input-group {
            position: relative;
            margin-bottom: 20px;
        }
        .input-group i {
            position: absolute;
            top: 50%;
            left: 15px;
            transform: translateY(-50%);
            color: #C1121F;
            font-size: 1.2rem;
        }
        .input-group input, .input-group select {
            width: 100%;
            padding: 15px 15px 15px 45px;
            margin: 0;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s;
            box-sizing: border-box;
        }
        .input-group input:focus, .input-group select:focus {
            border-color: #F77F00;
            outline: none;
        }
        .btn-login {
            display: block;
            text-align: center;
            background-color: #f8f9fa;
            color: #C1121F;
            border: 2px solid #C1121F;
            padding: 12px;
            border-radius: 8px;
            font-weight: bold;
            text-decoration: none;
            transition: 0.3s;
            margin-top: 15px;
        }
        .btn-login:hover {
            background-color: #C1121F;
            color: white;
        }
        .btn-cancelar {
            background-color: white;
            color: #d90429;
            border: 2px solid #d90429;
            border-radius: 8px;
            font-weight: bold;
            transition: 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }
        .btn-cancelar:hover {
            background-color: #d90429;
            color: white;
            transform: scale(1.05);
        }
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
    
    <div class="login-wrapper">
        <div class="login-illustration">
            <h3 style="color: #C1121F; font-size: 2.2rem; margin-bottom: 10px;">¡Únete a la familia!</h3>
            <p style="color: #555; font-size: 1.1rem;">Crea tu cuenta y descubre un mundo de sabores.</p>
            <div class="animated-scene">
                <i class="fas fa-pizza-slice floating-item item-1"></i>
                <i class="fas fa-hamburger floating-item item-2"></i>
                <i class="fas fa-ice-cream floating-item item-3"></i>
            </div>
        </div>

        <div class="login-card">
            <h2 style="text-align: center; color: #C1121F; margin-bottom: 30px;">Crea tu cuenta 🚀</h2>

            <?php if(session()->getFlashdata('error')): ?>
                <div style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 8px; margin-bottom: 20px; text-align: center; border: 1px solid #f5c6cb;">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('auth/registrar') ?>" method="POST">
                <div class="input-group">
                    <i class="fas fa-user"></i>
                    <input type="text" name="nombre" placeholder="Tu nombre completo" required>
                </div>

                <div class="input-group">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="correo" placeholder="Tu correo electrónico" required>
                </div>
                
                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="Crea una contraseña" required>
                </div>

                <div style="display: flex; gap: 10px;">
                    <button type="submit" class="btn-llamativo" style="flex: 1; font-size: 18px; padding: 15px;">Registrarme</button>
                    <a href="<?= base_url('login') ?>" class="btn-cancelar" style="flex: 1; font-size: 18px; padding: 15px;">Cancelar</a>
                </div>
            </form>

            <div style="text-align: center; margin-top: 25px; color: #555;">¿Ya tienes una cuenta?</div>
            <a href="<?= base_url('login') ?>" class="btn-login">Inicia Sesión aquí</a>
            
            <div style="text-align: center; margin-top: 25px;">
                <a href="<?= base_url('/') ?>" style="color: #555; text-decoration: none; font-size: 15px; font-weight: 600;"><i class="fas fa-arrow-left"></i> Volver al inicio</a>
            </div>
        </div>
    </div>
</body>
</html>