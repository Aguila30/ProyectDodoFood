<?php

namespace App\Controllers;

use App\Models\PedidoModel; // Tendremos que crear este modelo

class Pedidos extends BaseController
{
    // Esta función la llama el cliente al pagar
    public function confirmar()
    {
        $session = session();
        $carrito = $session->get('carrito');

        // Restricción de seguridad: Los dueños de negocios no pueden realizar compras
        if ($session->get('rol') === 'dueno') {
            return redirect()->to(base_url('locales'))->with('error', 'Lo sentimos, las cuentas con perfil de dueño no tienen permitido realizar pedidos.');
        }

        if (empty($carrito)) {
            return redirect()->to(base_url('locales'));
        }

        // --- Validaciones de Pago ---
        // Recibimos los datos y eliminamos espacios en blanco o guiones del número de tarjeta
        $numero_tarjeta = str_replace([' ', '-'], '', (string) $this->request->getPost('numero_tarjeta'));
        $expiracion     = (string) $this->request->getPost('expiracion');
        $cvv            = (string) $this->request->getPost('cvv');

        if (!preg_match('/^\d{16}$/', $numero_tarjeta)) {
            return redirect()->back()->with('error', 'El número de tarjeta debe tener exactamente 16 dígitos.');
        }

        if (!preg_match('/^(0[1-9]|1[0-2])\/(\d{2})$/', $expiracion, $matches)) {
            return redirect()->back()->with('error', 'La fecha de expiración debe tener el formato MM/AA.');
        }

        $mes_exp     = (int) $matches[1];
        $anio_exp    = (int) $matches[2];
        $mes_actual  = (int) date('m');
        $anio_actual = (int) date('y'); // Obtiene el año actual en formato de 2 dígitos (ej: 26)

        // Verificamos que no sea un año pasado, y si es el mismo año, que no sea un mes pasado
        if ($anio_exp < $anio_actual || ($anio_exp === $anio_actual && $mes_exp < $mes_actual)) {
            return redirect()->back()->with('error', 'La tarjeta ingresada está vencida.');
        }

        if (!preg_match('/^\d{3,4}$/', $cvv)) {
            return redirect()->back()->with('error', 'El código de seguridad (CVV) debe tener 3 o 4 dígitos.');
        }
        // --- Fin Validaciones ---

        $pedidoModel = new \App\Models\PedidoModel();

        // Calculamos el total
        $total = 0;
        foreach ($carrito as $item) { $total += $item['precio']; }

        // Guardamos el pedido (usando datos reales del cliente logueado)
        $data = [
            'id_cliente'     => $session->get('usuario_id'),
            'id_restaurante' => 1, // Por ahora fijo a la taquería
            'total'          => $total,
            'estado'         => 'pendiente'
        ];

        $pedidoModel->insert($data);

        // Limpiamos el carrito después de comprar
        $session->remove('carrito');

        echo "<script>alert('¡Pedido enviado! El restaurante lo está preparando para que pases a recogerlo.'); window.location.href='".base_url('locales')."';</script>";
    }

    // Esta función la llama el dueño para ver sus ventas
    public function index()
    {
        $pedidoModel = new \App\Models\PedidoModel();
        // Traemos los pedidos de su restaurante (ID 1)
        $data['pedidos'] = $pedidoModel->where('id_restaurante', 1)->orderBy('fecha_pedido', 'DESC')->findAll();

        return view('pedidos_dueno', $data);
    }

    // Cambiar estado del pedido
    public function actualizar_estado($id_pedido, $estado)
    {
        if (session('rol') !== 'dueno') return redirect()->to(base_url('login'));
        
        $estados_permitidos = ['pendiente', 'preparando', 'listo', 'cancelado'];
        $estadoLimpio = strtolower(trim($estado));
        $estadoMayuscula = ucfirst($estadoLimpio); // Ej: 'Listo', 'Cancelado'
        
        if (in_array($estadoLimpio, $estados_permitidos)) {
            $db = \Config\Database::connect();
            
            // Query directa pura. Actualizamos en minúscula y luego en mayúscula si es necesario
            $db->query("UPDATE pedidos SET estado = ? WHERE id_pedido = ?", [$estadoLimpio, $id_pedido]);
            
            if ($db->affectedRows() === 0) {
                $db->query("UPDATE pedidos SET estado = ? WHERE id_pedido = ?", [$estadoMayuscula, $id_pedido]);
            }
            
            $successMessage = ($estadoLimpio === 'listo')
                ? '¡Pedido completado!'
                : '¡El pedido fue actualizado a ' . $estadoMayuscula . '!';

            // Redirección directa para evitar que el navegador cargue el caché
            return redirect()->to(base_url('pedidos/pendientes'))->with('success', $successMessage);
        }
        
        return redirect()->back()->with('error', 'Estado no válido.');
    }

    // Eliminar un pedido permanentemente
    public function eliminar($id_pedido)
    {
        if (session('rol') !== 'dueno') return redirect()->to(base_url('login'));
        
        $pedidoModel = new \App\Models\PedidoModel();
        $pedidoModel->delete($id_pedido);
        
        return redirect()->back()->with('success', 'El pedido ha sido eliminado de forma permanente.');
    }

    // Limpiar todos los pedidos finalizados
    public function limpiar_historial()
    {
        if (session('rol') !== 'dueno') return redirect()->to(base_url('login'));
        
        $db = \Config\Database::connect();
        $db->query("DELETE FROM pedidos WHERE (LOWER(estado) = 'listo' OR LOWER(estado) = 'cancelado') AND id_restaurante = 1");
        
        return redirect()->back()->with('success', 'Historial limpio. Se han eliminado todos los pedidos completados y cancelados.');
    }
}