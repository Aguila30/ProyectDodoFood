<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tu Carrito - DodoFood</title>
    <link rel="icon" type="image/png" href="<?= base_url('img/dodo_icon.png') ?>">
    <link rel="stylesheet" href="<?= base_url('css/styles.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .cart-container { max-width: 650px; margin: 0 auto; background: #fff; border-radius: 20px; padding: 30px; box-shadow: 0 10px 40px rgba(0,0,0,0.08); }
        .cart-header { border-bottom: 2px dashed #eee; padding-bottom: 20px; margin-bottom: 25px; display: flex; justify-content: space-between; align-items: center; }
        .cart-header h2 { margin: 0; color: #212529; font-size: 26px; display: flex; align-items: center; gap: 10px; }
        .cart-item { display: flex; justify-content: space-between; align-items: center; padding: 18px; background: #f8f9fa; border-radius: 15px; margin-bottom: 15px; transition: transform 0.2s, box-shadow 0.2s; animation: slideInRight 0.4s ease forwards; opacity: 0; }
        .cart-item:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0,0,0,0.06); }
        .item-details { display: flex; align-items: center; gap: 15px; }
        .item-icon { width: 55px; height: 55px; background: #FFD166; color: #C1121F; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 26px; }
        .item-info h4 { margin: 0 0 5px 0; color: #212529; font-size: 18px; font-weight: bold; }
        .item-info p { margin: 0; color: #6c757d; font-size: 14px; }
        .item-price { font-weight: 900; color: #198754; font-size: 19px; }
        .cart-summary { margin-top: 35px; padding-top: 25px; border-top: 2px dashed #eee; }
        .summary-row { display: flex; justify-content: space-between; margin-bottom: 12px; color: #495057; font-size: 16px; }
        .summary-total { display: flex; justify-content: space-between; margin-top: 20px; font-size: 24px; font-weight: 900; color: #C1121F; }
        @keyframes slideInRight { 0% { transform: translateX(50px); opacity: 0; } 100% { transform: translateX(0); opacity: 1; } }
        @keyframes pulseBtn { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.03); } }
        .btn-pago-animado { animation: pulseBtn 2s infinite; }
        .btn-pago-animado:hover { animation: none; }
    </style>
</head>
<body class="fondo-animado">

    <?= $this->include('navbar') ?>

    <div class="contenedor">
        <div class="cart-container">
            <?php if(session()->getFlashdata('error')): ?>
                <div style="background-color: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 25px; text-align: center; border: 1px solid #f5c6cb; font-weight: bold;">
                    <i class="fas fa-exclamation-triangle"></i> <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>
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
                            $total += $item['subtotal']; 
                    ?>
                        <div class="cart-item" style="animation-delay: <?= $i * 0.1 ?>s">
                            <div class="item-details" style="flex:1;">
                                <div class="item-icon"><i class="fas fa-utensils"></i></div>
                                <div class="item-info">
                                    <h4><?= esc($item['nombre']) ?></h4>
                                    <p><b style="color: #F77F00;"><?= $item['cantidad'] ?>x</b> ($<?= number_format($item['precio'], 2) ?> c/u)</p>
                                </div>
                            </div>
                            
                            <div style="display: flex; align-items: center; gap: 20px;">
                                <div class="item-price">
                                    $<?= number_format($item['subtotal'], 2) ?>
                                </div>
                                <a href="<?= base_url('carrito/eliminar/' . $item['id_linea']) ?>" style="color: #dc3545; font-size: 20px; transition: 0.3s;" title="Quitar del carrito" onmouseover="this.style.color='#721c24'" onmouseout="this.style.color='#dc3545'">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </div>
                        </div>
                    <?php $i++; endforeach; ?>
                </div>
                
                <div class="cart-summary">
                    <div class="summary-row">
                        <span>Subtotal de productos</span>
                        <span>$<?= number_format($total, 2) ?></span>
                    </div>
                    <div class="summary-total">
                        <span>Total a pagar</span>
                        <span>$<?= number_format($total, 2) ?></span>
                    </div>
                </div>
                
               <form action="<?= base_url('pedidos/confirmar') ?>" method="POST" style="margin-top: 30px;">
                    
                    <!-- NUEVO: Selector de Tipo de Consumo -->
                    <div style="background-color: #e0fbfc; border-left: 5px solid #009ee3; padding: 20px; border-radius: 8px; margin-bottom: 20px; text-align: left;">
                        <label for="tipo_consumo" style="font-weight: bold; color: #023E8A; display: block; margin-bottom: 10px;">
                            <i class="fas fa-map-marker-alt"></i> ¿Cómo deseas tu pedido?
                        </label>
                        <select name="tipo_consumo" id="tipo_consumo" required style="width: 100%; border: 1px solid #bde0fe; border-radius: 5px; padding: 12px; font-family: inherit; font-size: 16px; font-weight: bold; color: #333; outline: none;">
                            <option value="llevar">🛍️ Para llevar</option>
                            <option value="local">🍽️ Para comer en el local</option>
                        </select>
                    </div>

                    <div style="background-color: #fff3cd; border-left: 5px solid #ffc107; padding: 20px; border-radius: 8px; margin-bottom: 25px; text-align: left;">
                        <label for="observaciones" style="font-weight: bold; color: #856404; display: block; margin-bottom: 10px;">
                            <i class="fas fa-comment-dots"></i> ¿Alguna nota para el restaurante? (Opcional)
                        </label>
                        <textarea name="observaciones" id="observaciones" rows="3" placeholder="Ej. Los tacos sin cebolla, salsa aparte, etc." style="width: 100%; border: 1px solid #ffeeba; border-radius: 5px; padding: 10px; font-family: inherit; resize: vertical; box-sizing: border-box;"></textarea>
                    </div>

                    <div style="text-align: center;">
                        <button type="submit" class="btn-llamativo btn-pago-animado" style="border: none; cursor: pointer; display: block; width: 100%; font-size: 20px; padding: 18px; border-radius: 12px; background-color: #009ee3; color: white; font-weight: bold;">
                            Pagar con Mercado Pago <i class="fas fa-arrow-right" style="margin-left: 10px;"></i>
                        </button>
                    </div>
                </form>
                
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