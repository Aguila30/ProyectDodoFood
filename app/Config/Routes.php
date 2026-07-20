<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('locales', 'Restaurantes::index');
$routes->get('platillos/nuevo', 'Platillos::crear');
$routes->post('platillos/guardar', 'Platillos::guardar');
$routes->get('dueno/platillos', 'Platillos::index');
$routes->get('platillos/editar/(:num)', 'Platillos::editar/$1');
$routes->post('platillos/actualizar/(:num)', 'Platillos::actualizar/$1');
$routes->get('platillos/eliminar/(:num)', 'Platillos::eliminar/$1');
$routes->get('menu/(:num)', 'Restaurantes::menu/$1');
$routes->get('carrito/configurar/(:num)', 'Carrito::configurar/$1'); // Pantalla para elegir cantidad
$routes->post('carrito/agregar', 'Carrito::agregar');                // Guarda en sesión (Ahora es POST)
$routes->get('carrito/eliminar/(:any)', 'Carrito::eliminar/$1');     // Borra un artículo
$routes->get('carrito', 'Carrito::ver');                             // Ver la bolsa
$routes->get('carrito/checkout', 'Carrito::checkout');
$routes->get('login', 'Auth::login');
$routes->get('registro', 'Auth::registro');
$routes->post('auth/registrar', 'Auth::registrar');
$routes->post('auth/entrar', 'Auth::entrar');
$routes->get('recuperar_password', 'Auth::recuperar_password');
$routes->post('auth/procesar_recuperacion', 'Auth::procesar_recuperacion');
$routes->get('logout', 'Auth::salir');
$routes->get('panel_dueno', 'Home::panel');
$routes->get('pedidos/pendientes', 'Pedidos::index');
$routes->post('pedidos/confirmar', 'Pedidos::confirmar');
$routes->get('pedidos/actualizar_estado/(:num)/(:segment)', 'Pedidos::actualizar_estado/$1/$2');
$routes->get('pedidos/eliminar/(:num)', 'Pedidos::eliminar/$1');
$routes->get('pedidos/limpiar', 'Pedidos::limpiar_historial');
$routes->get('carrito/checkout', 'Carrito::checkout');
$routes->get('admin/dashboard', 'Admin::index');
$routes->get('dueno/perfil', 'Restaurantes::perfil');
$routes->post('dueno/actualizar_perfil', 'Restaurantes::actualizar_perfil');
$routes->get('admin/negocio/toggle/(:num)', 'Admin::toggle_negocio/$1');
$routes->get('admin/negocio/eliminar/(:num)', 'Admin::eliminar_negocio/$1');
$routes->get('admin/negocio/editar/(:num)', 'Admin::editar_negocio/$1');
$routes->post('admin/negocio/actualizar/(:num)', 'Admin::actualizar_negocio/$1');
$routes->get('admin/negocio/crear', 'Admin::crear_negocio');
$routes->post('admin/negocio/guardar', 'Admin::guardar_negocio');
$routes->get('admin/usuario/crear', 'Admin::crear_usuario');
$routes->post('admin/usuario/guardar', 'Admin::guardar_usuario');
$routes->get('admin/usuario/editar/(:num)', 'Admin::editar_usuario/$1');
$routes->post('admin/usuario/actualizar/(:num)', 'Admin::actualizar_usuario/$1');
$routes->get('admin/usuario/eliminar/(:num)', 'Admin::eliminar_usuario/$1');
$routes->get('usuario/perfil', 'Usuario::perfil');
$routes->post('usuario/actualizar', 'Usuario::actualizar');
// Rutas visuales de retorno para el cliente
$routes->get('pedidos/exito_visual', 'Pedidos::exito_visual');
$routes->get('pedidos/error_visual', 'Pedidos::error_visual');
$routes->get('pedidos/pendiente_visual', 'Pedidos::pendiente_visual');
$routes->post('pedidos/webhook', 'Pedidos::webhook');
$routes->get('dueno/toggle_estatus', 'Restaurantes::toggle_estatus');
$routes->get('dueno/vincular_mp', 'Restaurantes::vincular_mp'); // Esta será para la redirección de OAuth
$routes->get('dueno/callback_mp', 'Restaurantes::callback_mp');
$routes->post('auth/enviar_recuperacion', 'Auth::enviar_recuperacion');
$routes->get('auth/restablecer/(:any)', 'Auth::restablecer/$1');
$routes->post('auth/guardar_nueva_contrasena', 'Auth::guardar_nueva_contrasena');
$routes->get('pedidos/obtener_nuevos_json', 'Pedidos::obtener_nuevos_json');
$routes->get('pedidos/notificaciones_json', 'Pedidos::notificaciones_json');