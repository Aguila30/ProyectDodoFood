<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Control - DodoFood</title>
    <link rel="icon" type="image/png" href="<?= base_url('img/dodo_icon.png') ?>">
    <link rel="stylesheet" href="<?= base_url('css/styles.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .grid-panel { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 30px; }
        .opcion-card { background: white; padding: 30px; border-radius: 12px; border: 1px solid #E9D8A6; text-decoration: none; color: inherit; transition: 0.3s; text-align: center; }
        .opcion-card h3 { color: #C1121F; margin-top: 0; }
        .opcion-card:hover { transform: translateY(-5px); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        
        .status-box { background: white; border: 2px dashed #ddd; padding: 25px; text-align: center; border-radius: 12px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .badge-estado { padding: 8px 20px; border-radius: 20px; font-weight: bold; font-size: 16px; text-transform: uppercase; display: inline-block; margin-bottom: 15px; }
        .badge-abierto { background: #d4edda; color: #155724; }
        .badge-cerrado { background: #f8d7da; color: #721c24; }
        
        .btn-toggle { display: inline-block; padding: 12px 25px; border-radius: 25px; font-weight: bold; text-decoration: none; transition: 0.3s; font-size: 16px; }
        .toggle-abrir { background: #198754; color: white; }
        .toggle-cerrar { background: #dc3545; color: white; }
        .btn-toggle:hover { opacity: 0.9; transform: scale(1.02); }
        
        .btn-mp { background: #009ee3; color: white; display: inline-block; padding: 15px 30px; border-radius: 8px; font-size: 16px; font-weight: bold; text-decoration: none; transition: 0.3s; margin-top: 10px; }
        .btn-mp:hover { background: #007ebd; }
    </style>
</head>
<body class="fondo-animado">

    <!-- 🌟 BARRA MAESTRA INYECTADA AQUÍ -->
    <?= $this->include('navbar') ?>

    <div class="contenedor">
        
        <?php if(session()->getFlashdata('success')): ?>
            <div style="background-color: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 25px; text-align: center; font-weight: bold;">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <div class="status-box">
            <h2 style="margin-top:0; color: #333;">Estado de tu Local</h2>
            
            <?php if(isset($tiene_mp) && $tiene_mp): ?>
                
                <?php if($negocio['estatus'] === 'abierto'): ?>
                    <span class="badge-estado badge-abierto"><i class="fas fa-door-open"></i> Abierto y recibiendo pedidos</span><br>
                    <a href="<?= base_url('dueno/toggle_estatus') ?>" class="btn-toggle toggle-cerrar"><i class="fas fa-power-off"></i> Cerrar Local Ahora</a>
                <?php else: ?>
                    <span class="badge-estado badge-cerrado"><i class="fas fa-door-closed"></i> Cerrado temporalmente</span><br>
                    <a href="<?= base_url('dueno/toggle_estatus') ?>" class="btn-toggle toggle-abrir"><i class="fas fa-power-off"></i> Abrir Local Ahora</a>
                <?php endif; ?>
                
            <?php else: ?>
                
                <span class="badge-estado badge-cerrado"><i class="fas fa-lock"></i> Ventas Bloqueadas</span>
                <p style="color: #555; margin: 15px auto; max-width: 600px; font-size: 16px;">
                    Para poder abrir tu local y empezar a vender, es necesario que vincules tu cuenta. Así recibirás el dinero de tus ventas directamente, sin intermediarios ni demoras.
                </p>
                <a href="<?= base_url('dueno/vincular_mp') ?>" class="btn-mp">
                    <i class="fas fa-link"></i> Vincular mi cuenta de Mercado Pago
                </a>
                
            <?php endif; ?>
        </div>

        <h2>¿Qué deseas gestionar hoy?</h2>
        
        <div class="grid-panel">
            <a href="<?= base_url('dueno/perfil') ?>" class="opcion-card">
                <h3><i class="fas fa-store"></i> Perfil del Negocio</h3>
                <p>Sube la foto y actualiza la información y horarios de tu restaurante.</p>
            </a>

            <a href="<?= base_url('dueno/platillos') ?>" class="opcion-card">
                <h3><i class="fas fa-utensils"></i> Gestionar Alimentos</h3>
                <p>Ver todos tus platillos, agregar nuevos, editar precios o eliminarlos.</p>
            </a>

            <a href="<?= base_url('pedidos/pendientes') ?>" class="opcion-card">
                <h3><i class="fas fa-concierge-bell"></i> Ver Pedidos</h3>
                <p>Revisa las órdenes entrantes y cambia su estatus en tiempo real.</p>
            </a>
        </div>
    </div>
</body>
</html>