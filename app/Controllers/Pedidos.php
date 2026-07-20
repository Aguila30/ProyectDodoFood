<?php

namespace App\Controllers;

use App\Models\PedidoModel;
use MercadoPago\MercadoPagoConfig;
use MercadoPago\Client\Preference\PreferenceClient;

class Pedidos extends BaseController
{
    public function confirmar()
    {
        $session = session();
        $carrito = $session->get('carrito');
        $db = \Config\Database::connect(); 
        $observaciones = $this->request->getPost('observaciones');
        $tipo_consumo  = $this->request->getPost('tipo_consumo') ?? 'llevar';

        if ($session->get('rol') === 'dueno') {
            return redirect()->to(base_url('locales'))->with('error', 'Lo sentimos, las cuentas con perfil de dueño no tienen permitido realizar pedidos.');
        }

        if (empty($carrito)) {
            return redirect()->to(base_url('locales'));
        }

        $observaciones = $this->request->getPost('observaciones');

        $primer_item = reset($carrito);
        $id_restaurante_actual = $primer_item['id_restaurante'] ?? null;

        if (!$id_restaurante_actual) {
            return redirect()->to(base_url('locales'))->with('error', 'No se pudo identificar el restaurante.');
        }

        $total = 0;
        foreach ($carrito as $item) { 
            $total += $item['subtotal']; 
        }

        $db->transStart();

        // 1. Guardamos el pedido maestro (ID dinámico)
        $db->table('pedidos')->insert([
            'id_cliente'     => $session->get('usuario_id'),
            'id_restaurante' => $id_restaurante_actual,
            'total'          => $total,
            'estado'         => 'pendiente',
            'observaciones'  => empty(trim($observaciones)) ? null : trim($observaciones),
            'tipo_consumo'   => $tipo_consumo
        ]);
        
        $id_pedido_nuevo = $db->insertID();

        // 2. Guardamos cada platillo en el detalle
        foreach ($carrito as $item) {
            $db->table('detalle_pedidos')->insert([
                'id_pedido'       => $id_pedido_nuevo,
                'id_platillo'     => $item['id'], 
                'cantidad'        => (int) $item['cantidad'], // Usamos la cantidad real configurada
                'precio_unitario' => $item['precio']
            ]);
        }

        $db->transComplete(); 

        if ($db->transStatus() === false) {
            return redirect()->back()->with('error', 'Hubo un problema al guardar los detalles de tu orden.');
        }

        // 3. CONFIGURAR MERCADO PAGO
        $accessToken = "APP_USR-1453561575379575-070619-5b82ceae63be4744a08460f580f9171e-3522142427"; 
        MercadoPagoConfig::setAccessToken($accessToken);

        $items_mp = [];
        foreach ($carrito as $item) {
            $items_mp[] = [
                "id"          => strval($item['id']),
                "title"       => $item['nombre'],
                "quantity"    => (int) $item['cantidad'], 
                "unit_price"  => (float) $item['precio'],
                "currency_id" => "MXN"
            ];
        }

        $client = new PreferenceClient();

        try {
            $preference = $client->create([
                "items" => $items_mp,
                "external_reference" => strval($id_pedido_nuevo),
                "back_urls" => [
                    "success" => base_url("pedidos/exito_visual"),
                    "failure" => base_url("pedidos/error_visual"),
                    "pending" => base_url("pedidos/pendiente_visual")
                ],
                "auto_return" => "approved"
            ]);

            // OPTIMIZACIÓN: QUITAMOS el $session->remove('carrito') de aquí.
            // Si el usuario cierra la pestaña de cobro, sus cosas siguen guardadas en la bolsa.
            
            return redirect()->to($preference->sandbox_init_point);

        } catch (\MercadoPago\Exceptions\MPApiException $e) {
            $db->table('pedidos')->where('id_pedido', $id_pedido_nuevo)->delete();
            $detalle_error = json_encode($e->getApiResponse()->getContent());
            return redirect()->back()->with('error', 'Motivo del rechazo MP: ' . $detalle_error);
        } catch (\Exception $e) {
            $db->table('pedidos')->where('id_pedido', $id_pedido_nuevo)->delete();
            return redirect()->back()->with('error', 'Error del sistema: ' . $e->getMessage());
        }
    }

