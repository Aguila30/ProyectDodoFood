<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuario - Admin Panel</title>
    <link rel="stylesheet" href="<?= base_url('css/styles.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f4f7f6; margin: 0; padding: 0; }
        .topbar-simple { background: rgba(193, 18, 31, 0.9); padding: 15px; text-align: center; backdrop-filter: blur(10px); }
        .edit-container { max-width: 600px; margin: 50px auto; background: white; padding: 40px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); border-top: 5px solid #F77F00; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: bold; color: #555; margin-bottom: 8px; }
        .form-control { width: 100%; padding: 15px; border: 2px solid #eee; border-radius: 8px; box-sizing: border-box; font-size: 16px; transition: 0.3s; }
        .form-control:focus { border-color: #F77F00; outline: none; background-color: #fdfdfd; }
        .btn-save { background: #F77F00; color: white; border: none; padding: 15px; width: 100%; border-radius: 8px; font-size: 18px; font-weight: bold; cursor: pointer; transition: 0.3s; margin-top: 10px; }
        .btn-save:hover { background: #C1121F; transform: translateY(-2px); }
    </style>
</head>
<body class="fondo-animado">
    <div class="topbar-simple">
        <div class="logo-badge">
            <div class="logo-icon"><img src="<?= base_url('img/dodo_realista.png') ?>" alt="Dodo Logo" style="width:30px;"></div>
            <div class="logo-text" style="font-size: 24px;">Dodo<span>Food</span></div>
        </div>
    </div>

    <div class="edit-container">
        <h2 style="color: #C1121F; text-align: center; margin-top: 0;"><i class="fas fa-user-edit"></i> Editar Usuario</h2>
        
        <?php if(session()->getFlashdata('error')): ?>
            <div style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 8px; margin-bottom: 20px; text-align: center; border: 1px solid #f5c6cb;"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>
        <?php if(session()->getFlashdata('success')): ?>
            <div style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 8px; margin-bottom: 20px; text-align: center; border: 1px solid #c3e6cb;"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>

        <form action="<?= base_url('admin/usuario/actualizar/' . $usuario['id_usuario']) ?>" method="POST">
            <div class="form-group">
                <label>Nombre Completo</label>
                <input type="text" name="nombre" class="form-control" value="<?= esc($usuario['nombre']) ?>" required>
            </div>
            <div class="form-group">
                <label>Correo Electrónico</label>
                <input type="email" name="correo" class="form-control" value="<?= esc($usuario['correo']) ?>" required>
            </div>
            <div class="form-group">
                <label>Teléfono (Opcional)</label>
                <input type="tel" name="telefono" class="form-control" value="<?= esc($usuario['telefono'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Contraseña (Opcional - dejar en blanco para no cambiarla)</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••">
            </div>
            <div class="form-group">
                <label>Rol de Usuario</label>
                <select name="rol" class="form-control" required>
                    <option value="cliente" <?= $usuario['rol'] == 'cliente' ? 'selected' : '' ?>>Cliente</option>
                    <option value="dueno" <?= $usuario['rol'] == 'dueno' ? 'selected' : '' ?>>Dueño de Restaurante</option>
                    <option value="admin" <?= $usuario['rol'] == 'admin' ? 'selected' : '' ?>>Administrador</option>
                </select>
            </div>
            <button type="submit" class="btn-save"><i class="fas fa-save"></i> Guardar Cambios</button>
            <div style="text-align: center; margin-top: 25px;">
                <a href="<?= base_url('admin/dashboard') ?>" style="color: #e63946; text-decoration: none; font-weight: bold; font-size: 15px;">
                    <i class="fas fa-times-circle"></i> Cancelar y Volver
                </a>
            </div>
        </form>
    </div>
</body>
</html>