<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recuperar Contraseña - DodoFood</title>
    <link rel="stylesheet" href="<?= base_url('css/styles.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f4f7f6; }
        .login-wrapper {
            display: flex; align-items: center; justify-content: center;
            max-width: 500px; margin: 60px auto; padding: 20px;
        }
        .login-card {
            background: white; flex: 1; padding: 40px; border-radius: 15px;
            box-shadow: 0 15px 35px rgba(193, 18, 31, 0.08);
        }
        .input-group { position: relative; margin-bottom: 20px; }
        .input-group i { position: absolute; top: 50%; left: 15px; transform: translateY(-50%); color: #C1121F; font-size: 1.2rem; }
        .input-group input {
            width: 100%; padding: 15px 15px 15px 45px; border: 2px solid #e0e0e0;
            border-radius: 8px; font-size: 16px; box-sizing: border-box; transition: 0.3s;
        }
        .input-group input:focus { border-color: #F77F00; outline: none; }
        .btn-recuperar {
            width: 100%; padding: 15px; background-color: #F77F00; color: white;
            border: none; border-radius: 8px; font-size: 18px; font-weight: bold; cursor: pointer; transition: 0.3s;
        }
        .btn-recuperar:hover { background-color: #C1121F; }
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
                <a href="<?= base_url('login') ?>">Iniciar Sesión</a>
                <a href="<?= base_url('registro') ?>" style="color: #FFD166;">Crear Cuenta</a>
            </div>
        </div>
        <div class="navbar-bottom">
            <a href="<?= base_url('/') ?>"><i class="fas fa-home"></i> Inicio</a>
            <a href="<?= base_url('locales') ?>"><i class="fas fa-store"></i> Catálogo</a>
        </div>
    </div>

    <div class="login-wrapper">
        <div class="login-card">
            <h2 style="color: #C1121F; text-align: center; margin-bottom: 10px;">Recuperar Contraseña 🔐</h2>
            <p style="text-align: center; color: #6c757d; margin-bottom: 30px; font-size: 15px;">Ingresa el correo de tu cuenta y la nueva contraseña que deseas usar.</p>

            <?php if(session()->getFlashdata('error')): ?>
                <div style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 8px; margin-bottom: 20px; text-align: center; border: 1px solid #f5c6cb;">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('auth/procesar_recuperacion') ?>" method="POST">
                <div class="input-group">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="correo" placeholder="Tu correo electrónico" required>
                </div>
                
                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="Tu nueva contraseña" required minlength="6">
                </div>

                <button type="submit" class="btn-recuperar">Restablecer Contraseña</button>
            </form>

            <div style="text-align: center; margin-top: 25px;">
                <a href="<?= base_url('login') ?>" style="color: #555; text-decoration: none; font-size: 15px; font-weight: 600;">
                    <i class="fas fa-arrow-left"></i> Volver al Login
                </a>
            </div>
        </div>
    </div>

</body>
</html>