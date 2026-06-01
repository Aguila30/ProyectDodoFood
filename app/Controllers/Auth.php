<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        return view('login');
    }
    
    public function registro()
    {
        return view('registro');
    }

    public function recuperar_password()
    {
        return view('recuperar_password');
    }

    public function procesar_recuperacion()
    {
        $userModel = new UserModel();
        $correo = $this->request->getPost('correo');
        $nueva_password = $this->request->getPost('password');

        $usuario = $userModel->where('correo', $correo)->first();

        if ($usuario) {
            $userModel->update($usuario['id_usuario'], ['password' => $nueva_password]);
            return redirect()->to(base_url('login'))->with('success', 'Tu contraseña ha sido actualizada exitosamente. Ya puedes iniciar sesión.');
        } else {
            return redirect()->back()->with('error', 'No encontramos ninguna cuenta con ese correo electrónico.');
        }
    }

    public function registrar()
    {
        $userModel = new UserModel();
        
        $data = [
            'nombre'   => $this->request->getPost('nombre'),
            'correo'   => $this->request->getPost('correo'),
            'password' => $this->request->getPost('password'),
            'rol'      => 'cliente' // Por defecto, nuevos registros son clientes
        ];

        if ($userModel->where('correo', $data['correo'])->first()) {
            return redirect()->back()->with('error', 'Este correo ya está registrado.');
        }

        $userModel->insert($data);

        return redirect()->to(base_url('login'))->with('success', '¡Cuenta creada con éxito!');
    }

    public function entrar()
    {
        $session = session();
        $correo = $this->request->getPost('correo');
        $password = $this->request->getPost('password');

        $userModel = new UserModel();
        $usuario = $userModel->where('correo', $correo)->first();

        // 1. Verificación de credenciales
        if ($usuario && $password == $usuario['password']) {
            
            // 2. Guardamos la sesión
            $session->set([
                'usuario_id' => $usuario['id_usuario'],
                'nombre'     => $usuario['nombre'],
                'rol'        => $usuario['rol'],
                'isLoggedIn' => true
            ]);

            // 3. REDIRECCIÓN POR ROLES
            if ($usuario['rol'] == 'admin') {
                // Tu nueva Torre de Control
                return redirect()->to(base_url('admin/dashboard'));
            } 
            
            if ($usuario['rol'] == 'dueno') {
                // Panel para gestionar comida y pedidos
                return redirect()->to(base_url('panel_dueno'));
            } 
            
            // Caso por defecto: Clientes a la lista de locales
            return redirect()->to(base_url('locales'));
            
        } else {
            return redirect()->back()->with('error', 'Credenciales incorrectas');
        }
    }

    public function salir()
    {
        session()->destroy();
        return redirect()->to(base_url('/'));
    }
}