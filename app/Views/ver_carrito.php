<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tu Carrito - DodoFood</title>
    <link rel="stylesheet" href="<?= base_url('css/styles.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .cart-container {
            max-width: 650px;
            margin: 0 auto;
            background: #fff;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        }
        .cart-header {
            border-bottom: 2px dashed #eee;
            padding-bottom: 20px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .cart-header h2 {
            margin: 0;
            color: #212529;
            font-size: 26px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px;
            background: #f8f9fa;
            border-radius: 15px;
            margin-bottom: 15px;
            transition: transform 0.2s, box-shadow 0.2s;
            animation: slideInRight 0.4s ease forwards;
            opacity: 0;
        }
        .cart-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.06);
        }
        .item-details {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .item-icon {
            width: 55px;
            height: 55px;
            background: #FFD166;
            color: #C1121F;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
        }
        .item-info h4 {
            margin: 0 0 5px 0;
            color: #212529;
            font-size: 18px;
            font-weight: bold;
        }
        .item-info p {
            margin: 0;
            color: #6c757d;
            font-size: 14px;
        }
        .item-price {
            font-weight: 900;
            color: #198754;
            font-size: 19px;
        }
        .cart-summary {
            margin-top: 35px;
            padding-top: 25px;
            border-top: 2px dashed #eee;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            color: #495057;
            font-size: 16px;
        }
        .summary-total {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
            font-size: 24px;
            font-weight: 900;
            color: #C1121F;
        }
        /* Animaciones para los items del carrito y el botón */
        @keyframes slideInRight {
            0% { transform: translateX(50px); opacity: 0; }
            100% { transform: translateX(0); opacity: 1; }
        }
        @keyframes pulseBtn {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.03); }
        }
        
        .btn-pago-animado {
            animation: pulseBtn 2s infinite;
        }
        .btn-pago-animado:hover {
            animation: none;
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

    <div class="contenedor">
        <div class="cart-container">
            <div class="cart-header">
                <h2><i class="fas fa-shopping-bag"></i> Tu Bolsa</h2>
                <span style="background: #FFD166; color: #C1121F; padding: 6px 15px; border-radius: 20px; font-weight: 800; font-size: 14px;"><?= count($carrito) ?> items</span>
            </div>
            
            <?php if(!empty($carrito)): ?>
                <div class="cart-items">
                    <?php 
                        $total = 0;
                        $i = 1;
                        foreach($carrito as $item): 
                            $total += $item['precio']; 
                    ?>
                        <div class="cart-item" style="animation-delay: <?= $i * 0.1 ?>s">
                            <div class="item-details">
                                <div class="item-icon"><i class="fas fa-utensils"></i></div>
                                <div class="item-info">
                                    <h4><?= esc($item['nombre']) ?></h4>
                                    <p>Recién preparado</p>
                                </div>
                            </div>
                            <div class="item-price">
                                $<?= number_format($item['precio'], 2) ?>
                            </div>
                        </div>
                    <?php $i++; endforeach; ?>
                </div>
                
                <div class="cart-summary">
                    <div class="summary-row">
                        <span>Subtotal de productos</span>
                        <span>$<?= number_format($total, 2) ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Costo de recolección</span>
                        <span style="color: #198754; font-weight: bold;">Gratis</span>
                    </div>
                    <div class="summary-total">
                        <span>Total a pagar</span>
                        <span>$<?= number_format($total, 2) ?></span>
                    </div>
                </div>
                
                <div style="margin-top: 35px; text-align: center;">
                    <a href="<?= base_url('carrito/checkout') ?>" class="btn-llamativo btn-pago-animado" style="text-decoration: none; display: block; font-size: 20px; padding: 18px; border-radius: 12px;">
                        Proceder al Pago <i class="fas fa-arrow-right" style="margin-left: 10px;"></i>
                    </a>
                </div>
                
        <?php else: ?>
                <div style="text-align: center; padding: 40px 20px;">
                    <i class="fas fa-shopping-basket" style="font-size: 60px; color: #dee2e6; margin-bottom: 20px;"></i>
                    <h3 style="color: #495057; font-size: 22px;">Tu bolsa está vacía</h3>
                    <p style="color: #6c757d; margin-bottom: 30px;">¡Anímate a pedir algo delicioso de nuestros locales!</p>
                    <a href="<?= base_url('locales') ?>" class="btn-llamativo" style="text-decoration: none; border-radius: 25px; padding: 12px 30px;">
                        Ver Restaurantes
                    </a>
                </div>
        <?php endif; ?>
        </div>

        <?php if(!empty($carrito)): ?>
        <div style="text-align: center; margin-top: 40px; margin-bottom: 20px;">
            <a href="<?= base_url('locales') ?>" class="btn-volver" style="color: #fff; text-shadow: 1px 1px 2px rgba(0,0,0,0.5); font-weight: bold; text-decoration: none;"><i class="fas fa-arrow-left"></i> Seguir comprando</a>
        </div>
        <?php endif; ?>
    </div>

</body>
</html>