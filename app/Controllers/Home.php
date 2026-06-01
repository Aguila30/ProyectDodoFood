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
    return view('panel_dueno');
}
}