<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Menú de <?= $restaurante['nombre_negocio'] ?> - DodoFood</title>
    <link rel="icon" type="image/png" href="<?= base_url('img/dodo_icon.png') ?>">
    <link rel="stylesheet" href="<?= base_url('css/styles.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .menu-container { max-width: 800px; margin: 0 auto; padding: 10px; }
        .menu-header { background: #fff; padding: 25px 20px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-bottom: 20px; text-align: center; }
        .menu-header h2 { margin: 0 0 10px; color: #212529; font-size: 26px; }
        .menu-header p { margin: 0 0 15px; color: #6c757d; font-size: 15px; }
        .menu-meta { display: flex; justify-content: center; gap: 20px; color: #495057; font-size: 14px; flex-wrap: wrap; font-weight: 600; }
        .menu-meta span { display: flex; align-items: center; gap: 6px; background: #f8f9fa; padding: 8px 15px; border-radius: 20px; }
        .menu-meta i { color: #C1121F; } 
        .menu-meta .fa-star { color: #F77F00; } 
        
        .search-dishes-container { position: relative; margin-bottom: 20px; }
        .search-dishes-container i { position: absolute; left: 20px; top: 50%; transform: translateY(-50%); color: #adb5bd; }
        .search-dishes { width: 100%; padding: 15px 20px 15px 50px; border: none; border-radius: 25px; font-size: 16px; background: #fff; box-shadow: 0 4px 10px rgba(0,0,0,0.05); outline: none; transition: box-shadow 0.3s; box-sizing: border-box; }
        .search-dishes:focus { box-shadow: 0 4px 15px rgba(193, 18, 31, 0.2); }

        .categories-wrapper { display: flex; overflow-x: auto; gap: 12px; padding-bottom: 10px; margin-bottom: 25px; scrollbar-width: none; }
        .categories-wrapper::-webkit-scrollbar { display: none; }
        
        .category-pill { background: #fff; border: 1px solid #e9ecef; padding: 10px 20px; border-radius: 25px; white-space: nowrap; color: #495057; font-weight: 600; cursor: pointer; transition: all 0.2s; box-shadow: 0 2px 5px rgba(0,0,0,0.02); }
        .category-pill:hover, .category-pill.active { background: #C1121F; color: #fff; border-color: #C1121F; }

        .dishes-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; margin-bottom: 100px; }

        .dish-card { background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.04); display: flex; transition: transform 0.2s, box-shadow 0.2s; }
        .dish-card:hover { transform: translateY(-3px); box-shadow: 0 8px 25px rgba(0,0,0,0.08); }
        .dish-img-container { width: 130px; min-width: 130px; position: relative; }
        .dish-img { width: 100%; height: 100%; object-fit: cover; }
        .dish-img-placeholder { width: 100%; height: 100%; background: #f8f9fa; display: flex; align-items: center; justify-content: center; color: #dee2e6; font-size: 2.5rem; }
        .dish-info { padding: 15px; display: flex; flex-direction: column; flex: 1; }
        .dish-name { font-size: 17px; font-weight: 800; color: #212529; margin: 0 0 5px; }
        .dish-desc { color: #6c757d; font-size: 13px; margin: 0 0 12px; line-height: 1.4; flex: 1; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .dish-footer { display: flex; justify-content: space-between; align-items: center; }
        .dish-price { font-size: 18px; font-weight: 800; color: #F77F00; }
        .btn-add { background: #F77F00; color: white; border: none; width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; cursor: pointer; text-decoration: none; transition: background 0.2s, transform 0.2s; }
        .btn-add:hover { background: #C1121F; transform: scale(1.1); }
        .btn-login-add { background: #C1121F; color: white; border: none; padding: 6px 12px; border-radius: 20px; font-weight: bold; cursor: pointer; text-decoration: none; font-size: 12px; }

        .app-floating-cart { position: fixed; bottom: 25px; left: 50%; transform: translateX(-50%); width: calc(100% - 40px); max-width: 350px; background: #C1121F; color: white; padding: 15px 20px; border-radius: 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 10px 25px rgba(33,37,41,0.4); text-decoration: none; z-index: 1000; transition: transform 0.2s; animation: cartEntrance 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards, cartPulse 2s infinite 1s; }
        .app-floating-cart:hover { transform: translateX(-50%) scale(1.02); animation: none; }
        @keyframes cartEntrance { 0% { transform: translateX(-50%) translateY(100px); opacity: 0; } 100% { transform: translateX(-50%) translateY(0); opacity: 1; } }
        @keyframes cartPulse { 0% { box-shadow: 0 10px 25px rgba(193, 18, 31, 0.4), 0 0 0 0 rgba(247, 127, 0, 0.6); } 70% { box-shadow: 0 10px 25px rgba(193, 18, 31, 0.4), 0 0 0 15px rgba(247, 127, 0, 0); } 100% { box-shadow: 0 10px 25px rgba(193, 18, 31, 0.4), 0 0 0 0 rgba(247, 127, 0, 0); } }
        .cart-qty { background: #FFD166; color: #C1121F; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border-radius: 50%; font-weight: 800; font-size: 14px; }
        .cart-text { font-weight: 600; font-size: 15px; flex: 1; margin-left: 15px; }
        .cart-total { font-weight: 800; font-size: 18px; }
    </style>
</head>
<body class="fondo-animado">

    <!-- 🌟 BARRA MAESTRA INYECTADA AQUÍ -->
    <?= $this->include('navbar') ?>

    <div class="contenedor menu-container">
        <div class="menu-header">
            <h2><?= $restaurante['nombre_negocio'] ?></h2>
            <p><?= $restaurante['descripcion'] ?></p>
        </div>

        <div class="search-dishes-container">
            <i class="fas fa-search"></i>
            <input type="text" id="searchDish" class="search-dishes" placeholder="Buscar platillos..." onkeyup="filterDishes()">
        </div>

        <?php
            $categoriasUnicas = [];
            if (!empty($platillos)) {
                foreach ($platillos as $p) {
                    $categoria = $p['categoria'] ?? '';
                    $catLimpia = trim((string)$categoria);
                    if (!empty($catLimpia)) {
                        $catNormalizada = ucfirst(strtolower($catLimpia));
                        if (!in_array($catNormalizada, $categoriasUnicas)) {
                            $categoriasUnicas[] = $catNormalizada;
                        }
                    }
                }
                sort($categoriasUnicas);
            }
        ?>
        <div class="categories-wrapper">
            <div class="category-pill active" onclick="filtrarPorCategoria('Todos', this)">Todos</div>
            <?php foreach($categoriasUnicas as $cat): ?>
                <div class="category-pill" onclick="filtrarPorCategoria('<?= esc($cat) ?>', this)"><?= esc($cat) ?></div>
            <?php endforeach; ?>
        </div>
        
        <div class="dishes-grid">
            <?php if(!empty($platillos)): ?>
                <?php foreach($platillos as $platillo): ?>
                    <div class="dish-card" data-categoria="<?= isset($platillo['categoria']) ? esc($platillo['categoria']) : '' ?>">
                        <div class="dish-img-container">
                            <?php if(!empty($platillo['imagen_url'])): ?>
                                <img src="<?= base_url('img/platillos/' . $platillo['imagen_url']) ?>" alt="<?= $platillo['nombre_platillo'] ?>" class="dish-img">
                            <?php else: ?>
                                <div class="dish-img-placeholder">
                                    <i class="fas fa-hamburger"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="dish-info">
                            <h3 class="dish-name"><?= $platillo['nombre_platillo'] ?></h3>
                            <p class="dish-desc"><?= $platillo['descripcion'] ?></p>
                            
                            <div class="dish-footer">
                                <span class="dish-price">$<?= number_format($platillo['precio'], 2) ?></span>
                                
                                <?php if(session('isLoggedIn')): ?>
                                    <a href="<?= base_url('carrito/configurar/' . $platillo['id_platillo']) ?>" class="btn-add" title="Agregar al carrito">
                                        <i class="fas fa-plus"></i>
                                    </a>
                                <?php else: ?>
                                    <a href="<?= base_url('login') ?>" class="btn-login-add">Inicia sesión</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="text-align: center; width: 100%; color: #6c757d; margin-top: 20px;">Este restaurante aún no ha subido platillos a su menú.</p>
            <?php endif; ?>
        </div>

        <div style="text-align: center; margin-top: 40px; margin-bottom: 20px;">
            <a href="<?= base_url('locales') ?>" class="btn-volver" style="color: #212529; text-decoration: none; font-weight: bold;"><i class="fas fa-arrow-left"></i> Regresar a locales</a>
        </div>
    </div>

    <?php 
        $carrito = session('carrito') ?? [];
        if(count($carrito) > 0): 
            $total_carrito = 0;
            $total_piezas = 0;
            foreach($carrito as $item) { 
                $total_carrito += $item['subtotal']; 
                $total_piezas += $item['cantidad']; 
            }
    ?>
        <a href="<?= base_url('carrito') ?>" class="app-floating-cart">
            <div class="cart-qty"><?= $total_piezas ?></div>
            <div class="cart-text">Ver carrito</div>
            <div class="cart-total">$<?= number_format($total_carrito, 2) ?></div>
        </a>
    <?php endif; ?>

    <script>
        function filtrarPorCategoria(categoria, elemento) {
            let pills = document.getElementsByClassName('category-pill');
            for(let i=0; i<pills.length; i++) {
                pills[i].classList.remove('active');
            }
            elemento.classList.add('active');

            document.getElementById('searchDish').value = '';

            let cards = document.getElementsByClassName('dish-card');
            let catBuscada = categoria.toLowerCase().trim();
            let catSingular = catBuscada.endsWith('s') ? catBuscada.slice(0, -1) : catBuscada;

            for (let i = 0; i < cards.length; i++) {
                let catPlatillo = (cards[i].getAttribute('data-categoria') || '').toLowerCase().trim();
                let nombrePlatillo = cards[i].querySelector('.dish-name').innerText.toLowerCase();
                
                if (categoria === 'Todos') {
                    cards[i].style.display = 'flex';
                } else if (
                    (catPlatillo !== '' && (catPlatillo.includes(catSingular) || catSingular.includes(catPlatillo))) || 
                    nombrePlatillo.includes(catSingular) || 
                    nombrePlatillo.includes(catBuscada)
                ) {
                    cards[i].style.display = 'flex';
                } else {
                    cards[i].style.display = 'none';
                }
            }
        }

        function filterDishes() {
            let pills = document.getElementsByClassName('category-pill');
            for(let i=0; i<pills.length; i++) {
                pills[i].classList.remove('active');
            }
            if(pills.length > 0) pills[0].classList.add('active');

            let input = document.getElementById('searchDish').value.toLowerCase();
            let cards = document.getElementsByClassName('dish-card');
            
            for (let i = 0; i < cards.length; i++) {
                let name = cards[i].querySelector('.dish-name').innerText.toLowerCase();
                let desc = cards[i].querySelector('.dish-desc').innerText.toLowerCase();
                
                if (name.includes(input) || desc.includes(input)) {
                    cards[i].style.display = 'flex';
                } else {
                    cards[i].style.display = 'none';
                }
            }
        }
    </script>
</body>
</html>