<?php

namespace App\Controllers;

use App\Models\RestauranteModel;
use App\Models\PlatilloModel;

class Restaurantes extends BaseController
{
    public function index()
    {
        // Restricción: Los dueños no pueden ver el catálogo de locales
        if (session('rol') === 'dueno') {
            return redirect()->to(base_url('panel_dueno'));
        }

        $modelo = new RestauranteModel();
        $session = session(); // Iniciamos la sesión
        
        // Búsqueda
        $busqueda = $this->request->getGet('q');
        if (!empty($busqueda)) {
            $modelo->like('nombre_negocio', $busqueda);
        }
        
        // Obtenemos los restaurantes
        $datos = [
            'restaurantes' => $modelo->findAll(),
            // Contamos cuántos elementos hay en el carrito (si no hay, ponemos 0)
            'total_articulos' => $session->get('carrito') ? count($session->get('carrito')) : 0,
            'puede_comprar'   => $session->get('rol') !== 'dueno'
        ];

        return view('locales', $datos);
    }

    public function menu($id_restaurante)
    {
        // Restricción: Los dueños no pueden ver los menús de compra
        if (session('rol') === 'dueno') {
            return redirect()->to(base_url('panel_dueno'));
        }

        $modeloRestaurante = new RestauranteModel();
        $modeloPlatillo = new PlatilloModel();
        $session = session(); // Iniciamos la sesión

        // Buscamos el restaurante específico y sus platillos
        $datos = [
            'restaurante' => $modeloRestaurante->find($id_restaurante),
            'platillos'   => $modeloPlatillo->where('id_restaurante', $id_restaurante)->findAll(),
            // Pasamos el conteo también a esta vista
            'total_articulos' => $session->get('carrito') ? count($session->get('carrito')) : 0,
            'puede_comprar'   => $session->get('rol') !== 'dueno'
        ];

        return view('menu_local', $datos);
    }

    public function perfil()
    {
        if (session('rol') !== 'dueno') return redirect()->to(base_url('login'));
        $modelo = new RestauranteModel();
        
        // Nota: Seguimos usando el ID 1 fijo temporalmente, como en Platillos y Pedidos.
        $datos['negocio'] = $modelo->find(1); 
        return view('editar_perfil_dueno', $datos);
    }

    public function actualizar_perfil()
    {
        if (session('rol') !== 'dueno') return redirect()->to(base_url('login'));
        $modelo = new RestauranteModel();
        
        $data = ['nombre_negocio' => $this->request->getPost('nombre_negocio'), 'direccion' => $this->request->getPost('direccion'), 'descripcion' => $this->request->getPost('descripcion')];

        $archivoImagen = $this->request->getFile('imagen');
        if ($archivoImagen && $archivoImagen->isValid() && !$archivoImagen->hasMoved()) {
            $nombreImagen = $archivoImagen->getRandomName();
            $archivoImagen->move('img/restaurantes', $nombreImagen);
            $data['imagen_url'] = $nombreImagen;
        }

        $modelo->update(1, $data); // Actualizamos el restaurante ID 1
        return redirect()->back()->with('success', '¡La información y foto de tu negocio han sido actualizadas!');
    }
}