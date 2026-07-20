<?php $es_inicio = true; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DodoFood</title>
    
    <link rel="stylesheet" href="<?= base_url('css/styles.css?v=' . time()) ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    
    <style>
        @keyframes gradientBG { 0% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } 100% { background-position: 0% 50%; } }
        @keyframes floatItem { 0% { transform: translateY(0px) rotate(0deg); } 50% { transform: translateY(-20px) rotate(15deg); } 100% { transform: translateY(0px) rotate(0deg); } }
        @keyframes heroFadeIn { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }

        .hero-section { background: linear-gradient(-45deg, #C1121F, #D62828, #F77F00, #780000); background-size: 400% 400%; animation: gradientBG 15s ease infinite; color: white; padding: 100px 20px; text-align: center; border-radius: 0 0 50px 50px; box-shadow: 0 15px 35px rgba(0,0,0,0.2); margin-top: 0; position: relative; overflow: hidden; }
        .bg-shape { position: absolute; opacity: 0.15; animation: floatItem 6s ease-in-out infinite; z-index: 1; }
        .shape-1 { top: 15%; left: 10%; font-size: 5rem; animation-delay: 0s; color: #FFD166; }
        .shape-2 { top: 60%; right: 10%; font-size: 6rem; animation-delay: 2s; color: #CAF0F8; }
        .shape-3 { bottom: 10%; left: 20%; font-size: 4rem; animation-delay: 4s; color: #8AC926; }
        .shape-4 { top: 20%; right: 25%; font-size: 3rem; animation-delay: 1s; color: #FF9F1C; }
        .hero-content { position: relative; z-index: 2; animation: heroFadeIn 1s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards; }
        .hero-section h2 { color: #FFFFFF; font-size: 3.5rem; margin-bottom: 20px; text-shadow: 0 4px 10px rgba(0,0,0,0.3); font-weight: 900; }
        .hero-section p { color: #E0FBFC; font-size: 1.3rem; max-width: 650px; margin: 0 auto 40px auto; line-height: 1.6; text-shadow: 0 2px 5px rgba(0,0,0,0.3); }
        .btn-hero { text-decoration: none; display: inline-block; padding: 18px 45px; font-size: 1.3rem; background: linear-gradient(45deg, #FF9F1C, #FFD166); color: #780000; border-radius: 50px; font-weight: 900; box-shadow: 0 10px 20px rgba(255, 159, 28, 0.4); transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275); border: 3px solid transparent; }
        .btn-hero:hover { transform: translateY(-8px) scale(1.05); box-shadow: 0 15px 30px rgba(255, 159, 28, 0.6); color: #780000; }
        .btn-hero i { margin-left: 8px; transition: transform 0.3s; }
        .btn-hero:hover i { transform: translateX(5px); }

        .features { display: flex; justify-content: center; gap: 30px; margin-top: 50px; flex-wrap: wrap; }
        .feature-card { background: white; padding: 40px 20px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); width: 260px; text-align: center; border: none; border-top: 5px solid #F77F00; transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
        .feature-card:hover { transform: translateY(-15px); box-shadow: 0 15px 35px rgba(0,0,0,0.1); }
        .feature-icon { font-size: 3.5rem; margin-bottom: 15px; color: #F77F00; transition: transform 0.3s ease; }
        .feature-card:hover .feature-icon { transform: scale(1.1) rotate(5deg); }
        .feature-card h3 { color: #C1121F; margin-bottom: 10px; }
        .feature-card p { color: #555; font-size: 0.95rem; }

        .footer-animado { position: relative; background: linear-gradient(45deg, #780000, #C1121F); color: #CAF0F8; padding: 60px 20px 20px; margin-top: 80px; text-align: center; overflow: hidden; border-radius: 50px 50px 0 0; box-shadow: 0 -10px 30px rgba(0,0,0,0.1); }
        .footer-animado::before { content: ''; position: absolute; top: -50%; left: -50%; width: 200%; height: 200%; background: radial-gradient(circle, rgba(255,209,102,0.15) 0%, transparent 60%); animation: rotateGlow 15s linear infinite; z-index: 0; }
        .footer-content { position: relative; z-index: 1; }
        .social-icons { display: flex; justify-content: center; gap: 20px; margin: 25px 0; }
        .social-icon { display: inline-flex; align-items: center; justify-content: center; width: 50px; height: 50px; background: rgba(255, 255, 255, 0.1); border-radius: 50%; color: #FFD166; font-size: 22px; text-decoration: none; transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275); backdrop-filter: blur(5px); border: 1px solid rgba(255, 255, 255, 0.2); }
        .social-icon:hover { transform: translateY(-10px) scale(1.15) rotate(360deg); background: #FFD166; color: #C1121F; box-shadow: 0 10px 20px rgba(255, 209, 102, 0.4); }
        .footer-text { font-size: 0.95rem; margin-top: 20px; border-top: 1px solid rgba(255, 255, 255, 0.1); padding-top: 20px; color: #90E0EF; }

        #mapa-locales { height: 400px; width: 100%; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); margin-bottom: 40px; z-index: 1; border: 3px solid #fff; }
        .distancia-text { font-weight: bold; color: #009ee3; font-size: 14px; margin-top: 5px; display: flex; align-items: center; gap: 5px; }
        .btn-desactivado { background-color: #e0e0e0; color: #888; cursor: not-allowed; padding: 10px 15px; font-size: 14px; text-decoration: none; display: inline-block; border-radius: 25px; font-weight: bold; }
    </style>
</head>
<body class="fondo-animado">

    <!-- 🌟 AQUÍ INYECTAMOS LA BARRA MAESTRA -->
    <?= $this->include('navbar') ?>

    <div class="hero-section">
        <i class="fas fa-hamburger bg-shape shape-1"></i>
        <i class="fas fa-pizza-slice bg-shape shape-2"></i>
        <i class="fas fa-ice-cream bg-shape shape-3"></i>
        <i class="fas fa-hotdog bg-shape shape-4"></i>
        
        <div class="hero-content">
            <h2>Los mejores antojitos, listos para recoger 🛍️</h2>
            <p>Encuentra taquerías, fondas y los restaurantes más deliciosos de tu zona. ¡Pide ahora en línea y pasa a recoger sin hacer filas!</p>
            <a href="#mapa-locales" class="btn-hero" onclick="solicitarUbicacion(event)">📍 Descubrir lugares cercanos</a>
        </div>
    </div>

    <div class="contenedor" style="margin-top: 40px;">
        <h2 style="color: #C1121F; font-size: 2rem;"><i class="fas fa-map-marked-alt"></i> Encuentra lugares cerca de ti</h2>
        
        <div id="mapa-locales"></div>
        <p id="mensaje-ubicacion" style="text-align: center; color: #666; font-style: italic; margin-bottom: 30px;">Permite el acceso a tu ubicación para ver la distancia exacta a los restaurantes.</p>

        <h2 style="color: #C1121F; font-size: 2rem;">Restaurantes Destacados ⭐</h2>
        
        <div class="grid-locales" id="lista-restaurantes">
            <?php if(!empty($restaurantes)): ?>
                <?php foreach($restaurantes as $index => $local): ?>
                    <?php 
                        $ocultarInicial = ($es_inicio && $index >= 20) ? 'style="display:none;"' : ''; 
                    ?>
                    <div class="tarjeta-local" <?= $ocultarInicial ?> data-lat="<?= esc($local['latitud']) ?>" data-lon="<?= esc($local['longitud']) ?>" data-id="<?= esc($local['id_restaurante']) ?>">
                        
                        <?php if(!empty($local['imagen_url'])): ?>
                            <img src="<?= base_url('img/restaurantes/' . $local['imagen_url']) ?>" alt="Foto de <?= $local['nombre_negocio'] ?>" class="foto-restaurante">
                        <?php else: ?>
                            <div class="placeholder-img"><i class="fas fa-store fa-4x"></i></div>
                        <?php endif; ?>

                        <h3><?= $local['nombre_negocio'] ?></h3>
                        <p><?= $local['descripcion'] ?></p>
                        <p><strong>📍 Ubicación:</strong> <?= $local['direccion'] ?></p>
                        
                        <div class="distancia-text" id="dist-<?= $local['id_restaurante'] ?>"></div>
                        
                        <?php if($local['estatus'] == 'abierto'): ?>
                            <span class="etiqueta-estado estado-abierto" style="margin-top:10px; display:inline-block;">Abierto Ahora</span>
                            <br><br>
                            <a href="<?= base_url('menu/' . $local['id_restaurante']) ?>" class="btn-llamativo" style="padding: 10px 15px; font-size: 14px; text-decoration: none;">Ver Menú</a>
                        <?php else: ?>
                            <span class="etiqueta-estado estado-cerrado" style="margin-top:10px; display:inline-block;">Cerrado</span>
                            <br><br>
                            <button class="btn-desactivado" disabled><i class="fas fa-lock"></i> Menú no disponible</button>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <br>
        <a href="<?= base_url('locales') ?>" class="btn-llamativo" style="text-decoration: none; display: inline-block;">Ver todos los restaurantes</a>
    </div>

    <div class="contenedor">
        <h2 style="color: #C1121F; font-size: 2rem;">¿Por qué elegir DodoFood?</h2>
        <div class="features">
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-shopping-bag"></i></div>
                <h3>Recolección Rápida</h3>
                <p>Tu comida se prepara al instante para que te la lleves calientita. ¡Solo llega, recoge y disfruta!</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-utensils"></i></div>
                <h3>Apoya lo Local</h3>
                <p>Al pedir con nosotros, apoyas directamente a los negocios y familias de tu propia comunidad.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-credit-card"></i></div>
                <h3>Pago Seguro</h3>
                <p>Paga fácilmente en línea con tu tarjeta de crédito o débito con total tranquilidad y seguridad.</p>
            </div>
        </div>
    </div>

    <footer class="footer-animado">
        <div class="footer-content">
            <div class="logo-badge" style="margin-bottom: 10px; transform: scale(0.9);">
                <div class="logo-icon"><img src="<?= base_url('img/dodo_realista.png') ?>" alt="Dodo Logo"></div>
                <div class="logo-text">Dodo<span>Food</span></div>
            </div>
            <p style="max-width: 500px; margin: 10px auto; color: #CAF0F8;">
                El mejor sazón local listo para que pases por él. Rápido, seguro y delicioso.
            </p>
            <div class="social-icons">
                <a href="#" class="social-icon" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                <a href="https://www.instagram.com/its_dodo_food?igsh=MWZra2ZnMnV2dGE5aQ==" class="social-icon" title="Instagram"><i class="fab fa-instagram"></i></a>
            </div>
            <div class="footer-text">&copy; <?= date('Y') ?> DodoFood. Todos los derechos reservados. - Contacto 246 143 4577</div>
        </div>
    </footer>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    
    <script>
        var map = L.map('mapa-locales').setView([19.3139, -98.2404], 13);
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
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
                    ? `<br><br><a href="<?= base_url('menu/') ?>${local.id_restaurante}" style="background:#C1121F; color:white; padding:8px 15px; border-radius:5px; text-decoration:none; display:inline-block; font-weight:bold; width: 100%; box-sizing: border-box;">Ver Menú</a>`
                    : `<br><br><span style="background: #f8d7da; color: #721c24; padding:8px 15px; border-radius:5px; display:inline-block; font-weight:bold; width: 100%; box-sizing: border-box;"><i class="fas fa-lock"></i> Cerrado</span>`;

                var contenidoPopup = "<div style='text-align:center;'><b>" + local.nombre_negocio + "</b><br><small>" + local.direccion + "</small>" + botonMenu + "</div>";

                L.marker([local.latitud, local.longitud], {icon: iconLocal})
                 .addTo(map)
                 .bindPopup(contenidoPopup);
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

       function solicitarUbicacion(event) {
            if(event) event.preventDefault();
            
            if (navigator.geolocation) {
                document.getElementById('mensaje-ubicacion').innerText = "📍 Buscando tu ubicación...";
                
                navigator.geolocation.getCurrentPosition(function(position) {
                    var userLat = position.coords.latitude;
                    var userLon = position.coords.longitude;

                    map.setView([userLat, userLon], 14);
                    L.marker([userLat, userLon]).addTo(map).bindPopup("¡Estás aquí!").openPopup();
                    
                    document.getElementById('mensaje-ubicacion').innerHTML = "<span style='color: #198754;'><i class='fas fa-check-circle'></i> Ubicación detectada. Mostrando los más cercanos:</span>";

                    let listaLocales = [];

                    document.querySelectorAll('.tarjeta-local').forEach(function(tarjeta) {
                        var latLocal = parseFloat(tarjeta.getAttribute('data-lat'));
                        var lonLocal = parseFloat(tarjeta.getAttribute('data-lon'));
                        var idLocal = tarjeta.getAttribute('data-id');

                        if(latLocal && lonLocal) {
                            var distancia = parseFloat(calcularDistancia(userLat, userLon, latLocal, lonLocal));
                            document.getElementById('dist-' + idLocal).innerHTML = "<i class='fas fa-route'></i> A " + distancia + " km de ti";
                            
                            listaLocales.push({
                                elemento: tarjeta,
                                distancia: distancia
                            });
                        } else {
                            tarjeta.style.display = 'none'; 
                        }
                    });

                    listaLocales.sort((a, b) => a.distancia - b.distancia);

                    let contadorVisibles = 0;
                    let maxPermitidos = <?= $es_inicio ? 20 : 9999 ?>;
                    let contenedor = document.getElementById('lista-restaurantes');

                    listaLocales.forEach(function(local) {
                        if (local.distancia <= 2 && contadorVisibles < maxPermitidos) {
                            local.elemento.style.display = 'block'; 
                            contenedor.appendChild(local.elemento); 
                            contadorVisibles++;
                        } else {
                            local.elemento.style.display = 'none'; 
                        }
                    });

                    if (contadorVisibles === 0) {
                        document.getElementById('mensaje-ubicacion').innerHTML = "<span style='color: #C1121F;'><i class='fas fa-exclamation-triangle'></i> Lo sentimos, no encontramos restaurantes disponibles en un radio de 2 km.</span>";
                    }

                    document.getElementById('mapa-locales').scrollIntoView({ behavior: 'smooth' });
                    
                }, function(error) {
                    document.getElementById('mensaje-ubicacion').innerText = "❌ No se pudo obtener tu ubicación. Verifica los permisos de tu navegador.";
                });
            } else {
                alert("Tu navegador no soporta geolocalización.");
            }
        }
    </script>
</body>
</html>