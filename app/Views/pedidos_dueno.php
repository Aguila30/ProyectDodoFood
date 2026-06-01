<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    
    <!-- Forzar al navegador a NO guardar la página en Caché -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
    <meta http-equiv="Pragma" content="no-cache" />
    <meta http-equiv="Expires" content="0" />
    
    <title>Pedidos Pendientes - DodoFood</title>
    <link rel="stylesheet" href="<?= base_url('css/styles.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f4f7f6; }
        .pedidos-container { max-width: 900px; margin: 40px auto; padding: 0 20px; }
        .header-title { color: #C1121F; margin: 0; display: flex; align-items: center; gap: 10px; }
        .pedido-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
            border: 1px solid #e0e0e0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-left: 6px solid #F77F00;
            transition: all 0.3s ease;
        }
        .pedido-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.12);
            border-left-color: #C1121F;
        }
        
        /* Clases adicionales para tarjetas finalizadas */
        /* Hacemos TODO el recuadro interior y bordes de color verde para que resalte mucho más */
        .card-listo, .pedido-card.card-listo { background-color: #d4edda !important; border: 2px solid #28a745 !important; border-left: 8px solid #198754 !important; box-shadow: 0 5px 15px rgba(25,135,84,0.15) !important; }
        .card-listo:hover { background-color: #c3e6cb !important; }
        .card-listo .pedido-info h3, .card-listo .pedido-info p, .card-listo .pedido-total .monto { color: #155724 !important; }
        .card-listo .pedido-info p i, .card-listo .pedido-info h3 i { color: #198754 !important; }

        .card-cancelado, .pedido-card.card-cancelado { border-left-color: #dc3545 !important; background-color: #fff5f5 !important; opacity: 0.8; }
        .card-cancelado:hover { opacity: 1; }

        .pedido-info { flex: 1; }
        .pedido-info h3 { margin: 0 0 10px 0; color: #212529; font-size: 20px; display: flex; align-items: center; gap: 10px; }
        .pedido-info p { margin: 0; color: #6c757d; font-size: 15px; display: flex; align-items: center; gap: 8px; }
        .pedido-total {
            text-align: right;
        }
        .pedido-total .monto {
            font-size: 26px;
            font-weight: 900;
            color: #C1121F;
            display: block;
            margin-bottom: 10px;
        }
        .badge-estado {
            padding: 6px 15px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            display: inline-block;
        }
        .estado-pendiente { background-color: #fff3cd; color: #856404; border: 1px solid #ffeeba; }
        .estado-preparando { background-color: #cce5ff; color: #856404; border: 1px solid #b8daff; }
        .estado-listo { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .estado-default { background-color: #e2e3e5; color: #383d41; border: 1px solid #d6d8db; }
        .estado-cancelado { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        
        .btn-accion {
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .btn-listo { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .btn-listo:hover { background-color: #c3e6cb; }
        .btn-cancelar { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .btn-cancelar:hover { background-color: #f5c6cb; }
        .btn-eliminar-ind { background-color: #6c757d; color: white; border: 1px solid #5a6268; }
        .btn-eliminar-ind:hover { background-color: #5a6268; color: white; }
        .btn-limpiar { background-color: #e63946; color: white; border: none; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: bold; transition: 0.3s; display: inline-flex; align-items: center; gap: 8px; }
        .btn-limpiar:hover { background-color: #d90429; transform: translateY(-2px); box-shadow: 0 4px 10px rgba(230,57,70,0.3); }
        
        @media (max-width: 600px) {
            .pedido-card { flex-direction: column; align-items: flex-start; gap: 15px; }
            .pedido-total { text-align: left; }
        }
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
    <div class="pedidos-container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; flex-wrap: wrap; gap: 15px;">
            <h2 class="header-title"><i class="fas fa-clipboard-list"></i> Gestión de Órdenes</h2>
            <a href="<?= base_url('pedidos/limpiar') ?>" class="btn-limpiar" onclick="return confirm('¿Estás seguro de que quieres eliminar TODO el historial de pedidos finalizados y cancelados? Esta acción no se puede deshacer.');"><i class="fas fa-trash-alt"></i> Limpiar Historial</a>
        </div>
        
        <?php if(session()->getFlashdata('success')): ?>
            <div style="background-color: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center;">
                <i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>
        <?php if(session()->getFlashdata('error')): ?>
            <div style="background-color: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center;">
                <i class="fas fa-exclamation-circle"></i> <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <?php if(!empty($pedidos)): ?>
            <?php foreach($pedidos as $p): ?>
                <?php 
                    // Asignamos una clase CSS basada en el estado del pedido
                    $claseEstado = 'estado-default';
                    $claseCard = '';
                    $estadoLower = strtolower(trim($p['estado']));
                    
                    if ($estadoLower === 'pendiente') {
                        $claseEstado = 'estado-pendiente';
                    } elseif ($estadoLower === 'preparando') {
                        $claseEstado = 'estado-preparando';
                    } elseif ($estadoLower === 'listo' || $estadoLower === 'completado') {
                        $claseEstado = 'estado-listo';
                        $claseCard = 'card-listo';
                    } elseif ($estadoLower === 'cancelado') {
                        $claseEstado = 'estado-cancelado';
                        $claseCard = 'card-cancelado';
                    }
                ?>
                <div class="pedido-card <?= $claseCard ?>">
                    <div class="pedido-info">
                        <h3><i class="fas fa-shopping-bag" style="color: #F77F00;"></i> Nueva Orden</h3>
                        <p><i class="far fa-clock"></i> Recibida el: <?= date('d/m/Y - h:i A', strtotime($p['fecha_pedido'])) ?></p>
                    </div>
                    <div class="pedido-total">
                        <span class="monto">$<?= number_format($p['total'], 2) ?></span>
                        <span class="badge-estado <?= $claseEstado ?>"><?= esc($p['estado']) ?></span>
                        
                        <div style="margin-top: 15px; display: flex; gap: 10px; justify-content: flex-end;">
                            <?php if($estadoLower !== 'listo' && $estadoLower !== 'cancelado'): ?>
                                <a href="<?= base_url('pedidos/actualizar_estado/' . $p['id_pedido'] . '/listo') ?>" class="btn-accion btn-listo"><i class="fas fa-check"></i> Listo</a>
                                <a href="<?= base_url('pedidos/actualizar_estado/' . $p['id_pedido'] . '/cancelado') ?>" class="btn-accion btn-cancelar" onclick="return confirm('¿Seguro que deseas cancelar este pedido?');"><i class="fas fa-times"></i> Cancelar</a>
                            <?php else: ?>
                                <!-- Botón de eliminar que aparece solo cuando el pedido ya está listo o cancelado -->
                                <a href="<?= base_url('pedidos/eliminar/' . $p['id_pedido']) ?>" class="btn-accion btn-eliminar-ind" onclick="return confirm('¿Seguro que deseas eliminar este pedido permanentemente?');"><i class="fas fa-trash"></i> Eliminar</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div style="text-align: center; background: white; padding: 50px 20px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                <i class="fas fa-box-open" style="font-size: 60px; color: #ddd; margin-bottom: 20px;"></i>
                <h3 style="color: #555;">No hay pedidos en este momento</h3>
                <p style="color: #888;">Cuando los clientes realicen compras, aparecerán aquí.</p>
            </div>
        <?php endif; ?>
        
        <div style="text-align: center; margin-top: 40px; margin-bottom: 30px;">
            <a href="<?= base_url('panel_dueno') ?>" style="color: #C1121F; text-decoration: none; font-weight: bold; font-size: 16px;"><i class="fas fa-arrow-left"></i> Volver al Panel Principal</a>
        </div>
    </div>
</body>
</html>