    // Muestra las órdenes al dueño
    public function index()
    {
        if (session('rol') !== 'dueno') return redirect()->to(base_url('login'));

        $db = \Config\Database::connect();
        
       $local = $db->table('restaurantes')->where('id_dueno', session('usuario_id'))->get()->getRowArray();
        $id_restaurante_dueno = $local['id_restaurante'] ?? 0;

        $pedidos = $db->table('pedidos')
                      ->select('pedidos.*, usuarios.nombre as nombre_cliente, usuarios.telefono as telefono_cliente')
                      ->join('usuarios', 'usuarios.id_usuario = pedidos.id_cliente', 'left')
                      ->where('pedidos.id_restaurante', $id_restaurante_dueno)
                      ->where('pedidos.estado !=', 'pendiente') 
                      ->orderBy('pedidos.fecha_pedido', 'DESC')
                      ->get()->getResultArray();

        foreach ($pedidos as &$pedido) {
            $pedido['platillos'] = $db->table('detalle_pedidos')
                                      ->select('detalle_pedidos.cantidad, platillos.nombre_platillo')
                                      ->join('platillos', 'platillos.id_platillo = detalle_pedidos.id_platillo', 'left')
                                      ->where('id_pedido', $pedido['id_pedido'])
                                      ->get()->getResultArray();
        }

        return view('pedidos_dueno', ['pedidos' => $pedidos]);
    }

    // Cambiar estado del pedido
    public function actualizar_estado($id_pedido, $estado)
    {
        if (session('rol') !== 'dueno') return redirect()->to(base_url('login'));
        
        $db = \Config\Database::connect();
        $estadoLimpio = strtolower(trim($estado));
        
        // =================================================================
        // TRADUCCIÓN DEL ENUM: Cambia 'entregado' por 'completado' 
        // si en tu base de datos la columna usa esa palabra.
        // =================================================================
        if ($estadoLimpio === 'listo') {
            $estadoLimpio = 'entregado'; 
        }
        
        // Lista de estados que tu diseño de base de datos realmente acepta
        $estados_permitidos = ['pendiente', 'preparando', 'entregado', 'completado', 'cancelado'];
        
        if (in_array($estadoLimpio, $estados_permitidos)) {
            
            // Si el dueño presiona CANCELAR, procedemos a devolver el dinero
            if ($estadoLimpio === 'cancelado') {
                $pedido = $db->table('pedidos')->where('id_pedido', $id_pedido)->get()->getRowArray();
                
                if (!empty($pedido['mp_payment_id'])) {
                    try {
                        \MercadoPago\MercadoPagoConfig::setAccessToken("APP_USR-1453561575379575-070619-5b82ceae63be4744a08460f580f9171e-3522142427");
                        $refundClient = new \MercadoPago\Client\Payment\RefundClient();
                        $refundClient->create($pedido['mp_payment_id']); 
                    } catch (\Exception $e) {
                        return redirect()->back()->with('error', 'El pedido se canceló localmente, pero hubo un error devolviendo el dinero en MP: ' . $e->getMessage());
                    }
                }
            }
            
            // Usamos Query Builder para actualizar de forma limpia y directa
            $db->table('pedidos')
               ->where('id_pedido', $id_pedido)
               ->update(['estado' => $estadoLimpio]);
            
            $successMessage = ($estadoLimpio === 'cancelado')
                ? '¡Pedido cancelado y dinero devuelto al cliente exitosamente!'
                : '¡El pedido fue marcado como entregado exitosamente!';

            return redirect()->to(base_url('pedidos/pendientes'))->with('success', $successMessage);
        }
        
        return redirect()->back()->with('error', 'Estado no válido.');
    }

    public function eliminar($id_pedido)
    {
        if (session('rol') !== 'dueno') return redirect()->to(base_url('login'));
        
        $pedidoModel = new \App\Models\PedidoModel();
        $pedidoModel->delete($id_pedido);
        
        return redirect()->back()->with('success', 'El pedido ha sido eliminado de forma permanente.');
    }

