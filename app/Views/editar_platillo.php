<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Platillo - DodoFood</title>
    <link rel="stylesheet" href="<?= base_url('css/styles.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f4f7f6; margin: 0; padding: 0; }
        .edit-container { max-width: 600px; margin: 50px auto; background: white; padding: 40px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); border-top: 5px solid #FFB703; }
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
        <h2 style="color: #C1121F; text-align: center; margin-top: 0;"><i class="fas fa-edit"></i> Editar Platillo</h2>
        
        <form action="<?= base_url('platillos/actualizar/' . $platillo['id_platillo']) ?>" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Nombre del Platillo</label>
                <input type="text" name="nombre_platillo" class="form-control" value="<?= esc($platillo['nombre_platillo']) ?>" required>
            </div>
            <div class="form-group">
                <label>Descripción</label>
                <textarea name="descripcion" class="form-control" rows="3" required><?= esc($platillo['descripcion']) ?></textarea>
            </div>

            <!-- Selección de categoría -->
            <div class="form-group">
                <label for="categoria">Categoría del platillo</label>
                <select name="categoria" id="categoria" class="form-control">
                    <option value="">-- Selecciona una categoría --</option>
                    <option value="Comida" <?= (isset($platillo['categoria']) && $platillo['categoria'] == 'Comida') ? 'selected' : '' ?>>Comida</option>
                    <option value="Bebida" <?= (isset($platillo['categoria']) && $platillo['categoria'] == 'Bebida') ? 'selected' : '' ?>>Bebida</option>
                    <option value="Postre" <?= (isset($platillo['categoria']) && $platillo['categoria'] == 'Postre') ? 'selected' : '' ?>>Postre</option>
                    <?php if(!empty($categorias)): ?>
                        <?php foreach($categorias as $cat): ?>
                            <?php if(!empty($cat['categoria']) && !in_array($cat['categoria'], ['Comida', 'Bebida', 'Postre'])): ?>
                                <option value="<?= esc($cat['categoria']) ?>" <?= (isset($platillo['categoria']) && $platillo['categoria'] == $cat['categoria']) ? 'selected' : '' ?>><?= esc($cat['categoria']) ?></option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="nueva_categoria">O agrega una nueva categoría</label>
                <input type="text" name="nueva_categoria" id="nueva_categoria" class="form-control" placeholder="Ej: Entradas, Desayunos...">
                <small style="color: #777; display: block; margin-top: 5px;">Si escribes una nueva categoría, se ignorará la selección de arriba.</small>
            </div>

            <div class="form-group">
                <label>Precio ($)</label>
                <input type="number" step="0.01" name="precio" class="form-control" value="<?= esc($platillo['precio']) ?>" required>
            </div>
            <div class="form-group">
                <label>Foto del Platillo (Dejar en blanco para conservar la actual)</label>
                <input type="file" name="imagen" class="form-control" accept="image/*">
            </div>
            
            <button type="submit" class="btn-save"><i class="fas fa-save"></i> Guardar Cambios</button>
            <div style="text-align: center; margin-top: 25px;"><a href="<?= base_url('dueno/platillos') ?>" style="color: #e63946; text-decoration: none; font-weight: bold; font-size: 15px;"><i class="fas fa-arrow-left"></i> Cancelar y Volver</a></div>
        </form>
    </div>
</body>
</html>