<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión - DodoFood</title>
    <link rel="stylesheet" href="<?= base_url('css/styles.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f4f7f6; /* Fondo suave para que resalte la tarjeta */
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
        /* Animación del escenario */
        .animated-scene {
            position: relative;
            height: 250px;
            width: 100%;
            overflow: hidden;
            margin-top: 20px;
        }
        .scooter {
            font-size: 100px;
            color: #F77F00; /* Naranja */
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            animation: bounce 0.5s infinite alternate;
            z-index: 2;
            text-shadow: 2px 5px 10px rgba(0,0,0,0.1);
        }
        .road {
            position: absolute;
            bottom: 15px;
            left: 0;
            width: 200%;
            height: 6px;
            background: linear-gradient(90deg, #b0bec5 50%, transparent 50%);
            background-size: 50px 100%;
            animation: moveRoad 0.6s linear infinite;
        }
        .cloud {
            position: absolute;
            color: #CAF0F8;
            font-size: 50px;
            animation: moveCloud linear infinite;
            left: 100%;
        }
        .cloud-1 { top: 30px; animation-duration: 6s; }
        .cloud-2 { top: 80px; animation-duration: 9s; font-size: 40px; opacity: 0.7; animation-delay: 2s; }
        .cloud-3 { top: 10px; animation-duration: 12s; font-size: 60px; opacity: 0.5; animation-delay: 4s; }

        .login-card {
            background: white; 
            flex: 1;
            padding: 40px; 
            border-radius: 15px;
            max-width: 400px; 
            border: none;
            box-shadow: 0 15px 35px rgba(193, 18, 31, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .login-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(193, 18, 31, 0.12);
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
        .input-group i.toggle-password {
            left: auto;
            right: 15px;
            color: #aaa;
            cursor: pointer;
        }
        .input-group i.toggle-password:hover {
            color: #C1121F;
        }
        .input-group input {
            width: 100%;
            padding: 15px 15px 15px 45px;
            margin: 0;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s;
            box-sizing: border-box;
        }
        .input-group input:focus {
            border-color: #F77F00;
            outline: none;
            box-shadow: 0 0 8px rgba(247, 127, 0, 0.2);
        }
        .login-links {
            display: flex;
            justify-content: space-between;
            margin-bottom: 25px;
            font-size: 14px;
            align-items: center;
        }
        .login-links a {
            color: #C1121F;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s;
        }
        .login-links a:hover {
            color: #FF9F1C;
        }
        .divider {
            margin: 25px 0;
            display: flex;
            align-items: center;
            text-align: center;
            color: #aaa;
            font-size: 14px;
        }
        .divider::before, .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #ddd;
        }
        .divider::before { margin-right: 10px; }
        .divider::after { margin-left: 10px; }
        .btn-crear {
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
        }
        .btn-crear:hover {
            background-color: #C1121F;
            color: white;
        }
        
        /* Animaciones (Keyframes) */
        @keyframes bounce {
            0% { bottom: 20px; }
            100% { bottom: 35px; }
        }
        @keyframes moveRoad {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50px); }
        }
        @keyframes moveCloud {
            0% { left: 100%; }
            100% { left: -30%; }
        }

        /* Responsivo: Ocultamos el dibujo en celulares para no estorbar */
        @media (max-width: 768px) {
            .login-wrapper {
                flex-direction: column;
                gap: 20px;
            }
            .login-illustration {
                display: none;
            }
            .login-card {
                max-width: 100%;
                margin-top: 20px;
            }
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
            <h3 style="color: #C1121F; font-size: 2.2rem; margin-bottom: 10px;">¡Tu comida favorita,<br>a un clic!</h3>
            <p style="color: #555; font-size: 1.1rem;">Inicia sesión para pedir de los mejores locales.</p>
            <div class="animated-scene">
                <i class="fas fa-cloud cloud cloud-1"></i>
                <i class="fas fa-cloud cloud cloud-2"></i>
                <i class="fas fa-cloud cloud cloud-3"></i>
                <i class="fas fa-car-side scooter"></i>
                <div class="road"></div>
            </div>
        </div>
        <div class="login-card">
            <?php if(session()->getFlashdata('error')): ?>
                <div style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 8px; margin-bottom: 20px; text-align: center; border: 1px solid #f5c6cb;">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>
            
            <?php if(session()->getFlashdata('success')): ?>
                <div style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 8px; margin-bottom: 20px; text-align: center; border: 1px solid #c3e6cb;">
                    <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>

            <h2 style="color: #C1121F; text-align: center; margin-bottom: 30px;">Bienvenido de nuevo 👋</h2>
            
            <form action="<?= base_url('auth/entrar') ?>" method="POST">
                <div class="input-group">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="correo" placeholder="Tu correo electrónico" required>
                </div>
                
                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" id="passwordField" placeholder="Tu contraseña" required>
                    <i class="fas fa-eye toggle-password" id="togglePassword" title="Mostrar/Ocultar"></i>
                </div>

                <div class="login-links">
                    <label style="color: #555; cursor: pointer;">
                        <input type="checkbox" name="recordarme" style="margin-right: 5px;"> Recordarme
                    </label>
                    <a href="<?= base_url('recuperar_password') ?>">¿Olvidaste tu contraseña?</a>
                </div>

                <button type="submit" class="btn-llamativo" style="width: 100%; font-size: 18px; padding: 15px;">Ingresar <i class="fas fa-sign-in-alt"></i></button>
            </form>

            <div class="divider">¿Eres nuevo aquí?</div>

            <a href="<?= base_url('registro') ?>" class="btn-crear">Crear una cuenta nueva</a>

            <div style="text-align: center; margin-top: 25px;">
                <a href="<?= base_url('/') ?>" style="color: #555; text-decoration: none; font-size: 15px; font-weight: 600;"><i class="fas fa-arrow-left"></i> Volver al inicio</a>
            </div>
        </div>
    </div>

    <script>
        // Script para mostrar/ocultar contraseña
        const togglePassword = document.getElementById('togglePassword');
        const passwordField = document.getElementById('passwordField');

        togglePassword.addEventListener('click', function () {
            const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordField.setAttribute('type', type);
            this.classList.toggle('fa-eye-slash'); /* Cambia el icono al ojito tachado */
        });
    </script>
</body>
</html>