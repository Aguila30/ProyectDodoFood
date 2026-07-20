<?php

namespace App\Controllers;

use App\Models\RestauranteModel;

class Home extends BaseController
{
    public function index()
    {
        // Si el usuario es dueño, no debe ver el inicio público
        if (session('rol') === 'dueno') {
            return redirect()->to(base_url('panel_dueno'));
        }

        $modelo = new RestauranteModel();
        
        // Obtenemos solo 3 restaurantes para mostrarlos como destacados
        $datos['restaurantes'] = $modelo->findAll(3);

        // Aquí le decimos que cargue nuestra nueva vista con los datos
        return view('inicio', $datos);
    }
    
    public function panel()
    {
        // Verificamos por seguridad que solo entre el dueño
        if (session('rol') != 'dueno') {
            return redirect()->to(base_url('login'));
        }

        // 1. 🌟 CORRECCIÓN DINÁMICA: Obtenemos el negocio que le pertenece a este dueño específico
        $modeloRestaurante = new RestauranteModel();
        $negocio = $modeloRestaurante->where('id_dueno', session('usuario_id'))->first();

        // 2. Verificamos si este dueño ya tiene su token de Mercado Pago en la base de datos
        $db = \Config\Database::connect();
        $usuario = $db->table('usuarios')->where('id_usuario', session('usuario_id'))->get()->getRowArray();
        
        // Si el campo mp_access_token no está vacío, significa que ya lo vinculó
        $tiene_mp = !empty($usuario['mp_access_token']);

        // 3. Empaquetamos los datos y los enviamos a la vista
        $datos = [
            'negocio'  => $negocio,
            'tiene_mp' => $tiene_mp
        ];

        return view('panel_dueno', $datos);
    }
}