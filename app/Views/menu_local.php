<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Menú de <?= $restaurante['nombre_negocio'] ?> - DodoFood</title>
    <link rel="stylesheet" href="<?= base_url('css/styles.css') ?>">
    <!-- Conectamos FontAwesome para el logo -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Estilos App Móvil para el Menú (Acentos de la marca DodoFood: Rojo y Naranja) */
        .menu-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 10px;
        }
        .menu-header {
            background: #fff;
            padding: 25px 20px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            margin-bottom: 20px;
            text-align: center;
        }
        .menu-header h2 { margin: 0 0 10px; color: #212529; font-size: 26px; }
        .menu-header p { margin: 0 0 15px; color: #6c757d; font-size: 15px; }
        .menu-meta {
            display: flex;
            justify-content: center;
            gap: 20px;
            color: #495057;
            font-size: 14px;
            flex-wrap: wrap;
            font-weight: 600;
        }
        .menu-meta span {
            display: flex;
            align-items: center;
            gap: 6px;
            background: #f8f9fa;
            padding: 8px 15px;
            border-radius: 20px;
        }
        .menu-meta i { color: #C1121F; } /* Acento rojo */
        .menu-meta .fa-star { color: #F77F00; } /* Acento naranja para la estrella */
        
        .search-dishes-container {
            position: relative;
            margin-bottom: 20px;
        }
        .search-dishes-container i {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #adb5bd;
        }
        .search-dishes {
            width: 100%;
            padding: 15px 20px 15px 50px;
            border: none;
            border-radius: 25px;
            font-size: 16px;
            background: #fff;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            outline: none;
            transition: box-shadow 0.3s;
            box-sizing: border-box;
        }
        .search-dishes:focus {
            box-shadow: 0 4px 15px rgba(193, 18, 31, 0.2); /* Acento rojo */
        }

        .categories-wrapper {
            display: flex;
            overflow-x: auto;
            gap: 12px;
            padding-bottom: 10px;
            margin-bottom: 25px;
            scrollbar-width: none;
        }
        .categories-wrapper::-webkit-scrollbar { display: none; }
        
        .category-pill {
            background: #fff;
            border: 1px solid #e9ecef;
            padding: 10px 20px;
            border-radius: 25px;
            white-space: nowrap;
            color: #495057;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 2px 5px rgba(0,0,0,0.02);
        }
        .category-pill:hover, .category-pill.active {
            background: #C1121F; /* Rojo DodoFood */
            color: #fff;
            border-color: #C1121F;
        }

        .dishes-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 100px; /* Espacio para el carrito flotante */
        }

        .dish-card {
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
            display: flex;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .dish-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        }
        .dish-img-container {
            width: 130px;
            min-width: 130px;
            position: relative;
        }
        .dish-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .dish-img-placeholder {
            width: 100%;
            height: 100%;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #dee2e6;
            font-size: 2.5rem;
        }
        .dish-info {
            padding: 15px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }
        .dish-name {
            font-size: 17px;
            font-weight: 800;
            color: #212529;
            margin: 0 0 5px;
        }
        .dish-desc {
            color: #6c757d;
            font-size: 13px;
            margin: 0 0 12px;
            line-height: 1.4;
            flex: 1;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .dish-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .dish-price {
            font-size: 18px;
            font-weight: 800;
            color: #F77F00; /* Acento naranja */
        }
        .btn-add {
            background: #F77F00; /* Naranja */
            color: white;
            border: none;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.2s, transform 0.2s;
        }
        .btn-add:hover {
            background: #C1121F; /* Rojo al pasar el mouse */
            transform: scale(1.1);
        }
        .btn-login-add {
            background: #C1121F; /* Rojo */
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            font-size: 12px;
        }

        /* Floating Cart App Style */
        .app-floating-cart {
            position: fixed;
            bottom: 25px;
            left: 50%;
            transform: translateX(-50%);
            width: calc(100% - 40px);
            max-width: 350px;
            background: #C1121F; /* Rojo DodoFood */
            color: white;
            padding: 15px 20px;
            border-radius: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 10px 25px rgba(33,37,41,0.4);
            text-decoration: none;
            z-index: 1000;
            transition: transform 0.2s;
            animation: cartEntrance 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards, cartPulse 2s infinite 1s;
        }
        .app-floating-cart:hover {
            transform: translateX(-50%) scale(1.02);
            animation: none; /* Pausa el pulso al pasar el mouse */
        }
        @keyframes cartEntrance {
            0% { transform: translateX(-50%) translateY(100px); opacity: 0; }
            100% { transform: translateX(-50%) translateY(0); opacity: 1; }
        }
        @keyframes cartPulse {
            0% { box-shadow: 0 10px 25px rgba(193, 18, 31, 0.4), 0 0 0 0 rgba(247, 127, 0, 0.6); }
            70% { box-shadow: 0 10px 25px rgba(193, 18, 31, 0.4), 0 0 0 15px rgba(247, 127, 0, 0); }
            100% { box-shadow: 0 10px 25px rgba(193, 18, 31, 0.4), 0 0 0 0 rgba(247, 127, 0, 0); }
        }
        .cart-qty {
            background: #FFD166; /* Amarillo */
            color: #C1121F; /* Rojo */
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-weight: 800;
            font-size: 14px;
        }
        .cart-text {
            font-weight: 600;
            font-size: 15px;
            flex: 1;
            margin-left: 15px;
        }
        .cart-total {
            font-weight: 800;
            font-size: 18px;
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

    <div class="contenedor menu-container">
        <!-- Encabezado del Restaurante -->
        <div class="menu-header">
            <h2><?= $restaurante['nombre_negocio'] ?></h2>
            <p><?= $restaurante['descripcion'] ?></p>
            <div class="menu-meta">
                <span><i class="fas fa-star"></i> 4.8 (120+)</span>
                <span><i class="fas fa-clock"></i> 15-20 min</span>
                <span><i class="fas fa-motorcycle"></i> Recolección gratis</span>
            </div>
        </div>

        <!-- Barra de Búsqueda -->
        <div class="search-dishes-container">
            <i class="fas fa-search"></i>
            <input type="text" id="searchDish" class="search-dishes" placeholder="Buscar platillos..." onkeyup="filterDishes()">
        </div>

        <!-- Categorías Horizontales -->
        <?php
            // Categorías base que siempre queremos que aparezcan para mantener el diseño
            $categoriasUnicas = ['Comida', 'Tacos', 'Hamburguesas', 'Bebidas', 'Postres'];
            
            // Extraemos otras categorías únicas que el dueño haya creado en la base de datos
            if (!empty($platillos)) {
                foreach ($platillos as $p) {
                    $catLimpia = trim((string)$p['categoria']);
                    if (!empty($catLimpia) && !in_array($catLimpia, $categoriasUnicas)) {
                        $categoriasUnicas[] = $catLimpia;
                    }
                }
            }
        ?>
        <div class="categories-wrapper">
            <div class="category-pill active" onclick="filtrarPorCategoria('Todos', this)">Todos</div>
            <?php foreach($categoriasUnicas as $cat): ?>
                <div class="category-pill" onclick="filtrarPorCategoria('<?= esc($cat) ?>', this)"><?= esc($cat) ?></div>
            <?php endforeach; ?>
        </div>
        
        <!-- Lista de Platillos -->
        <div class="dishes-grid">
            <?php if(!empty($platillos)): ?>
                <?php foreach($platillos as $platillo): ?>
                    <!-- Guardamos la categoría del platillo de forma oculta en "data-categoria" -->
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
                                    <a href="<?= base_url('carrito/agregar/' . $platillo['id_platillo']) ?>" class="btn-add" title="Agregar al carrito">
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

    <!-- Botón flotante del carrito -->
    <?php 
        $carrito = session('carrito') ?? [];
        if(count($carrito) > 0): 
            $total_carrito = 0;
            foreach($carrito as $item) { $total_carrito += $item['precio']; }
    ?>
        <a href="<?= base_url('carrito') ?>" class="app-floating-cart">
            <div class="cart-qty"><?= count($carrito) ?></div>
            <div class="cart-text">Ver carrito</div>
            <div class="cart-total">$<?= number_format($total_carrito, 2) ?></div>
        </a>
    <?php endif; ?>

    <script>
        // Script para filtrar por botones de categoría
        function filtrarPorCategoria(categoria, elemento) {
            // 1. Cambiar el diseño del botón activo (rojo)
            let pills = document.getElementsByClassName('category-pill');
            for(let i=0; i<pills.length; i++) {
                pills[i].classList.remove('active');
            }
            elemento.classList.add('active');

            // 2. Limpiar la barra de búsqueda escrita para evitar cruce de filtros
            document.getElementById('searchDish').value = '';

            // 3. Mostrar u ocultar las tarjetas dependiendo de su categoría
            let cards = document.getElementsByClassName('dish-card');
            let catBuscada = categoria.toLowerCase().trim();
            // Buscamos la palabra en singular para ser más flexibles (ej. Bebidas -> bebida, Tacos -> taco)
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

        // Script para filtrar platillos al escribir en la barra de búsqueda
        function filterDishes() {
            // Si el cliente escribe en el buscador, regresamos el botón activo a "Todos"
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