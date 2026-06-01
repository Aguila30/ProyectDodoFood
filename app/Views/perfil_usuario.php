<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Perfil - DodoFood</title>
    <link rel="stylesheet" href="<?= base_url('css/styles.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { 
            margin: 0; 
            padding: 0; 
            background: linear-gradient(-45deg, #d90429, #FF9F1C, #023E8A, #007F5F);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            min-height: 100vh;
            position: relative;
        }
        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        
        /* --- FONDO ANIMADO DE COMIDA FLOTANTE --- */
        .bg-bubbles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            overflow: hidden;
            margin: 0;
            padding: 0;
            pointer-events: none;
        }
        .bg-bubbles i {
            position: absolute;
            display: block;
            color: rgba(255, 255, 255, 0.2);
            bottom: -150px;
            animation: floatUp 25s infinite linear;
            text-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .bg-bubbles i:nth-child(1) { left: 10%; font-size: 80px; animation-duration: 15s; }
        .bg-bubbles i:nth-child(2) { left: 25%; font-size: 50px; animation-duration: 12s; animation-delay: 2s; }
        .bg-bubbles i:nth-child(3) { left: 40%; font-size: 100px; animation-duration: 18s; animation-delay: 4s; }
        .bg-bubbles i:nth-child(4) { left: 60%; font-size: 60px; animation-duration: 14s; animation-delay: 0s; }
        .bg-bubbles i:nth-child(5) { left: 75%; font-size: 110px; animation-duration: 20s; animation-delay: 3s; }
        .bg-bubbles i:nth-child(6) { left: 90%; font-size: 70px; animation-duration: 16s; animation-delay: 1s; }
        .bg-bubbles i:nth-child(7) { left: 15%; font-size: 90px; animation-duration: 19s; animation-delay: 5s; }
        .bg-bubbles i:nth-child(8) { left: 50%; font-size: 45px; animation-duration: 11s; animation-delay: 2s; }
        .bg-bubbles i:nth-child(9) { left: 80%; font-size: 85px; animation-duration: 17s; animation-delay: 4s; }
        .bg-bubbles i:nth-child(10) { left: 35%; font-size: 120px; animation-duration: 22s; animation-delay: 0s; }

        @keyframes floatUp {
            0% { transform: translateY(0) rotate(0deg); opacity: 1; }
            100% { transform: translateY(-1200px) rotate(600deg); opacity: 0; }
        }

        .navbar {
            background: rgba(193, 18, 31, 0.6) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255,255,255,0.1);
            position: relative;
            z-index: 2;
        }
        .edit-container { position: relative; z-index: 2; max-width: 600px; margin: 50px auto; background: rgba(255, 255, 255, 0.85); padding: 40px; border-radius: 25px; box-shadow: 0 20px 50px rgba(0,0,0,0.3); border: 1px solid rgba(255,255,255,0.4); border-top: 5px solid #FF9F1C; backdrop-filter: blur(15px); }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: bold; color: #555; margin-bottom: 8px; }
        .form-control { width: 100%; padding: 15px; border: 2px solid #eee; border-radius: 8px; box-sizing: border-box; font-size: 16px; transition: 0.3s; }
        .form-control:focus { border-color: #C1121F; outline: none; background-color: #fdfdfd; }
        .btn-save { background: linear-gradient(45deg, #FF9F1C, #FFD166); color: #C1121F; border: none; padding: 15px; width: 100%; border-radius: 50px; font-size: 18px; font-weight: 900; cursor: pointer; transition: 0.3s; margin-top: 10px; box-shadow: 0 8px 20px rgba(255, 159, 28, 0.4); }
        .btn-save:hover { transform: translateY(-3px) scale(1.02); box-shadow: 0 12px 25px rgba(255, 159, 28, 0.6); }
        .avatar-preview { width: 150px; height: 150px; border-radius: 50%; object-fit: cover; border: 5px solid #FFD166; margin: 0 auto 20px auto; display: block; box-shadow: 0 10px 25px rgba(0,0,0,0.2); transition: transform 0.3s; }
        .avatar-preview:hover { transform: scale(1.05) rotate(5deg); }
        .avatar-icon-placeholder { width: 150px; height: 150px; border-radius: 50%; background: #eee; display: flex; align-items: center; justify-content: center; color: #aaa; font-size: 60px; margin: 0 auto 20px auto; border: 5px solid #FFD166; box-shadow: 0 10px 25px rgba(0,0,0,0.2); transition: transform 0.3s; }
        .avatar-icon-placeholder:hover { transform: scale(1.05) rotate(-5deg); }
    </style>
</head>
<body>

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

    <div class="edit-container">
        <h2 style="color: #C1121F; text-align: center; margin-top: 0;"><i class="fas fa-user-circle"></i> Mi Perfil</h2>
        
        <?php if(session()->getFlashdata('success')): ?><div style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 8px; margin-bottom: 20px; text-align: center; border: 1px solid #c3e6cb;"><?= session()->getFlashdata('success') ?></div><?php endif; ?>

        <?php if(!empty($usuario['foto_perfil'])): ?>
            <img src="<?= base_url('img/usuarios/' . $usuario['foto_perfil']) ?>" class="avatar-preview" alt="Foto de perfil">
        <?php else: ?>
            <div class="avatar-icon-placeholder"><i class="fas fa-user"></i></div>
        <?php endif; ?>

        <form action="<?= base_url('usuario/actualizar') ?>" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Nombre Completo</label>
                <input type="text" name="nombre" class="form-control" value="<?= esc($usuario['nombre']) ?>" required>
            </div>
            <div class="form-group">
                <label>Correo Electrónico</label>
                <input type="email" name="correo" class="form-control" value="<?= esc($usuario['correo']) ?>" required>
            </div>
            <div class="form-group">
                <label>Cambiar Contraseña (Déjalo en blanco para mantener la actual)</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••">
            </div>
            <div class="form-group">
                <label>Foto de Perfil (Opcional)</label>
                <input type="file" name="foto_perfil" class="form-control" accept="image/*">
            </div>
            
            <button type="submit" class="btn-save"><i class="fas fa-save"></i> Guardar Cambios</button>
            <div style="text-align: center; margin-top: 25px;"><a href="<?= base_url('/') ?>" style="color: #e63946; text-decoration: none; font-weight: bold; font-size: 15px;"><i class="fas fa-arrow-left"></i> Volver al Inicio</a></div>
        </form>
    </div>
</body>
</html>