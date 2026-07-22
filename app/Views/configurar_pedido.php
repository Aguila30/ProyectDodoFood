<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Configurar - DodoFood</title>
    <link rel="icon" type="image/png" href="<?= base_url('img/dodo_icon.png') ?>">
    <link rel="stylesheet" href="<?= base_url('css/styles.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .config-container { max-width: 500px; margin: 50px auto; background: white; padding: 40px; border-radius: 20px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .qty-controls { display: flex; justify-content: center; align-items: center; gap: 20px; margin: 30px 0; }
        .btn-qty { background: #f8f9fa; border: 2px solid #eee; width: 50px; height: 50px; border-radius: 50%; font-size: 20px; color: #C1121F; cursor: pointer; transition: 0.2s; font-weight: bold; }
        .btn-qty:hover { background: #eee; }
        #qty-display { font-size: 30px; font-weight: 900; color: #212529; width: 40px; }
        .btn-add { background: #F77F00; color: white; border: none; padding: 15px 30px; border-radius: 50px; font-size: 18px; font-weight: bold; cursor: pointer; transition: 0.3s; width: 100%; display: block; }
        .btn-add:hover { background: #C1121F; transform: translateY(-3px); }
    </style>
</head>
<body class="fondo-animado">
    <div class="config-container">
        <h2 style="color: #212529; margin-top:0;"><?= esc($platillo['nombre_platillo']) ?></h2>
        <p style="color: #666;"><?= esc($platillo['descripcion']) ?></p>
        <h3 style="color: #198754; font-size: 24px;">$<span id="precio-unitario"><?= $platillo['precio'] ?></span></h3>

        <form action="<?= base_url('carrito/agregar') ?>" method="POST">
            <input type="hidden" name="id_platillo" value="<?= $platillo['id_platillo'] ?>">
            <input type="hidden" name="cantidad" id="input-cantidad" value="1">
            
            <div class="qty-controls">
                <button type="button" class="btn-qty" onclick="cambiarCant(-1)"><i class="fas fa-minus"></i></button>
                <div id="qty-display">1</div>
                <button type="button" class="btn-qty" onclick="cambiarCant(1)"><i class="fas fa-plus"></i></button>
            </div>

            <button type="submit" class="btn-add">Agregar por $<span id="precio-total"><?= $platillo['precio'] ?></span></button>
        </form>
        
        <br>
        <a href="javascript:history.back()" style="color: #666; text-decoration:none;"><i class="fas fa-arrow-left"></i> Cancelar</a>
    </div>

    <script>
        let cant = 1;
        let precio = <?= $platillo['precio'] ?>;
        function cambiarCant(valor) {
            cant += valor;
            if(cant < 1) cant = 1;
            document.getElementById('qty-display').innerText = cant;
            document.getElementById('input-cantidad').value = cant;
            document.getElementById('precio-total').innerText = (cant * precio).toFixed(2);
        }
    </script>
</body>
</html>