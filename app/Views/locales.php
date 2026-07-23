<?php 
$db = \Config\Database::connect();
$categorias_por_local = [];
$platillosQuery = $db->table('platillos')->select('id_restaurante, categoria')->get()->getResultArray();
foreach($platillosQuery as $platillo) {
    $id_r = $platillo['id_restaurante'];
    $cat = ucfirst(strtolower(trim((string)$platillo['categoria'])));
    if (!isset($categorias_por_local[$id_r])) $categorias_por_local[$id_r] = [];
    if (!empty($cat) && !in_array($cat, $categorias_por_local[$id_r])) {
        $categorias_por_local[$id_r][] = $cat;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Locales - DodoFood</title>
    <link rel="icon" type="image/png" href="<?= base_url('img/dodo_icon.png') ?>">
    <link rel="stylesheet" href="<?= base_url('css/styles.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        #mapa-locales { height: 350px; width: 100%; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); margin: 20px 0 10px 0; z-index: 1; border: 3px solid #fff; }
        .btn-filtrar-zona { background: linear-gradient(45deg, #FF9F1C, #FFD166); color: #780000; border: none; padding: 12px 25px; border-radius: 25px; font-weight: bold; font-size: 16px; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; transition: 0.3s; box-shadow: 0 4px 10px rgba(255,159,28,0.3); }
        .btn-filtrar-zona:hover { transform: translateY(-2px); box-shadow: 0 6px 15px rgba(255,159,28,0.5); }
        .grid-locales { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 25px; }
        .tarjeta-local { background: #fff; border-radius: 12px; padding: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border: 1px solid #eee; display: flex; flex-direction: column; text-align: center; }
        .foto-restaurante, .placeholder-img { width: 100%; height: 130px; object-fit: cover; border-radius: 8px; margin-bottom: 12px; }
        .placeholder-img { background: #f8f9fa; display: flex; align-items: center; justify-content: center; color: #dee2e6; }
        .tarjeta-local h3 { font-size: 1.1rem; margin: 0 0 5px 0; color: #C1121F; }
        .tarjeta-local p { font-size: 0.85rem; color: #555; margin: 0 0 8px 0; line-height: 1.4; }
        .distancia-text { font-size: 0.85rem; color: #009ee3; font-weight: bold; margin-top: auto; padding-bottom: 8px; }
        .etiqueta-estado { font-size: 0.75rem; padding: 5px 10px; border-radius: 15px; display: inline-block; margin-bottom: 10px; font-weight: bold; }
        .estado-abierto { background: #d4edda; color: #155724; }
        .estado-cerrado { background: #f8d7da; color: #721c24; }
        .btn-tarjeta { display: block; background: #F77F00; color: white; text-decoration: none; padding: 10px; border-radius: 8px; font-weight: bold; font-size: 0.9rem; transition: 0.3s; margin-top: auto; }
        .btn-tarjeta:hover { background: #C1121F; }
        .btn-desactivado { background: #e0e0e0; color: #888; padding: 10px; border-radius: 8px; font-size: 0.9rem; font-weight: bold; width: 100%; border: none; margin-top: auto; cursor: not-allowed; }
        #filtro-categoria-container { display: none; text-align: center; margin-bottom: 30px; background: white; padding: 15px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        #filtroCategoria { padding: 10px 15px; border-radius: 8px; border: 2px solid #e0e0e0; font-size: 15px; outline: none; font-weight: bold; color: #333; cursor: pointer; transition: 0.3s; }
        #filtroCategoria:focus { border-color: #F77F00; }
        @media (max-width: 600px) {
            .grid-locales { grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 12px; }
            .tarjeta-local { padding: 12px; }
            .foto-restaurante, .placeholder-img { height: 100px; }
            .tarjeta-local h3 { font-size: 1rem; }
            .tarjeta-local p { font-size: 0.8rem; }
            .distancia-text { font-size: 0.75rem; }
            .etiqueta-estado { font-size: 0.7rem; padding: 4px 8px; }
            .btn-tarjeta, .btn-desactivado { font-size: 0.8rem; padding: 8px; }
            .btn-filtrar-zona { font-size: 14px; padding: 10px 15px; width: 100%; justify-content: center; }
            #mapa-locales { height: 250px; }
        }
    </style>
</head>
<body class="fondo-animado">

    <?= $this->include('navbar') ?>

    <div class="contenedor">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; margin-bottom: 10px;">
            <h2 style="margin: 0; color: #C1121F;">Restaurantes registrados</h2>
            <button class="btn-filtrar-zona" onclick="solicitarUbicacion()"><i class="fas fa-street-view"></i> Buscar los más cercanos (2 km)</button>
        </div>
        
        <div id="filtro-categoria-container">
            <label for="filtroCategoria" style="font-weight: bold; color: #C1121F; margin-right: 10px; font-size: 16px;">Filtrar por categoría:</label>
            <select id="filtroCategoria" onchange="aplicarFiltroCategoria()">
                <option value="todas">Todas las categorías disponibles</option>
            </select>
        </div>
        
        <div class="grid-locales" id="lista-restaurantes">
            <?php if(!empty($restaurantes)): ?>
                <?php foreach($restaurantes as $local): ?>
                    <?php 
                        $idRest = $local['id_restaurante'];
                        $categoriasLista = isset($categorias_por_local[$idRest]) ? implode(',', $categorias_por_local[$idRest]) : '';
                    ?>
                    <div class="tarjeta-local" style="display: none;" data-lat="<?= esc($local['latitud']) ?>" data-lon="<?= esc($local['longitud']) ?>" data-id="<?= esc($local['id_restaurante']) ?>" data-categorias="<?= esc($categoriasLista) ?>">
                        
                        <?php if(!empty($local['imagen_url'])): ?>
                            <img src="<?= base_url('img/restaurantes/' . $local['imagen_url']) ?>" alt="<?= $local['nombre_negocio'] ?>" class="foto-restaurante">
                        <?php else: ?>
                            <div class="placeholder-img"><i class="fas fa-store fa-3x"></i></div>
                        <?php endif; ?>

                        <h3><?= $local['nombre_negocio'] ?></h3>
                        <p><?= $local['descripcion'] ?></p>
                        <p><strong>📍</strong> <?= $local['direccion'] ?></p>
                        
                        <div class="distancia-text" id="dist-<?= $local['id_restaurante'] ?>"></div>
                        
                        <?php if($local['estatus'] == 'abierto'): ?>
                            <span class="etiqueta-estado estado-abierto">Abierto Ahora</span>
                            <a href="<?= base_url('menu/' . $local['id_restaurante']) ?>" class="btn-tarjeta">Ver Menú</a>
                        <?php else: ?>
                            <span class="etiqueta-estado estado-cerrado">Cerrado</span>
                            <button class="btn-desactivado" disabled><i class="fas fa-lock"></i> Cerrado</button>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <div id="mapa-locales" style="margin-top: 40px;"></div>
        <p id="mensaje-ubicacion" style="text-align: center; color: #666; font-size: 1.1rem; margin-bottom: 30px;">
            No se han encontrado restaurantes. Por favor, concede el permiso de ubicación presionando el botón superior para buscar locales cercanos.
        </p>

        <div style="text-align: center; margin-top: 40px; margin-bottom: 20px;">
            <a href="<?= base_url('/') ?>" class="btn-filtrar-zona" style="text-decoration: none; color: #780000; background: #e0e0e0; box-shadow: none;"><i class="fas fa-arrow-left"></i> Volver al Inicio</a>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    
    <script>
        var map = L.map('mapa-locales').setView([19.3139, -98.2404], 14);
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        var restaurantes = <?= json_encode($restaurantes) ?>;
        
        var iconLocal = L.icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-orange.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
            iconSize: [25, 41], iconAnchor: [12, 41], popupAnchor: [1, -34], shadowSize: [41, 41]
        });

        restaurantes.forEach(function(local) {
            if(local.latitud && local.longitud) {
                var botonMenu = (local.estatus === 'abierto')
                    ? `<br><br><a href="<?= base_url('menu/') ?>${local.id_restaurante}" style="background:#C1121F; color:white; padding:6px 12px; border-radius:5px; text-decoration:none; display:inline-block; font-weight:bold;">Ver Menú</a>`
                    : `<br><br><span style="background: #f8d7da; color: #721c24; padding:6px 12px; border-radius:5px; display:inline-block; font-weight:bold;"><i class="fas fa-lock"></i> Cerrado</span>`;
                var contenidoPopup = "<div style='text-align:center;'><b>" + local.nombre_negocio + "</b>" + botonMenu + "</div>";
                L.marker([local.latitud, local.longitud], {icon: iconLocal}).addTo(map).bindPopup(contenidoPopup);
            }
        });

        function calcularDistancia(lat1, lon1, lat2, lon2) {
            var R = 6371; 
            var dLat = (lat2 - lat1) * Math.PI / 180;
            var dLon = (lon2 - lon1) * Math.PI / 180;
            var a = Math.sin(dLat/2) * Math.sin(dLat/2) + Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) * Math.sin(dLon/2) * Math.sin(dLon/2);
            var c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
            return (R * c).toFixed(1);
        }
        window.onload = function() {
            let savedLat = localStorage.getItem('dodoLat');
            let savedLon = localStorage.getItem('dodoLon');
            
            // Si existe, procesamos la ubicación SIN forzar el scroll hacia abajo
            if (savedLat && savedLon) {
                procesarUbicacion(parseFloat(savedLat), parseFloat(savedLon), false);
            }
        };

        // 2. Función del botón (Para pedir permiso por primera vez o actualizar)
        function solicitarUbicacion() {
            if (navigator.geolocation) {
                document.getElementById('mensaje-ubicacion').innerText = "📍 Buscando tu ubicación...";
                navigator.geolocation.getCurrentPosition(function(position) {
                    var userLat = position.coords.latitude;
                    var userLon = position.coords.longitude;
                    
                    // Guardamos las coordenadas en la memoria persistente del navegador
                    localStorage.setItem('dodoLat', userLat);
                    localStorage.setItem('dodoLon', userLon);
                    
                    // Procesamos la ubicación y SÍ forzamos el scroll hacia abajo
                    procesarUbicacion(userLat, userLon, true);
                    
                }, function(error) {
                    document.getElementById('mensaje-ubicacion').innerText = "❌ No se pudo obtener tu ubicación. Verifica los permisos de tu navegador.";
                });
            } else {
                alert("Tu navegador no soporta geolocalización.");
            }
        }

        // 3. El motor principal que acomoda el mapa y las tarjetas
        function procesarUbicacion(userLat, userLon, hacerScroll) {
            map.setView([userLat, userLon], 14);
            L.marker([userLat, userLon]).addTo(map).bindPopup("¡Estás aquí!").openPopup();
            
            document.getElementById('mensaje-ubicacion').innerHTML = "<span style='color: #198754;'><i class='fas fa-check-circle'></i> Ubicación detectada. Mostrando los más cercanos:</span>";

            let listaLocales = [];

            // Calculamos distancias
            document.querySelectorAll('.tarjeta-local').forEach(function(tarjeta) {
                var latLocal = parseFloat(tarjeta.getAttribute('data-lat'));
                var lonLocal = parseFloat(tarjeta.getAttribute('data-lon'));
                var idLocal = tarjeta.getAttribute('data-id');

                if(latLocal && lonLocal) {
                    var distancia = parseFloat(calcularDistancia(userLat, userLon, latLocal, lonLocal));
                    document.getElementById('dist-' + idLocal).innerHTML = "<i class='fas fa-route'></i> A " + distancia + " km de ti";
                    listaLocales.push({ elemento: tarjeta, distancia: distancia });
                }
            });

            // Ordenamos de menor a mayor distancia
            listaLocales.sort((a, b) => a.distancia - b.distancia);

            let contadorVisibles = 0;
            let maxPermitidos = <?= isset($es_inicio) ? 20 : 9999 ?>;
            let contenedor = document.getElementById('lista-restaurantes');
            let categoriasUnicas = new Set();

            listaLocales.forEach(function(local) {
                if (local.distancia <= 2 && contadorVisibles < maxPermitidos) {
                    local.elemento.style.display = 'flex';
                    local.elemento.classList.add('en-rango');
                    contenedor.appendChild(local.elemento);
                    contadorVisibles++;

                    // Extraer categorías
                    let cats = local.elemento.getAttribute('data-categorias');
                    if (cats) {
                        cats.split(',').forEach(c => { if (c.trim() !== '') categoriasUnicas.add(c.trim()); });
                    }
                } else {
                    local.elemento.style.display = 'none';
                    local.elemento.classList.remove('en-rango');
                }
            });
            let selectFiltro = document.getElementById('filtroCategoria');
            if (selectFiltro) {
                selectFiltro.innerHTML = '<option value="todas">Todas las categorías disponibles</option>';
                Array.from(categoriasUnicas).sort().forEach(cat => {
                    let option = document.createElement('option');
                    option.value = cat;
                    option.textContent = cat;
                    selectFiltro.appendChild(option);
                });
            }
            let divFiltro = document.getElementById('filtro-categoria-container');
            if (contadorVisibles > 0) {
                if(divFiltro) divFiltro.style.display = 'block';
            } else {
                document.getElementById('mensaje-ubicacion').innerHTML = "<span style='color: #C1121F;'><i class='fas fa-exclamation-triangle'></i> Lo sentimos, no encontramos restaurantes disponibles en un radio de 2 km.</span>";
                if(divFiltro) divFiltro.style.display = 'none';
            }
            if (hacerScroll) {
                document.getElementById('mapa-locales').scrollIntoView({ behavior: 'smooth' });
            }
        }

        function aplicarFiltroCategoria() {
            let seleccion = document.getElementById('filtroCategoria').value;
            let tarjetas = document.querySelectorAll('.tarjeta-local.en-rango');
            let contadorVisibles = 0;

            tarjetas.forEach(t => {
                if (seleccion === 'todas') {
                    t.style.display = 'flex';
                    contadorVisibles++;
                } else {
                    let cats = t.getAttribute('data-categorias') || '';
                    let arrayCats = cats.split(',').map(c => c.trim());
                    if (arrayCats.includes(seleccion)) {
                        t.style.display = 'flex';
                        contadorVisibles++;
                    } else {
                        t.style.display = 'none';
                    }
                }
            });

            let msgElement = document.getElementById('mensaje-ubicacion');
            if (contadorVisibles === 0 && tarjetas.length > 0) {
                 msgElement.innerHTML = "<span style='color: #F77F00;'><i class='fas fa-info-circle'></i> No hay restaurantes cercanos que ofrezcan esta categoría.</span>";
            } else if (tarjetas.length > 0) {
                 msgElement.innerHTML = "<span style='color: #198754;'><i class='fas fa-check-circle'></i> Mostrando locales a menos de 2 km a la redonda:</span>";
            }
        }
    </script>
</body>
</html>