    public function limpiar_historial()
    {
        if (session('rol') !== 'dueno') return redirect()->to(base_url('login'));
        
        $db = \Config\Database::connect();
        $local = $db->table('restaurantes')->where('id_dueno', session('usuario_id'))->get()->getRowArray();
        $id_restaurante_dueno = $local['id_restaurante'] ?? 0;

        $db->query("DELETE FROM pedidos WHERE (LOWER(estado) = 'listo' OR LOWER(estado) = 'cancelado') AND id_restaurante = 1");
        
        return redirect()->back()->with('success', 'Historial limpio. Se han eliminado todos los pedidos completados y cancelados.');
    }

    public function webhook()
    {
        response()->setStatusCode(200)->send();
        $topic = $this->request->getGet('topic') ?? $this->request->getGet('type');
        $id    = $this->request->getGet('id') ?? $this->request->getGet('data_id');

        if ($topic === 'payment' && !empty($id)) {
            \MercadoPago\MercadoPagoConfig::setAccessToken("TEST-YOUR-MERCADO-PAGO-ACCESS-TOKEN");
            $client = new \MercadoPago\Client\Payment\PaymentClient();

            try {
                $payment = $client->get($id);
                $id_pedido_local = $payment->external_reference;
                $status_mp       = $payment->status; 

                if (!empty($id_pedido_local)) {
                    $db = \Config\Database::connect();

                    // Cuando el Webhook detecta el dinero, saca al pedido de 'pendiente' y lo pasa a 'preparando'
                    if ($status_mp === 'approved') {
                        $db->query("UPDATE pedidos SET estado = 'preparando', mp_payment_id = ? WHERE id_pedido = ?", [$id, $id_pedido_local]);
                    } 
                    elseif ($status_mp === 'rejected' || $status_mp === 'cancelled') {
                        $db->query("UPDATE pedidos SET estado = 'cancelado', mp_payment_id = ? WHERE id_pedido = ?", [$id, $id_pedido_local]);
                    }
                }
            } catch (\Exception $e) {
                log_message('error', 'Error en Webhook Mercado Pago: ' . $e->getMessage());
            }
        }
    }

    // ==========================================
    // VISTAS DE RETORNO VISUAL (FRONTEND)
    // ==========================================
    public function exito_visual()
    {
        // CORRECCIÓN UX: Vaciamos el carrito de compras AQUÍ, 
        // ya que el cliente pagó de forma exitosa.
        $session = session();
        $session->remove('carrito');

        echo "<h1>¡Pago Aprobado!</h1><p>Tu orden ha sido confirmada. El restaurante comenzará a prepararla en breve.</p>";
        echo "<a href='".base_url('locales')."'>Volver al inicio</a>";
    }

    public function error_visual()
    {
        // Si falló, no borramos el carrito para que pueda reintentar cómodamente
        echo "<h1>Pago Rechazado o Fallido</h1><p>Hubo un problema al procesar tu transacción. Por favor, intenta de nuevo.</p>";
        echo "<a href='".base_url('carrito')."'>Volver a mi bolsa de compras</a>";
    }

    public function pendiente_visual()
    {
        echo "<h1>Pago Pendiente</h1><p>Tu pago está en revisión (ej. depósito en OXXO). Te avisaremos cuando se confirme.</p>";
        echo "<a href='".base_url('locales')."'>Volver al inicio</a>";
    }

    // NUEVO: Devuelve los pedidos en formato JSON para el rastreo en tiempo real
    public function obtener_nuevos_json()
    {
        if (session('rol') !== 'dueno') {
            return $this->response->setJSON(['error' => 'No autorizado']);
        }

        $db = \Config\Database::connect();
        
       $local = $db->table('restaurantes')->where('id_dueno', session('usuario_id'))->get()->getRowArray();
        $id_restaurante_dueno = $local['id_restaurante'] ?? 0;

        $pedidos = $db->table('pedidos')
                      ->select('pedidos.*, usuarios.nombre as nombre_cliente, usuarios.telefono as telefono_cliente')
                      ->join('usuarios', 'usuarios.id_usuario = pedidos.id_cliente', 'left')
                      ->where('pedidos.id_restaurante', $id_restaurante_dueno) // 🌟 CAMBIO: ID Dinámico
                      ->where('pedidos.estado !=', 'pendiente') 
                      ->orderBy('pedidos.fecha_pedido', 'DESC')
                      ->get()->getResultArray();

        foreach ($pedidos as &$pedido) {
            $pedido['platillos'] = $db->table('detalle_pedidos')
                                      ->select('detalle_pedidos.cantidad, platillos.nombre_platillo')
                                      ->join('platillos', 'platillos.id_platillo = detalle_pedidos.id_platillo', 'left')
                                      ->where('id_pedido', $pedido['id_pedido'])
                                      ->get()->getResultArray();
                                      
            // Formateamos la fecha amigablemente para que JS la pinte directo
            $pedido['fecha_formateada'] = date('d/m/Y - h:i A', strtotime($pedido['fecha_pedido']));
        }

        return $this->response->setJSON($pedidos);
    }

