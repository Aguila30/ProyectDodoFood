<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Perfil del Negocio - DodoFood</title>
    <link rel="stylesheet" href="<?= base_url('css/styles.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f4f7f6; margin: 0; padding: 0; }
        .edit-container { max-width: 600px; margin: 50px auto; background: white; padding: 40px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); border-top: 5px solid #FF9F1C; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: bold; color: #555; margin-bottom: 8px; }
        .form-control { width: 100%; padding: 15px; border: 2px solid #eee; border-radius: 8px; box-sizing: border-box; font-size: 16px; transition: 0.3s; }
        .form-control:focus { border-color: #C1121F; outline: none; background-color: #fdfdfd; }
        .btn-save { background: #F77F00; color: white; border: none; padding: 15px; width: 100%; border-radius: 8px; font-size: 18px; font-weight: bold; cursor: pointer; transition: 0.3s; margin-top: 10px; }
        .btn-save:hover { background: #C1121F; transform: translateY(-2px); }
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

    <div class="edit-container">
        <h2 style="color: #C1121F; text-align: center; margin-top: 0;"><i class="fas fa-store"></i> Perfil del Negocio</h2>
        
        <?php if(session()->getFlashdata('success')): ?><div style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 8px; margin-bottom: 20px; text-align: center; border: 1px solid #c3e6cb;"><?= session()->getFlashdata('success') ?></div><?php endif; ?>

        <!-- El enctype="multipart/form-data" es fundamental para subir fotos -->
        <form action="<?= base_url('dueno/actualizar_perfil') ?>" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Nombre del Negocio</label>
                <input type="text" name="nombre_negocio" class="form-control" value="<?= esc($negocio['nombre_negocio']) ?>" required>
            </div>
            <div class="form-group">
                <label>Dirección</label>
                <input type="text" name="direccion" class="form-control" value="<?= esc($negocio['direccion']) ?>" required>
            </div>
            <div class="form-group">
                <label>Descripción Corta</label>
                <textarea name="descripcion" class="form-control" rows="4" required><?= esc($negocio['descripcion']) ?></textarea>
            </div>
            <div class="form-group">
                <label>Foto del Negocio (Opcional - Sube una nueva para reemplazar)</label>
                <input type="file" name="imagen" class="form-control" accept="image/*">
            </div>
            
            <button type="submit" class="btn-save"><i class="fas fa-save"></i> Guardar Cambios</button>
            <div style="text-align: center; margin-top: 25px;"><a href="<?= base_url('panel_dueno') ?>" style="color: #e63946; text-decoration: none; font-weight: bold; font-size: 15px;"><i class="fas fa-arrow-left"></i> Volver al Panel</a></div>
        </form>
    </div>
</body>
</html>