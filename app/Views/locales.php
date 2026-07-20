<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo - DodoFood</title>
    <link rel="stylesheet" href="<?= base_url('css/styles.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <style>
        #mapa-locales { height: 350px; width: 100%; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); margin: 20px 0 10px 0; z-index: 1; border: 3px solid #fff; }
        .distancia-text { font-weight: bold; color: #009ee3; font-size: 14px; margin-top: 5px; display: flex; align-items: center; gap: 5px; }
        .btn-desactivado { background-color: #e0e0e0; color: #888; cursor: not-allowed; padding: 10px 15px; font-size: 14px; text-decoration: none; display: inline-block; border-radius: 25px; font-weight: bold; border: none; width: 100%; box-sizing: border-box; }
        .btn-filtrar-zona { background: linear-gradient(45deg, #FF9F1C, #FFD166); color: #780000; border: none; padding: 10px 20px; border-radius: 25px; font-weight: bold; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; transition: 0.3s; box-shadow: 0 4px 10px rgba(255,159,28,0.3); }
        .btn-filtrar-zona:hover { transform: translateY(-2px); box-shadow: 0 6px 15px rgba(255,159,28,0.5); }
    </style>
</head>
<body class="fondo-animado">

    <!-- 🌟 BARRA MAESTRA INYECTADA AQUÍ -->
    <?= $this->include('navbar') ?>

    <div class="contenedor">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; margin-bottom: 10px;">
            <h2 style="margin: 0;">Restaurantes registrados</h2>
            <button class="btn-filtrar-zona" onclick="solicitarUbicacion()"><i class="fas fa-street-view"></i> Buscar los más cercanos (2 km)</button>
        </div>
        
        <div id="mapa-locales"></div>
        <p id="mensaje-ubicacion" style="text-align: center; color: #666; font-style: italic; margin-bottom: 30px;">Presiona el botón de arriba para filtrar los locales que quedan exactamente en tu zona.</p>
        
        <div class="grid-locales" id="lista-restaurantes">
            
            <?php if(!empty($restaurantes)): ?>
                <?php foreach($restaurantes as $local): ?>
                    <div class="tarjeta-local" data-lat="<?= esc($local['latitud']) ?>" data-lon="<?= esc($local['longitud']) ?>" data-id="<?= esc($local['id_restaurante']) ?>">
                        
                        <?php if(!empty($local['imagen_url'])): ?>
                            <img src="<?= base_url('img/restaurantes/' . $local['imagen_url']) ?>" alt="Foto de <?= $local['nombre_negocio'] ?>" class="foto-restaurante">
                        <?php else: ?>
                            <div class="placeholder-img">
                                <i class="fas fa-store fa-4x"></i>
                            </div>
                        <?php endif; ?>

                        <h3><?= $local['nombre_negocio'] ?></h3>
                        <p><?= $local['descripcion'] ?></p>
                        <p><strong>📍 Ubicación:</strong> <?= $local['direccion'] ?></p>
                        
                        <div class="distancia-text" id="dist-<?= $local['id_restaurante'] ?>"></div>
                        <br>
                        
                        <?php if($local['estatus'] == 'abierto'): ?>
                            <span class="etiqueta-estado estado-abierto">Abierto Ahora</span>
                            <br><br>
                            <a href="<?= base_url('menu/' . $local['id_restaurante']) ?>" class="btn-llamativo" style="padding: 10px 15px; font-size: 14px; text-decoration: none; display: block; text-align: center;">Ver Menú</a>
                        <?php else: ?>
                            <span class="etiqueta-estado estado-cerrado">Cerrado</span>
                            <br><br>
                            <button class="btn-desactivado" disabled><i class="fas fa-lock"></i> Menú no disponible</button>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Aún no hay restaurantes registrados en esta zona.</p>
            <?php endif; ?>

        </div>
        
        <div style="text-align: center; margin-top: 40px; margin-bottom: 20px;">
            <a href="<?= base_url('/') ?>" class="btn-volver"><i class="fas fa-arrow-left"></i> Volver al Inicio</a>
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

                L.marker([local.latitud, local.longitud], {icon: iconLocal})
                 .addTo(map)
                 .bindPopup("<div style='text-align:center;'><b>" + local.nombre_negocio + "</b>" + botonMenu + "</div>");
            }
        });

        function calcularDistancia(lat1, lon1, lat2, lon2) {
            var R = 6371; 
            var dLat = (lat2 - lat1) * Math.PI / 180;
            var dLon = (lon2 - lon1) * Math.PI / 180;
            var a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                    Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                    Math.sin(dLon/2) * Math.sin(dLon/2);
            var c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
            return (R * c).toFixed(1);
        }

        function solicitarUbicacion() {
            if (navigator.geolocation) {
                document.getElementById('mensaje-ubicacion').innerText = "📍 Calculando tu posición exacta...";
                
                navigator.geolocation.getCurrentPosition(function(position) {
                    var userLat = position.coords.latitude;
                    var userLon = position.coords.longitude;

                    map.setView([userLat, userLon], 15);
                    L.marker([userLat, userLon]).addTo(map).bindPopup("Tu ubicación").openPopup();
                    
                    document.getElementById('mensaje-ubicacion').innerHTML = "<span style='color: #198754;'><i class='fas fa-check-circle'></i> Mostrando locales a menos de 2 km a la redonda:</span>";

                    let listaLocales = [];

                    document.querySelectorAll('.tarjeta-local').forEach(function(tarjeta) {
                        var latLocal = parseFloat(tarjeta.getAttribute('data-lat'));
                        var lonLocal = parseFloat(tarjeta.getAttribute('data-lon'));
                        var idLocal = tarjeta.getAttribute('data-id');

                        if(latLocal && lonLocal) {
                            var distancia = parseFloat(calcularDistancia(userLat, userLon, latLocal, lonLocal));
                            document.getElementById('dist-' + idLocal).innerHTML = "<i class='fas fa-route'></i> A " + distancia + " km de ti";
                            
                            listaLocales.push({ elemento: tarjeta, distancia: distancia });
                        } else {
                            tarjeta.style.display = 'none';
                        }
                    });

                    listaLocales.sort((a, b) => a.distancia - b.distancia);

                    let contadorVisibles = 0;
                    let contenedor = document.getElementById('lista-restaurantes');

                    listaLocales.forEach(function(local) {
                        if (local.distancia <= 2) {
                            local.elemento.style.display = 'block';
                            contenedor.appendChild(local.elemento);
                            contadorVisibles++;
                        } else {
                            local.elemento.style.display = 'none';
                        }
                    });

                    if (contadorVisibles === 0) {
                        document.getElementById('mensaje-ubicacion').innerHTML = "<span style='color: #C1121F;'><i class='fas fa-exclamation-triangle'></i> No encontramos ningún restaurante registrado en un radio de 2 km.</span>";
                    }
                    
                }, function(error) {
                    document.getElementById('mensaje-ubicacion').innerText = "❌ Permiso de ubicación denegado. No se pueden calcular las distancias.";
                });
            }
        }
    </script>
</body>
</html>