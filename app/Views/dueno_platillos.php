<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Platillos - DodoFood</title>
    <link rel="icon" type="image/png" href="<?= base_url('img/dodo_icon.png') ?>">
    <link rel="stylesheet" href="<?= base_url('css/styles.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f4f7f6; }
        .platillos-container { max-width: 1000px; margin: 40px auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .header-actions { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #eee; padding-bottom: 20px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background-color: #f8f9fa; color: #C1121F; }
        .img-thumb { width: 60px; height: 60px; object-fit: cover; border-radius: 8px; }
        .btn-action { width: 35px; height: 35px; display: inline-flex; align-items: center; justify-content: center; border-radius: 8px; color: white; text-decoration: none; transition: 0.2s; margin-right: 5px; }
        .btn-edit { background: #FFB703; color: #C1121F; }
        .btn-edit:hover { background: #FF9F1C; }
        .btn-delete { background: #e63946; }
        .btn-delete:hover { background: #d90429; }
        .form-control { width: 100%; padding: 12px 15px; border: 2px solid #eee; border-radius: 8px; box-sizing: border-box; font-size: 16px; transition: 0.3s; }
        .form-control:focus { border-color: #C1121F; outline: none; background-color: #fdfdfd; }
    </style>
</head>
<body class="fondo-animado">
    
    <!-- 🌟 AQUÍ INYECTAMOS LA BARRA MAESTRA -->
    <?= $this->include('navbar') ?>

    <div class="contenedor">
        <div class="platillos-container">
            <div class="header-actions">
                <h2 style="color: #C1121F; margin: 0;"><i class="fas fa-hamburger"></i> Gestión de Menú</h2>
                <a href="<?= base_url('platillos/nuevo') ?>" class="btn-llamativo" style="text-decoration: none; padding: 10px 20px;"><i class="fas fa-plus"></i> Nuevo Platillo</a>
            </div>
            
            <div style="margin-bottom: 25px; position: relative;">
                <i class="fas fa-search" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #aaa; font-size: 18px;"></i>
                <input type="text" id="buscadorPlatillos" class="form-control" placeholder="Buscar platillo por nombre o descripción..." style="padding-left: 45px;" onkeyup="filtrarPlatillos()">
            </div>

            <?php if(session()->getFlashdata('success')): ?>
                <div style="background-color: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center;">
                    <i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>

            <table>
                <thead><tr><th>Imagen</th><th>Platillo</th><th>Precio</th><th>Acciones</th></tr></thead>
                <tbody>
                    <?php if(!empty($platillos)): ?>
                        <?php foreach($platillos as $p): ?>
                        <tr>
                            <td>
                                <?php if(!empty($p['imagen_url'])): ?>
                                    <img src="<?= base_url('img/platillos/' . $p['imagen_url']) ?>" class="img-thumb">
                                <?php else: ?>
                                    <div class="img-thumb" style="background: #eee; display: flex; align-items: center; justify-content: center; color: #aaa;"><i class="fas fa-image"></i></div>
                                <?php endif; ?>
                            </td>
                            <td><strong><?= esc($p['nombre_platillo']) ?></strong><br><small style="color: #888;"><?= esc($p['descripcion']) ?></small></td>
                            <td style="font-weight: bold; color: #F77F00;">$<?= number_format($p['precio'], 2) ?></td>
                            <td>
                                <a href="<?= base_url('platillos/editar/' . $p['id_platillo']) ?>" class="btn-action btn-edit" title="Editar"><i class="fas fa-edit"></i></a>
                                <a href="<?= base_url('platillos/eliminar/' . $p['id_platillo']) ?>" onclick="return confirm('¿Seguro que deseas eliminar este platillo?')" class="btn-action btn-delete" title="Eliminar"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="4" style="text-align: center; color: #888; padding: 30px;">No tienes platillos registrados en tu menú aún.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
            <div style="text-align: center; margin-top: 30px;"><a href="<?= base_url('panel_dueno') ?>" style="color: #C1121F; text-decoration: none; font-weight: bold;">← Volver al Panel Principal</a></div>
        </div>
    </div>

    <script>
        function filtrarPlatillos() {
            let input = document.getElementById("buscadorPlatillos").value.toLowerCase();
            let table = document.querySelector("table tbody");
            let rows = table.getElementsByTagName("tr");

            for (let i = 0; i < rows.length; i++) {
                if (rows[i].cells.length === 1) continue;
                let textoFila = rows[i].cells[1].textContent.toLowerCase();
                rows[i].style.display = textoFila.includes(input) ? "" : "none";
            }
        }
    </script>
</body>
</html>