    // =================================================================
    // NUEVO: Generador de Notificaciones Dinámicas
    // =================================================================
    public function notificaciones_json()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return $this->response->setJSON(['error' => 'No autorizado']);
        }

        $db = \Config\Database::connect();
        $rol = $session->get('rol');
        $usuario_id = $session->get('usuario_id');
        $notificaciones = [];

        if ($rol === 'dueno') {
            // Lógica para el DUEÑO (Solo pedidos nuevos)
            $local = $db->table('restaurantes')->where('id_dueno', $usuario_id)->get()->getRowArray();
            $id_restaurante = $local['id_restaurante'] ?? 0;

            $pedidos = $db->table('pedidos')
                          ->select('pedidos.id_pedido, pedidos.fecha_pedido, usuarios.nombre as nombre_cliente')
                          ->join('usuarios', 'usuarios.id_usuario = pedidos.id_cliente', 'left')
                          ->where('pedidos.id_restaurante', $id_restaurante)
                          ->where('pedidos.estado', 'preparando') // Solo le avisamos de los activos
                          ->orderBy('pedidos.id_pedido', 'DESC')
                          ->limit(10)
                          ->get()->getResultArray();

            foreach ($pedidos as $p) {
                $hora = date('h:i A', strtotime($p['fecha_pedido']));
                $notificaciones[] = [
                    'id'      => $p['id_pedido'],
                    'mensaje' => "Nuevo pedido de <b>{$p['nombre_cliente']}</b> a las {$hora}",
                    'url'     => base_url('pedidos/pendientes'), // Clickable para el dueño
                    'icono'   => 'fas fa-concierge-bell',
                    'color'   => '#F77F00'
                ];
            }
            
        } else {
            // Lógica para el CLIENTE (Estados de su comida)
            $pedidos = $db->table('pedidos')
                          ->select('pedidos.id_pedido, pedidos.estado, restaurantes.nombre_negocio')
                          ->join('restaurantes', 'restaurantes.id_restaurante = pedidos.id_restaurante', 'left')
                          ->where('pedidos.id_cliente', $usuario_id)
                          ->where('pedidos.estado !=', 'pendiente') // Ignoramos borradores
                          ->orderBy('pedidos.id_pedido', 'DESC')
                          ->limit(10)
                          ->get()->getResultArray();

            foreach ($pedidos as $p) {
                $estado = strtolower(trim($p['estado']));
                $mensaje = ""; $icono = ""; $color = "";

                if ($estado === 'preparando') {
                    $mensaje = "Tu pedido en <b>{$p['nombre_negocio']}</b> ha sido aceptado y se está preparando.";
                    $icono = "fas fa-fire"; $color = "#F77F00";
                } elseif (in_array($estado, ['listo', 'entregado', 'completado'])) {
                    $mensaje = "¡Tu pedido en <b>{$p['nombre_negocio']}</b> está listo!";
                    $icono = "fas fa-check-circle"; $color = "#198754";
                } elseif ($estado === 'cancelado') {
                    $mensaje = "Tu pedido en <b>{$p['nombre_negocio']}</b> ha sido cancelado o rechazado.";
                    $icono = "fas fa-times-circle"; $color = "#dc3545";
                }

                if ($mensaje !== "") {
                    $notificaciones[] = [
                        'id'      => $p['id_pedido'],
                        'mensaje' => $mensaje,
                        'url'     => '#', // NO clickable (Solo vista)
                        'icono'   => $icono,
                        'color'   => $color
                    ];
                }
            }
        }

        return $this->response->setJSON(['notificaciones' => $notificaciones]);
    }
}