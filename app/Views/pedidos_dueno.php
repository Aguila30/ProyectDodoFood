<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
    <meta http-equiv="Pragma" content="no-cache" />
    <meta http-equiv="Expires" content="0" />
    <title>Gestión de Órdenes - DodoFood</title>
    <link rel="icon" type="image/png" href="<?= base_url('img/dodo_icon.png') ?>">
    <link rel="stylesheet" href="<?= base_url('css/styles.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f4f7f6; }
        .pedidos-container { max-width: 900px; margin: 40px auto; padding: 0 20px; }
        .header-title { color: #C1121F; margin: 0; display: flex; align-items: center; gap: 10px; }
        .pedido-card { background: white; border-radius: 12px; padding: 25px; margin-bottom: 25px; box-shadow: 0 8px 20px rgba(0,0,0,0.08); border: 1px solid #e0e0e0; display: flex; justify-content: space-between; align-items: flex-start; border-left: 6px solid #F77F00; transition: all 0.3s ease; }
        .pedido-card:hover { transform: translateY(-5px); box-shadow: 0 12px 30px rgba(0,0,0,0.12); border-left-color: #C1121F; }
        
        .card-listo, .pedido-card.card-listo { background-color: #d4edda !important; border: 2px solid #28a745 !important; border-left: 8px solid #198754 !important; box-shadow: 0 5px 15px rgba(25,135,84,0.15) !important; }
        .card-listo:hover { background-color: #c3e6cb !important; }
        .card-listo .pedido-info h3, .card-listo .pedido-info p, .card-listo .pedido-total .monto { color: #155724 !important; }
        .card-listo .pedido-info p i, .card-listo .pedido-info h3 i { color: #198754 !important; }
        .card-cancelado, .pedido-card.card-cancelado { border-left-color: #dc3545 !important; background-color: #fff5f5 !important; opacity: 0.8; }
        .card-cancelado:hover { opacity: 1; }

        .pedido-info { flex: 1; padding-right: 20px; }
        .pedido-info h3 { margin: 0 0 10px 0; color: #212529; font-size: 20px; display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        .pedido-info p { margin: 0 0 5px 0; color: #6c757d; font-size: 15px; display: flex; align-items: center; gap: 8px; }
        
        /* NUEVO: Insignias de consumo */
        .badge-consumo { padding: 4px 12px; border-radius: 6px; font-size: 12px; font-weight: bold; margin-left: 10px; color: white; display: inline-flex; align-items: center; gap: 5px; }
        .consumo-local { background: #023E8A; }
        .consumo-llevar { background: #e63946; }
        
        .lista-platillos { list-style: none; padding: 0; margin: 15px 0; font-size: 16px; color: #333; border-top: 1px dashed #ddd; border-bottom: 1px dashed #ddd; padding-top: 15px; padding-bottom: 15px; }
        .lista-platillos li { margin-bottom: 8px; display: flex; gap: 10px; }
        .cantidad-badge { background-color: #212529; color: white; padding: 2px 8px; border-radius: 4px; font-weight: bold; font-size: 14px; }
        .nota-observacion { background-color: #fff3cd; padding: 12px; border-radius: 8px; font-size: 14px; color: #856404; margin-top: 15px; border-left: 4px solid #ffc107; line-height: 1.5; }
        
        .pedido-total { text-align: right; min-width: 200px; }
        .pedido-total .monto { font-size: 26px; font-weight: 900; color: #C1121F; display: block; margin-bottom: 10px; }
        .badge-estado { padding: 6px 15px; border-radius: 50px; font-size: 13px; font-weight: bold; text-transform: uppercase; letter-spacing: 1px; display: inline-block; }
        .estado-preparando { background-color: #cce5ff; color: #004085; border: 1px solid #b8daff; }
        .estado-listo { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .estado-cancelado { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .estado-default { background-color: #e2e3e5; color: #383d41; border: 1px solid #d6d8db; }
        
        .btn-accion { padding: 10px 16px; border-radius: 6px; font-size: 14px; font-weight: bold; text-decoration: none; transition: 0.3s; display: inline-flex; align-items: center; gap: 8px; width: 100%; box-sizing: border-box; justify-content: center; }
        .btn-listo { background-color: #198754; color: white; border: 1px solid #146c43; }
        .btn-listo:hover { background-color: #146c43; }
        .btn-cancelar { background-color: #dc3545; color: white; border: 1px solid #bd2130; }
        .btn-cancelar:hover { background-color: #bd2130; }
        .btn-eliminar-ind { background-color: #6c757d; color: white; border: 1px solid #5a6268; width: auto; }
        .btn-eliminar-ind:hover { background-color: #5a6268; color: white; }
        .btn-limpiar { background: #e63946; color: white; border: none; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: bold; transition: 0.3s; display: inline-flex; align-items: center; gap: 8px; }
        .btn-limpiar:hover { background: #d90429; transform: translateY(-2px); box-shadow: 0 4px 10px rgba(230,57,70,0.3); }
        
        .search-orders-container { position: relative; margin-bottom: 30px; width: 100%; }
        .search-orders-container i { position: absolute; left: 20px; top: 50%; transform: translateY(-50%); color: #adb5bd; font-size: 18px; }
        .search-control { width: 100%; padding: 15px 20px 15px 50px; border: 2px solid #eee; border-radius: 30px; font-size: 16px; background: #fff; box-shadow: 0 4px 15px rgba(0,0,0,0.03); outline: none; transition: all 0.3s ease; box-sizing: border-box; }
        .search-control:focus { border-color: #C1121F; box-shadow: 0 4px 20px rgba(193, 18, 31, 0.15); }

        @media (max-width: 600px) {
            .pedido-card { flex-direction: column; align-items: stretch; gap: 15px; }
            .pedido-total { text-align: left; }
            .pedido-info { padding-right: 0; }
        }
    </style>
</head>
<body class="fondo-animado">
    
    <?= $this->include('navbar') ?>

    <div class="pedidos-container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; flex-wrap: wrap; gap: 15px;">
            <h2 class="header-title"><i class="fas fa-clipboard-list"></i> Gestión de Órdenes</h2>
            <a href="<?= base_url('pedidos/limpiar') ?>" class="btn-limpiar" onclick="return confirm('¿Estás seguro de que quieres eliminar TODO el historial de pedidos finalizados y cancelados?');"><i class="fas fa-trash-alt"></i> Limpiar Historial</a>
        </div>
        
        <div class="search-orders-container">
            <i class="fas fa-search"></i>
            <input type="text" id="searchOrderInput" class="search-control" placeholder="Buscar por nombre de cliente, teléfono o platillo..." onkeyup="filtrarPedidos()">
        </div>
        
        <?php if(session()->getFlashdata('success')): ?>
            <div style="background-color: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center; font-weight: bold;">
                <i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>
        <?php if(session()->getFlashdata('error')): ?>
            <div style="background-color: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center; font-weight: bold;">
                <i class="fas fa-exclamation-circle"></i> <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <div id="lista-pedidos-padre">
            <?php if(!empty($pedidos)): ?>
                <?php foreach($pedidos as $p): ?>
                    <?php 
                        $claseEstado = 'estado-default';
                        $claseCard = '';
                        $estadoLower = strtolower(trim($p['estado']));
                        
                        if ($estadoLower === 'preparando') {
                            $claseEstado = 'estado-preparando';
                        } elseif (in_array($estadoLower, ['listo', 'completado', 'entregado'])) {
                            $claseEstado = 'estado-listo';
                            $claseCard = 'card-listo';
                        } elseif ($estadoLower === 'cancelado') {
                            $claseEstado = 'estado-cancelado';
                            $claseCard = 'card-cancelado';
                        }

                        // NUEVO: Evaluación del tipo de consumo
                        $tipo = $p['tipo_consumo'] ?? 'llevar';
                        $badgeHTML = ($tipo === 'local') 
                            ? '<span class="badge-consumo consumo-local"><i class="fas fa-utensils"></i> Comer aquí</span>'
                            : '<span class="badge-consumo consumo-llevar"><i class="fas fa-shopping-bag"></i> Para llevar</span>';
                    ?>
                    <div class="pedido-card <?= $claseCard ?>" data-id="<?= esc($p['id_pedido']) ?>">
                        
                        <div class="pedido-info">
                            <!-- Inyectamos el badge justo al lado del título -->
                            <h3><i class="fas fa-shopping-bag" style="color: #F77F00;"></i> Orden de <?= esc($p['nombre_cliente'] ?? 'Cliente anónimo') ?> <?= $badgeHTML ?></h3>
                            <p><i class="far fa-clock"></i> <strong>Recibida:</strong> <?= date('d/m/Y - h:i A', strtotime($p['fecha_pedido'])) ?></p>
                            
                            <?php if(!empty($p['telefono_cliente'])): ?>
                                <p><i class="fas fa-phone-alt"></i> <strong>Teléfono:</strong> <?= esc($p['telefono_cliente']) ?></p>
                            <?php endif; ?>

                            <?php if(!empty($p['platillos'])): ?>
                                <ul class="lista-platillos">
                                    <?php foreach($p['platillos'] as $item): ?>
                                        <li>
                                            <span class="whitespace-nowrap"><span class="cantidad-badge"><?= esc($item['cantidad']) ?>x</span> 
                                            <?= esc($item['nombre_platillo']) ?></span>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>

                            <?php if(!empty($p['observaciones'])): ?>
                                <div class="nota-observacion">
                                    <i class="fas fa-comment-dots"></i> <strong>Notas del cliente:</strong><br>
                                    <?= esc($p['observaciones']) ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="pedido-total">
                            <span class="monto">$<?= number_format($p['total'], 2) ?></span>
                            
                            <span class="badge-estado <?= $claseEstado ?>">
                                <?= in_array($estadoLower, ['listo', 'completado', 'entregado']) ? 'Entregada' : esc($p['estado']) ?>
                            </span>
                            
                            <div style="margin-top: 20px; display: flex; flex-direction: column; gap: 10px; align-items: flex-end; width: 100%;">
                                <?php if($estadoLower === 'preparando'): ?>
                                    <a href="<?= base_url('pedidos/actualizar_estado/' . $p['id_pedido'] . '/listo') ?>" class="btn-accion btn-listo" onclick="return confirm('¿Confirmas que el cliente ya recogió su pedido?');">
                                        <i class="fas fa-check-circle"></i> Marcar como Entregada
                                    </a>
                                    <a href="<?= base_url('pedidos/actualizar_estado/' . $p['id_pedido'] . '/cancelado') ?>" class="btn-accion btn-cancelar" onclick="return confirm('¿Seguro que deseas cancelar esta orden? Se realizará el reembolso automático mediante Mercado Pago.');">
                                        <i class="fas fa-times-circle"></i> Cancelar Orden
                                    </a>
                                
                                <?php elseif(in_array($estadoLower, ['listo', 'completado', 'entregado', 'cancelado'])): ?>
                                    <a href="<?= base_url('pedidos/eliminar/' . $p['id_pedido']) ?>" class="btn-accion btn-eliminar-ind" onclick="return confirm('¿Seguro que deseas eliminar este pedido permanentemente del historial?');">
                                        <i class="fas fa-trash"></i> Eliminar Registro
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>

                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div id="mensaje-vacio" style="text-align: center; background: white; padding: 50px 20px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                    <i class="fas fa-box-open" style="font-size: 60px; color: #ddd; margin-bottom: 20px;"></i>
                    <h3 style="color: #555;">No hay pedidos activos en este momento</h3>
                    <p style="color: #888;">Las nuevas compras de tus clientes se reflejarán aquí de forma automática.</p>
                </div>
            <?php endif; ?>
        </div>
        
        <div style="text-align: center; margin-top: 40px; margin-bottom: 30px;">
            <a href="<?= base_url('panel_dueno') ?>" style="color: #C1121F; text-decoration: none; font-weight: bold; font-size: 16px;"><i class="fas fa-arrow-left"></i> Volver al Panel Principal</a>
        </div>
    </div>

    <script>
        function filtrarPedidos() {
            let input = document.getElementById('searchOrderInput').value.toLowerCase().trim();
            let cards = document.getElementsByClassName('pedido-card');
            
            for (let i = 0; i < cards.length; i++) {
                let infoPedido = cards[i].querySelector('.pedido-info');
                
                if (infoPedido) {
                    let textoTarjeta = infoPedido.innerText.toLowerCase();
                    if (textoTarjeta.includes(input)) {
                        cards[i].style.display = 'flex';
                    } else {
                        cards[i].style.display = 'none';
                    }
                }
            }
        }

        function sonarCampanaCocina() {
            try {
                let context = new (window.AudioContext || window.webkitAudioContext)();
                let osc1 = context.createOscillator();
                let gain1 = context.createGain();
                osc1.type = 'sine';
                osc1.frequency.setValueAtTime(659.25, context.currentTime); 
                gain1.gain.setValueAtTime(0.1, context.currentTime);
                gain1.gain.exponentialRampToValueAtTime(0.001, context.currentTime + 0.4);
                osc1.connect(gain1); gain1.connect(context.destination);
                osc1.start(); osc1.stop(context.currentTime + 0.4);

                setTimeout(() => {
                    let osc2 = context.createOscillator();
                    let gain2 = context.createGain();
                    osc2.type = 'sine';
                    osc2.frequency.setValueAtTime(523.25, context.currentTime); 
                    gain2.gain.setValueAtTime(0.1, context.currentTime);
                    gain2.gain.exponentialRampToValueAtTime(0.001, context.currentTime + 0.6);
                    osc2.connect(gain2); gain2.connect(context.destination);
                    osc2.start(); osc2.stop(context.currentTime + 0.6);
                }, 200);
            } catch (e) {
                console.log("El navegador requiere interacción previa para reproducir sonido.");
            }
        }

        setInterval(verificarNuevasOrdenes, 10000);

        function verificarNuevasOrdenes() {
            fetch('<?= base_url("pedidos/obtener_nuevos_json") ?>')
                .then(response => response.json())
                .then(pedidos => {
                    if(pedidos.error) return;
                    
                    let huboCambios = false;
                    let contenedor = document.getElementById('lista-pedidos-padre');
                    let mensajeVacio = document.getElementById('mensaje-vacio');
                    
                    if (!contenedor) return;

                    pedidos.forEach(p => {
                        let estadoLimpio = p.estado.toLowerCase().trim();
                        if (estadoLimpio === 'pendiente') return;

                        let tarjetaExistente = document.querySelector(`.pedido-card[data-id="${p.id_pedido}"]`);

                        if (!tarjetaExistente) {
                            huboCambios = true;
                            
                            if (mensajeVacio) {
                                mensajeVacio.remove();
                                mensajeVacio = null;
                            }

                            let platillosHTML = '';
                            p.platillos.forEach(item => {
                                platillosHTML += `<li><span class="whitespace-nowrap"><span class="cantidad-badge">${item.cantidad}x</span> ${item.nombre_platillo}</span></li>`;
                            });

                            let notasHTML = p.observaciones ? `
                                <div class="nota-observacion">
                                    <i class="fas fa-comment-dots"></i> <strong>Notas del cliente:</strong><br>
                                    ${p.observaciones}
                                </div>` : '';

                            // NUEVO: Evaluación de la insignia en tiempo real para JS
                            let tipo = p.tipo_consumo || 'llevar';
                            let badgeHTML = (tipo === 'local') 
                                ? '<span class="badge-consumo consumo-local"><i class="fas fa-utensils"></i> Comer aquí</span>'
                                : '<span class="badge-consumo consumo-llevar"><i class="fas fa-shopping-bag"></i> Para llevar</span>';

                            let nuevaTarjeta = document.createElement('div');
                            nuevaTarjeta.className = 'pedido-card';
                            nuevaTarjeta.setAttribute('data-id', p.id_pedido);
                            nuevaTarjeta.style.borderLeftColor = '#F77F00'; 

                            nuevaTarjeta.innerHTML = `
                                <div class="pedido-info">
                                    <h3><i class="fas fa-shopping-bag" style="color: #F77F00;"></i> Orden de ${p.nombre_cliente || 'Cliente anónimo'} ${badgeHTML}</h3>
                                    <p><i class="far fa-clock"></i> <strong>Recibida:</strong> ${p.fecha_formateada}</p>
                                    ${p.telefono_cliente ? `<p><i class="fas fa-phone-alt"></i> <strong>Teléfono:</strong> ${p.telefono_cliente}</p>` : ''}
                                    <ul class="lista-platillos">${platillosHTML}</ul>
                                    ${notasHTML}
                                </div>
                                <div class="pedido-total">
                                    <span class="monto">$${parseFloat(p.total).toFixed(2)}</span>
                                    <span class="badge-estado estado-preparando">preparando</span>
                                    <div style="margin-top: 20px; display: flex; flex-direction: column; gap: 10px; align-items: flex-end; width: 100%;">
                                        <a href="<?= base_url('pedidos/actualizar_estado/') ?>/${p.id_pedido}/listo" class="btn-accion btn-listo" onclick="return confirm('¿Confirmas que el cliente ya recogió su pedido?');">
                                            <i class="fas fa-check-circle"></i> Marcar como Entregada
                                        </a>
                                        <a href="<?= base_url('pedidos/actualizar_estado/') ?>/${p.id_pedido}/cancelado" class="btn-accion btn-cancelar" onclick="return confirm('¿Seguro que deseas cancelar esta orden? Se realizará el reembolso automático mediante Mercado Pago.');">
                                            <i class="fas fa-times-circle"></i> Cancelar Orden
                                        </a>
                                    </div>
                                </div>
                            `;

                            if (contenedor.querySelector('.pedido-card')) {
                                contenedor.insertBefore(nuevaTarjeta, contenedor.firstChild);
                            } else {
                                contenedor.appendChild(nuevaTarjeta);
                            }
                        }
                    });

                    if (huboCambios) {
                        sonarCampanaCocina();
                        filtrarPedidos();
                    }
                })
                .catch(error => console.error("Error al sincronizar las órdenes:", error));
        }
    </script>
</body>
</html>