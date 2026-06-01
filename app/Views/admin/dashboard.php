<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Administrador - DodoFood</title>
    <link rel="stylesheet" href="<?= base_url('css/styles.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { margin: 0; padding: 0; background-color: #f4f7f6; display: flex; height: 100vh; overflow: hidden; }
        
        /* --- MENÚ LATERAL (SIDEBAR) --- */
        .sidebar { width: 260px; background: #C1121F; color: white; display: flex; flex-direction: column; box-shadow: 4px 0 15px rgba(0,0,0,0.1); z-index: 10; }
        .sidebar-header { padding: 30px 20px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-menu { list-style: none; padding: 0; margin: 20px 0; flex: 1; }
        .sidebar-menu li { margin-bottom: 5px; }
        .sidebar-menu a { display: flex; align-items: center; gap: 15px; padding: 15px 25px; color: #fff; text-decoration: none; font-size: 16px; transition: 0.3s; border-left: 4px solid transparent; }
        .sidebar-menu a:hover, .sidebar-menu a.active { background: rgba(255,255,255,0.1); color: #FFD166; border-left-color: #FFD166; }
        .sidebar-footer { padding: 20px; border-top: 1px solid rgba(255,255,255,0.1); }
        
        /* --- ÁREA PRINCIPAL --- */
        .main-content { flex: 1; display: flex; flex-direction: column; overflow-y: auto; }
        .topbar { background: white; padding: 20px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .content-area { padding: 30px; flex: 1; }
        
        /* Pestañas (Ocultar / Mostrar) */
        .tab-section { display: none; animation: fadeIn 0.4s; }
        .tab-section.active { display: block; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        /* Tarjetas de Estadísticas */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 25px; border-radius: 12px; display: flex; align-items: center; gap: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); border-left: 5px solid #F77F00; }
        .stat-card i { font-size: 40px; color: #C1121F; opacity: 0.8; }
        .stat-info h3 { margin: 0; color: #888; font-size: 14px; text-transform: uppercase; }
        .stat-info p { margin: 5px 0 0 0; font-size: 28px; font-weight: 900; color: #333; }

        /* Tablas */
        .table-card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background-color: #f8f9fa; color: #C1121F; font-weight: 600; text-transform: uppercase; font-size: 13px; }
        tr:hover { background-color: #fdfdfd; }
        
        /* Insignias y Botones de Acción */
        .badge { padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        .badge-dueno { background: #FFD166; color: #C1121F; }
        .badge-cliente { background: #D8E2DC; color: #444; }
        .badge-activo { background: #d4edda; color: #155724; }
        .badge-inactivo { background: #f8d7da; color: #721c24; }
        
        .actions { display: flex; gap: 10px; }
        .btn-action { width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; border-radius: 8px; color: white; text-decoration: none; transition: 0.2s; border: none; cursor: pointer; }
        .btn-edit { background: #FFB703; color: #C1121F; }
        .btn-edit:hover { background: #FF9F1C; }
        .btn-toggle-on { background: #8AC926; }
        .btn-toggle-off { background: #7f8c8d; }
        .btn-delete { background: #e63946; }
        .btn-delete:hover { background: #d90429; transform: scale(1.05); }
    </style>
</head>
<body class="fondo-animado">
    <div class="bg-bubbles">
        <i class="fas fa-hamburger"></i>
        <i class="fas fa-pizza-slice"></i>
        <i class="fas fa-ice-cream"></i>
        <i class="fas fa-hotdog"></i>
        <i class="fas fa-pepper-hot"></i>
        <i class="fas fa-cheese"></i>
        <i class="fas fa-bacon"></i>
        <i class="fas fa-cookie"></i>
        <i class="fas fa-drumstick-bite"></i>
        <i class="fas fa-carrot"></i>
    </div>
    <!-- MENÚ LATERAL -->
    <div class="sidebar">
        <div class="sidebar-header">
            <div class="logo-badge" style="margin-bottom: 10px;">
                <div class="logo-icon" style="margin-right:10px;"><img src="<?= base_url('img/dodo_realista.png') ?>" alt="Dodo Logo" style="width: 35px; height: 35px; object-fit: contain;"></div>
                <div class="logo-text" style="font-size: 24px;">Dodo<span>Food</span></div>
            </div>
            <p style="color: #FFD166; margin: 0; font-size: 14px;">Torre de Control</p>
        </div>
        <ul class="sidebar-menu">
            <li><a href="#" class="active" onclick="cambiarPestana('sec-dashboard', this)"><i class="fas fa-chart-pie"></i> Dashboard</a></li>
            <li><a href="#" onclick="cambiarPestana('sec-usuarios', this)"><i class="fas fa-users"></i> Gestión de Usuarios</a></li>
            <li><a href="#" onclick="cambiarPestana('sec-negocios', this)"><i class="fas fa-store"></i> Locales y Negocios</a></li>
        </ul>
        <div class="sidebar-footer">
            <a href="<?= base_url('logout') ?>" style="color: #FFD166; text-decoration: none; font-weight: bold; display: flex; align-items: center; gap: 10px;">
                <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
            </a>
        </div>
    </div>

    <!-- CONTENIDO PRINCIPAL -->
    <div class="main-content">
        <div class="topbar">
            <h2 style="margin: 0; color: #C1121F; font-size: 20px;">¡Bienvenido, Administrador <?= session('nombre') ?>! 👋</h2>
            <div style="font-weight: 600; color: #555;"><i class="fas fa-calendar-alt"></i> <?= date('d / m / Y') ?></div>
        </div>

        <div class="content-area">
            
            <!-- Notificaciones del servidor -->
            <?php if(session()->getFlashdata('success')): ?>
                <div style="background-color: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 5px solid #28a745;">
                    <i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>
            <?php if(session()->getFlashdata('error')): ?>
                <div style="background-color: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 5px solid #dc3545;">
                    <i class="fas fa-exclamation-circle"></i> <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <!-- SECCIÓN 1: DASHBOARD GENERAL -->
            <div id="sec-dashboard" class="tab-section active">
                <div class="stats-grid">
                    <div class="stat-card">
                        <i class="fas fa-users"></i>
                        <div class="stat-info">
                            <h3>Usuarios Totales</h3>
                            <p><?= count($usuarios) ?></p>
                        </div>
                    </div>
                    <div class="stat-card" style="border-color: #FF9F1C;">
                        <i class="fas fa-store"></i>
                        <div class="stat-info">
                            <h3>Negocios Aliados</h3>
                            <p><?= count($negocios) ?></p>
                        </div>
                    </div>
                    <div class="stat-card" style="border-color: #C1121F;">
                        <i class="fas fa-hamburger"></i>
                        <div class="stat-info">
                            <h3>Módulos Activos</h3>
                            <p>OK</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECCIÓN 2: USUARIOS -->
            <div id="sec-usuarios" class="tab-section">
                <div class="table-card">
                    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #eee; padding-bottom: 15px; margin-bottom: 15px;">
                        <h3 style="color: #C1121F; margin: 0;"><i class="fas fa-users"></i> Gestión de Usuarios</h3>
                        <a href="<?= base_url('admin/usuario/crear') ?>" class="btn-llamativo" style="padding: 8px 15px; font-size: 14px; text-decoration: none;"><i class="fas fa-plus"></i> Nuevo Usuario</a>
                    </div>
                    <table>
                        <thead>
                            <tr><th>Nombre</th><th>Correo</th><th>Rol</th><th>Acciones</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach($usuarios as $u): ?>
                            <tr>
                                <td><i class="fas fa-user-circle" style="color: #aaa; margin-right: 8px;"></i> <strong><?= $u['nombre'] ?></strong></td>
                                <td><?= $u['correo'] ?></td>
                                <td><span class="badge <?= $u['rol'] == 'dueno' ? 'badge-dueno' : 'badge-cliente' ?>"><?= strtoupper($u['rol']) ?></span></td>
                                <td>
                                    <div class="actions">
                                        <a href="<?= base_url('admin/usuario/editar/' . $u['id_usuario']) ?>" class="btn-action btn-edit" title="Editar"><i class="fas fa-edit"></i></a>
                                        <a href="<?= base_url('admin/usuario/eliminar/' . $u['id_usuario']) ?>" onclick="return confirm('¿Estás seguro de eliminar este usuario?')" class="btn-action btn-delete" title="Eliminar"><i class="fas fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- SECCIÓN 3: NEGOCIOS -->
            <div id="sec-negocios" class="tab-section">
                <div class="table-card">
                    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #eee; padding-bottom: 15px; margin-bottom: 15px;">
                        <h3 style="color: #C1121F; margin: 0;"><i class="fas fa-store"></i> Directorio de Negocios</h3>
                        <a href="<?= base_url('admin/negocio/crear') ?>" class="btn-llamativo" style="padding: 8px 15px; font-size: 14px; text-decoration: none;"><i class="fas fa-plus"></i> Nuevo Negocio</a>
                    </div>
                    <table>
                        <thead>
                            <tr><th>Negocio</th><th>Descripción</th><th>Estatus</th><th style="text-align: center;">Acciones</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach($negocios as $n): ?>
                            <tr>
                                <td><strong><?= $n['nombre_negocio'] ?></strong><br><small style="color: #888;"><?= $n['direccion'] ?></small></td>
                                <td style="max-width: 250px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?= $n['descripcion'] ?></td>
                                <td>
                                    <span class="badge <?= (isset($n['estatus']) && $n['estatus'] == 'abierto') ? 'badge-activo' : 'badge-inactivo' ?>">
                                        <?= (isset($n['estatus']) && $n['estatus'] == 'abierto') ? '✅ Abierto' : '❌ Cerrado' ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="actions" style="justify-content: center;">
                                        <a href="<?= base_url('admin/negocio/editar/' . $n['id_restaurante']) ?>" class="btn-action btn-edit" title="Editar"><i class="fas fa-edit"></i></a>
                                        
                                        <?php if(isset($n['estatus']) && $n['estatus'] == 'abierto'): ?>
                                            <button onclick="toggleEstatus(<?= $n['id_restaurante'] ?>, this)" class="btn-action btn-toggle-off" title="Desactivar/Cerrar"><i class="fas fa-power-off"></i></button>
                                        <?php else: ?>
                                            <button onclick="toggleEstatus(<?= $n['id_restaurante'] ?>, this)" class="btn-action btn-toggle-on" title="Activar/Abrir"><i class="fas fa-power-off"></i></button>
                                        <?php endif; ?>

                                        <a href="<?= base_url('admin/negocio/eliminar/' . $n['id_restaurante']) ?>" onclick="return confirm('ATENCIÓN: ¿Estás completamente seguro de que deseas eliminar este restaurante y todo su menú?')" class="btn-action btn-delete" title="Eliminar"><i class="fas fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Script para cambiar entre pestañas suavemente -->
    <script>
        function cambiarPestana(id, elemento) {
            document.querySelectorAll('.tab-section').forEach(sec => sec.classList.remove('active'));
            document.getElementById(id).classList.add('active');
            document.querySelectorAll('.sidebar-menu a').forEach(enlace => enlace.classList.remove('active'));
            elemento.classList.add('active');
        }

        function toggleEstatus(id, btnElement) {
            fetch(`<?= base_url('admin/negocio/toggle/') ?>${id}`)
                .then(response => response.json())
                .then(data => {
                    if(data.status === 'success') {
                        const isAbierto = data.nuevoEstatus === 'abierto';
                        btnElement.className = `btn-action ${isAbierto ? 'btn-toggle-off' : 'btn-toggle-on'}`;
                        btnElement.title = isAbierto ? 'Desactivar/Cerrar' : 'Activar/Abrir';
                        
                        const tr = btnElement.closest('tr');
                        const badge = tr.querySelector('.badge');
                        badge.className = `badge ${isAbierto ? 'badge-activo' : 'badge-inactivo'}`;
                        badge.innerHTML = isAbierto ? '✅ Abierto' : '❌ Cerrado';
                    } else alert(data.message);
                }).catch(error => console.error('Error:', error));
        }
    </script>
</body>
</html>