<?php

namespace App\Controllers;

use App\Models\PlatilloModel;

class Carrito extends BaseController
{
    public function agregar($id_platillo)
    {
        // 1. Iniciamos la sesión (nuestra libreta temporal)
        $session = session();
        
        // Los dueños no pueden agregar productos al carrito
        if ($session->get('rol') === 'dueno') {
            return redirect()->to(base_url('panel_dueno'));
        }

        // Seguridad: Verificamos si el usuario ha iniciado sesión
        if (!$session->get('isLoggedIn')) {
            return redirect()->to(base_url('login'))->with('error', 'Por favor, inicia sesión para poder agregar platillos al carrito.');
        }

        // 2. Buscamos el platillo en la base de datos
        $modeloPlatillo = new PlatilloModel();
        $platillo = $modeloPlatillo->find($id_platillo);

        // 3. Revisamos si ya existe un carrito creado en la libreta. Si no, creamos uno vacío.
        $carritoActual = $session->get('carrito') ?? [];

        // 4. Anotamos el platillo en nuestro arreglo del carrito
        $carritoActual[] = [
            'id'     => $platillo['id_platillo'],
            'nombre' => $platillo['nombre_platillo'],
            'precio' => $platillo['precio']
        ];

        // 5. Guardamos la libreta actualizada en la memoria del sistema
        $session->set('carrito', $carritoActual);

        // 6. Regresamos silenciosamente a la página anterior
        return redirect()->back();
    }
    public function ver()
    {
        $session = session();
        
        if ($session->get('rol') === 'dueno') {
            return redirect()->to(base_url('panel_dueno'));
        }

        $datos = [
            // Le pasamos todo lo que haya en la libreta. Si está vacía, pasamos un arreglo vacío [].
            'carrito' => $session->get('carrito') ?? []
        ];

        return view('ver_carrito', $datos);
    }
    public function checkout()
{
    $session = session();
    $carrito = $session->get('carrito') ?? [];
    
    // Si el carrito está vacío, lo mandamos a ver locales
    if (empty($carrito)) {
        return redirect()->to(base_url('locales'));
    }

    $total = 0;
    foreach ($carrito as $item) { 
        $total += $item['precio']; 
    }

    $datos = [
        'total' => $total,
        'articulos' => count($carrito),
        'total_articulos' => count($carrito) // Para que el botón flotante no desaparezca
    ];

    return view('checkout_pago', $datos);
}
}