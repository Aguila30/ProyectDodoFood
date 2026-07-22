<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Perfil del Negocio - DodoFood</title>
    <link rel="icon" type="image/png" href="<?= base_url('img/dodo_icon.png') ?>">
    <link rel="stylesheet" href="<?= base_url('css/styles.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <style>
        body { background-color: #f4f7f6; margin: 0; padding: 0; }
        .edit-container { max-width: 650px; margin: 50px auto; background: white; padding: 40px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); border-top: 5px solid #FF9F1C; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: bold; color: #555; margin-bottom: 8px; }
        .form-control { width: 100%; padding: 15px; border: 2px solid #eee; border-radius: 8px; box-sizing: border-box; font-size: 16px; transition: 0.3s; }
        .form-control:focus { border-color: #C1121F; outline: none; background-color: #fdfdfd; }
        .btn-save { background: #F77F00; color: white; border: none; padding: 15px; width: 100%; border-radius: 8px; font-size: 18px; font-weight: bold; cursor: pointer; transition: 0.3s; margin-top: 10px; }
        .btn-save:hover { background: #C1121F; transform: translateY(-2px); }
        .row-horarios { display: flex; gap: 15px; }
        .row-horarios .form-group { flex: 1; }
        #mapa-picker { height: 250px; width: 100%; border-radius: 8px; border: 2px solid #eee; margin-bottom: 10px; z-index: 1; }
        .coord-inputs { display: flex; gap: 10px; }
        .coord-inputs input { background-color: #f8f9fa; color: #666; font-family: monospace; font-size: 14px; }
        .btn-calibrar { background-color: #212529; color: white; border: none; padding: 10px 15px; border-radius: 8px; font-weight: bold; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; font-size: 14px; transition: 0.3s; margin-bottom: 15px; width: 100%; justify-content: center; }
        .btn-calibrar:hover { background-color: #495057; }
    </style>
</head>
<body class="fondo-animado">
    
    <!-- 🌟 AQUÍ INYECTAMOS LA BARRA MAESTRA -->
    <?= $this->include('navbar') ?>

    <div class="edit-container">
        <h2 style="color: #C1121F; text-align: center; margin-top: 0;"><i class="fas fa-store"></i> Perfil del Negocio</h2>
        
        <?php if(session()->getFlashdata('success')): ?>
            <div style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 8px; margin-bottom: 20px; text-align: center; border: 1px solid #c3e6cb;">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('dueno/actualizar_perfil') ?>" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Nombre del Negocio</label>
                <input type="text" name="nombre_negocio" class="form-control" value="<?= esc($negocio['nombre_negocio']) ?>" required>
            </div>
            
            <div class="row-horarios">
                <div class="form-group">
                    <label>Hora de Apertura <small>(Informativa)</small></label>
                    <input type="time" name="hora_apertura" class="form-control" value="<?= esc($negocio['hora_apertura'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Hora de Cierre <small>(Automática)</small></label>
                    <input type="time" name="hora_cierre" class="form-control" value="<?= esc($negocio['hora_cierre'] ?? '') ?>">
                </div>
            </div>

            <div class="form-group">
                <label style="color: #009ee3;"><i class="fas fa-map-marker-alt"></i> Ubicación Exacta en el Mapa</label>
                <p style="font-size: 13px; color: #777; margin: 0 0 10px 0;">Mueve el marcador rojo o haz clic en el mapa para establecer dónde se encuentra tu negocio.</p>
                
                <button type="button" class="btn-calibrar" id="btnCalibrar" onclick="calibrarGPS()">
                    <i class="fas fa-crosshairs"></i> Usar mi ubicación actual
                </button>
                
                <div id="mapa-picker"></div>
                
                <div class="coord-inputs">
                    <input type="text" id="latitud" name="latitud" class="form-control" value="<?= esc($negocio['latitud'] ?? '') ?>" placeholder="Latitud" readonly>
                    <input type="text" id="longitud" name="longitud" class="form-control" value="<?= esc($negocio['longitud'] ?? '') ?>" placeholder="Longitud" readonly>
                </div>
            </div>

            <div class="form-group">
                <label>Dirección Escrita <small>(Para referencia visual)</small></label>
                <input type="text" name="direccion" class="form-control" value="<?= esc($negocio['direccion']) ?>" required>
            </div>
            
            <div class="form-group">
                <label>Descripción Corta</label>
                <textarea name="descripcion" class="form-control" rows="4" required><?= esc($negocio['descripcion']) ?></textarea>
            </div>
            <div class="form-group">
                <label>Foto del Negocio</label>
                <input type="file" name="imagen" class="form-control" accept="image/*">
            </div>
            
            <button type="submit" class="btn-save"><i class="fas fa-save"></i> Guardar Cambios</button>
            <div style="text-align: center; margin-top: 20px;">
                <a href="<?= base_url('panel_dueno') ?>" style="color: #666; text-decoration: none;"><i class="fas fa-arrow-left"></i> Volver al panel</a>
            </div>
        </form>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        var latInicial = <?= $negocio['latitud'] ? esc($negocio['latitud']) : '19.3139' ?>;
        var lonInicial = <?= $negocio['longitud'] ? esc($negocio['longitud']) : '-98.2404' ?>;
        
        var mapPicker = L.map('mapa-picker').setView([latInicial, lonInicial], 15);
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap'
        }).addTo(mapPicker);
        
        var marker = L.marker([latInicial, lonInicial], {
            draggable: true
        }).addTo(mapPicker);
        
        function actualizarInputs(lat, lon) {
            document.getElementById('latitud').value = lat.toFixed(8);
            document.getElementById('longitud').value = lon.toFixed(8);
        }
        
        marker.on('dragend', function(event) {
            var posicion = marker.getLatLng();
            actualizarInputs(posicion.lat, posicion.lng);
        });
        
        mapPicker.on('click', function(event) {
            marker.setLatLng(event.latlng);
            actualizarInputs(event.latlng.lat, event.latlng.lng);
        });

        function calibrarGPS() {
            if (navigator.geolocation) {
                var btn = document.getElementById('btnCalibrar');
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Obteniendo ubicación...';
                
                navigator.geolocation.getCurrentPosition(function(position) {
                    var lat = position.coords.latitude;
                    var lon = position.coords.longitude;
                    
                    mapPicker.setView([lat, lon], 17);
                    marker.setLatLng([lat, lon]);
                    actualizarInputs(lat, lon);
                    
                    btn.innerHTML = '<i class="fas fa-check"></i> Ubicación calibrada';
                    btn.style.backgroundColor = '#198754';
                    
                    setTimeout(function() {
                        btn.innerHTML = '<i class="fas fa-crosshairs"></i> Usar mi ubicación actual';
                        btn.style.backgroundColor = '#212529';
                    }, 3000);
                    
                }, function(error) {
                    alert("No se pudo obtener tu ubicación. Verifica los permisos de tu navegador.");
                    document.getElementById('btnCalibrar').innerHTML = '<i class="fas fa-crosshairs"></i> Usar mi ubicación actual';
                }, {
                    enableHighAccuracy: true
                });
            } else {
                alert("Tu navegador no soporta geolocalización.");
            }
        }
    </script>
</body>
</html>