<?php

namespace App\Controllers;

use App\Models\UserModel;

class Usuario extends BaseController
{
    public function perfil()
    {
        if (!session('isLoggedIn')) return redirect()->to(base_url('login'));
        
        $userModel = new UserModel();
        $data['usuario'] = $userModel->find(session('usuario_id'));
        
        return view('perfil_usuario', $data);
    }

    public function actualizar()
    {
        if (!session('isLoggedIn')) return redirect()->to(base_url('login'));
        
        $userModel = new UserModel();
        $id = session('usuario_id');
        
        $data = [
            'nombre' => $this->request->getPost('nombre'),
            'correo' => $this->request->getPost('correo')
        ];

        if (!empty($this->request->getPost('password'))) {
            $data['password'] = $this->request->getPost('password');
        }

        $archivoImagen = $this->request->getFile('foto_perfil');
        if ($archivoImagen && $archivoImagen->isValid() && !$archivoImagen->hasMoved()) {
            $nombreImagen = $archivoImagen->getRandomName();
            $archivoImagen->move('img/usuarios', $nombreImagen);
            $data['foto_perfil'] = $nombreImagen;
        }

        $userModel->update($id, $data);
        
        // Actualizamos el nombre en la memoria (sesión) para que la barra de navegación cambie al instante
        session()->set('nombre', $data['nombre']);
        
        return redirect()->back()->with('success', '¡Tu perfil ha sido actualizado correctamente!');
    }
}