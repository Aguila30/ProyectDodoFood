<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Platillo - DodoFood</title>
    <link rel="icon" type="image/png" href="<?= base_url('img/dodo_icon.png') ?>">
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

    <?= $this->include('navbar') ?>

    <div class="edit-container">
        <h2 style="color: #C1121F; text-align: center; margin-top: 0;"><i class="fas fa-edit"></i> Editar Platillo</h2>
        
        <form action="<?= base_url('platillos/actualizar/' . $platillo['id_platillo']) ?>" method="POST" enctype="multipart/form-data" onsubmit="return validarCategoria()">
            <div class="form-group">
                <label>Nombre del Platillo</label>
                <input type="text" name="nombre_platillo" class="form-control" value="<?= esc($platillo['nombre_platillo']) ?>" required>
            </div>
            <div class="form-group">
                <label>Descripción</label>
                <textarea name="descripcion" class="form-control" rows="3" required><?= esc($platillo['descripcion']) ?></textarea>
            </div>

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
            </div>

            <div class="form-group">
                <label>Precio ($)</label>
                <input type="number" step="0.01" min="0" name="precio" class="form-control" value="<?= esc($platillo['precio']) ?>" required>
            </div>
            <div class="form-group">
                <label>Foto del Platillo (Dejar en blanco para conservar la actual)</label>
                <input type="file" name="imagen" class="form-control" accept="image/*">
            </div>
            
            <button type="submit" class="btn-save"><i class="fas fa-save"></i> Guardar Cambios</button>
            <div style="text-align: center; margin-top: 25px;"><a href="<?= base_url('dueno/platillos') ?>" style="color: #e63946; text-decoration: none; font-weight: bold; font-size: 15px;"><i class="fas fa-arrow-left"></i> Cancelar y Volver</a></div>
        </form>
    </div>

    <script>
        function validarCategoria() {
            var catSelect = document.getElementById('categoria').value;
            var catNueva = document.getElementById('nueva_categoria').value.trim();
            
            if(catSelect === '' && catNueva === '') {
                alert('Es obligatorio asignar una categoría al platillo. Por favor selecciona una de la lista o escribe una nueva.');
                return false;
            }
            return true;
        }
    </script>
</body>
</html>