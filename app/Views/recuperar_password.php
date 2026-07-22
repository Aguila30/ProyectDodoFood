<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recuperar Contraseña - DodoFood</title>
    <link rel="icon" type="image/png" href="<?= base_url('img/dodo_icon.png') ?>">
    <link rel="stylesheet" href="<?= base_url('css/styles.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f4f7f6; }
        .login-wrapper { display: flex; align-items: center; justify-content: center; max-width: 500px; margin: 60px auto; padding: 20px; }
        .login-card { background: white; flex: 1; padding: 40px; border-radius: 15px; box-shadow: 0 15px 35px rgba(193, 18, 31, 0.08); }
        .input-group { position: relative; margin-bottom: 20px; }
        .input-group i { position: absolute; top: 50%; left: 15px; transform: translateY(-50%); color: #C1121F; font-size: 1.2rem; }
        .input-group input { width: 100%; padding: 15px 15px 15px 45px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 16px; box-sizing: border-box; transition: 0.3s; }
        .input-group input:focus { border-color: #F77F00; outline: none; }
        .btn-recuperar { width: 100%; padding: 15px; background-color: #F77F00; color: white; border: none; border-radius: 8px; font-size: 18px; font-weight: bold; cursor: pointer; transition: 0.3s; }
        .btn-recuperar:hover { background-color: #C1121F; }
    </style>
</head>
<body class="fondo-animado">

    <!-- 🌟 BARRA MAESTRA INYECTADA AQUÍ -->
    <?= $this->include('navbar') ?>

    <div class="login-wrapper">
        <div class="login-card">
            <h2 style="color: #C1121F; text-align: center; margin-bottom: 10px;">Recuperar Contraseña 🔐</h2>
            <p style="text-align: center; color: #6c757d; margin-bottom: 30px; font-size: 15px;">Ingresa el correo asociado a tu cuenta. Te enviaremos un enlace seguro para restablecer tu contraseña.</p>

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

            <form action="<?= base_url('auth/enviar_recuperacion') ?>" method="POST">
                <div class="input-group">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="correo" placeholder="Tu correo electrónico" required>
                </div>

                <button type="submit" class="btn-recuperar"><i class="fas fa-paper-plane"></i> Enviar Enlace</button>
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