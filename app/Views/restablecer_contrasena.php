<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Nueva Contraseña - DodoFood</title>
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
        .btn-guardar { width: 100%; padding: 15px; background-color: #198754; color: white; border: none; border-radius: 8px; font-size: 18px; font-weight: bold; cursor: pointer; transition: 0.3s; }
        .btn-guardar:hover { background-color: #157347; }
    </style>
</head>
<body class="fondo-animado">

    <!-- 🌟 BARRA MAESTRA INYECTADA AQUÍ -->
    <?= $this->include('navbar') ?>

    <div class="login-wrapper">
        <div class="login-card">
            <h2 style="color: #C1121F; text-align: center; margin-bottom: 10px;">Nueva Contraseña 🔐</h2>
            <p style="text-align: center; color: #6c757d; margin-bottom: 30px; font-size: 15px;">Ingresa tu nueva contraseña para acceder a tu cuenta.</p>

            <form action="<?= base_url('auth/guardar_nueva_contrasena') ?>" method="POST">
                <input type="hidden" name="token" value="<?= esc($token) ?>">

                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="Tu nueva contraseña" required minlength="6">
                </div>

                <button type="submit" class="btn-guardar"><i class="fas fa-save"></i> Guardar Contraseña</button>
            </form>
        </div>
    </div>

</body>
</html>