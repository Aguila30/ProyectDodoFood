<?php

namespace App\Controllers;

use App\Models\PlatilloModel;

class Carrito extends BaseController
{
    // =================================================================
    // 1. NUEVO: Mostrar pantalla intermedia para elegir la cantidad
    // =================================================================
    public function configurar($id_platillo)
    {
        $session = session();
        
        if ($session->get('rol') === 'dueno') {
            return redirect()->to(base_url('panel_dueno'));
        }
        if (!$session->get('isLoggedIn')) {
            return redirect()->to(base_url('login'))->with('error', 'Por favor, inicia sesión para poder agregar platillos al carrito.');
        }

        $modeloPlatillo = new PlatilloModel();
        $datos['platillo'] = $modeloPlatillo->find($id_platillo);
        
        if (!$datos['platillo']) return redirect()->to(base_url('locales'));

        return view('configurar_pedido', $datos);
    }

    // =================================================================
    // 2. MODIFICADO: Ahora recibe ID y cantidad por POST desde la vista
    // =================================================================
    public function agregar()
    {
        $session = session();
        
        if ($session->get('rol') === 'dueno') return redirect()->to(base_url('panel_dueno'));
        if (!$session->get('isLoggedIn')) return redirect()->to(base_url('login'));

        // Recibimos los datos del formulario de configuración
        $id_platillo = $this->request->getPost('id_platillo');
        $cantidad = (int) $this->request->getPost('cantidad');

        if ($cantidad < 1) $cantidad = 1; // Seguridad por si intentan poner números negativos

        $modeloPlatillo = new PlatilloModel();
        $platillo = $modeloPlatillo->find($id_platillo);

        if ($platillo) {
            $carritoActual = $session->get('carrito') ?? [];
            
            // Generamos un ID único para la línea (ej. cart_5f4a6b)
            // Esto es vital para poder eliminar un producto específico después
            $id_linea = uniqid('cart_');

            // Anotamos el platillo con su cantidad y subtotal
            $carritoActual[] = [
                'id_linea' => $id_linea,
                'id'       => $platillo['id_platillo'],
                'nombre'   => $platillo['nombre_platillo'],
                'precio'   => $platillo['precio'],
                'cantidad' => $cantidad,
                'subtotal' => $platillo['precio'] * $cantidad,
                'id_restaurante' => $platillo['id_restaurante'] 
            ];

            $session->set('carrito', $carritoActual);
        }

        // Regresamos al carrito para que vea lo que acaba de añadir
        return redirect()->to(base_url('menu/' . $platillo['id_restaurante']))->with('success', '¡Platillo añadido a tu bolsa!');
    }

    // =================================================================
    // 3. NUEVO: Función para eliminar un platillo de la bolsa
    // =================================================================
    public function eliminar($id_linea)
    {
        $session = session();
        $carritoActual = $session->get('carrito') ?? [];

        foreach ($carritoActual as $indice => $item) {
            if ($item['id_linea'] === $id_linea) {
                unset($carritoActual[$indice]); // Borramos el elemento
                break;
            }
        }

        // Reindexamos el arreglo para que no queden huecos en la memoria
        $carritoActual = array_values($carritoActual);
        $session->set('carrito', $carritoActual);

        return redirect()->to(base_url('carrito'));
    }

    // =================================================================
    // 4. ORIGINAL: Ver carrito (Queda intacto)
    // =================================================================
    public function ver()
    {
        $session = session();
        
        if ($session->get('rol') === 'dueno') {
            return redirect()->to(base_url('panel_dueno'));
        }

        $datos = [
            'carrito' => $session->get('carrito') ?? []
        ];

        return view('ver_carrito', $datos);
    }

    // =================================================================
    // 5. ORIGINAL MODIFICADO: Ajustamos matemáticas para cantidades
    // =================================================================
    public function checkout()
    {
        $session = session();
        $carrito = $session->get('carrito') ?? [];
        
        if (empty($carrito)) {
            return redirect()->to(base_url('locales'));
        }

        $total = 0;
        $cantidad_articulos = 0;
        
        foreach ($carrito as $item) { 
            $total += $item['subtotal']; // Usamos el subtotal en lugar del precio base
            $cantidad_articulos += $item['cantidad']; // Sumamos la cantidad de piezas
        }

        $datos = [
            'total' => $total,
            'articulos' => $cantidad_articulos,
            'total_articulos' => $cantidad_articulos 
        ];

        return view('checkout_pago', $datos);
    }
}