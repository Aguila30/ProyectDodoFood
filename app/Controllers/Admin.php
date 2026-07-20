<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\RestauranteModel;

class Admin extends BaseController
{
    public function index()
    {
        if (session('rol') !== 'admin') {
            return redirect()->to(base_url('login'));
        }

        $userModel = new UserModel();
        $resModel = new RestauranteModel();

        $data = [
            'usuarios' => $userModel->findAll(),
            'negocios' => $resModel->findAll(),
            'total_articulos' => session('carrito') ? count(session('carrito')) : 0
        ];

        return view('admin/dashboard', $data);
    }

    // ============================================
    //        GESTIÓN DE USUARIOS
    // ============================================
    public function crear_usuario()
    {
        if (session('rol') !== 'admin') return redirect()->to(base_url('login'));
        return view('admin/crear_usuario');
    }

    public function guardar_usuario()
    {
        if (session('rol') !== 'admin') return redirect()->to(base_url('login'));
        
        $userModel = new UserModel();
        $data = [
            'nombre'   => $this->request->getPost('nombre'),
            'correo'   => $this->request->getPost('correo'),
            // SEGURIDAD: Encriptamos la contraseña del usuario creado por el admin
            'password' => hash('sha256', $this->request->getPost('password')),
            'rol'      => $this->request->getPost('rol'),
            'telefono' => $this->request->getPost('telefono') ?: null
        ];

        if ($userModel->where('correo', $data['correo'])->first()) {
            return redirect()->back()->with('error', 'Este correo ya está registrado en el sistema.');
        }
        $userModel->insert($data);
        return redirect()->back()->with('success', 'El usuario fue creado correctamente.');
    }

    public function editar_usuario($id)
    {
        if (session('rol') !== 'admin') return redirect()->to(base_url('login'));
        $userModel = new UserModel();
        $data['usuario'] = $userModel->find($id);
        if (!$data['usuario']) return redirect()->to(base_url('admin/dashboard'))->with('error', 'Usuario no encontrado.');
        return view('admin/editar_usuario', $data);
    }

    public function actualizar_usuario($id)
    {
        if (session('rol') !== 'admin') return redirect()->to(base_url('login'));
        $userModel = new UserModel();
        
        $data = [
            'nombre' => $this->request->getPost('nombre'), 
            'correo' => $this->request->getPost('correo'), 
            'rol' => $this->request->getPost('rol'),
            'telefono' => $this->request->getPost('telefono') ?: null
        ];
        
        // Si el admin escribió algo, cambiamos la contraseña encriptada
        if (!empty($this->request->getPost('password'))) {
            $data['password'] = hash('sha256', $this->request->getPost('password'));
        }

        $userModel->update($id, $data);
        return redirect()->back()->with('success', 'El usuario fue actualizado correctamente.');
    }

    public function eliminar_usuario($id)
    {
        if (session('rol') !== 'admin') return redirect()->to(base_url('login'));
        if ($id == session('usuario_id')) return redirect()->back()->with('error', 'No puedes eliminarte a ti mismo.');
        
        $userModel = new UserModel();
        $userModel->delete($id);
        return redirect()->back()->with('success', 'Usuario eliminado de manera permanente.');
    }

    // ============================================
    //        GESTIÓN DE NEGOCIOS
    // ============================================
    public function toggle_negocio($id)
    {
        if (session('rol') !== 'admin') return $this->response->setJSON(['status' => 'error', 'message' => 'No autorizado']);

        $resModel = new RestauranteModel();
        $negocio = $resModel->find($id);
        
        if ($negocio) {
            $nuevoEstatus = (isset($negocio['estatus']) && $negocio['estatus'] == 'abierto') ? 'cerrado' : 'abierto';
            $resModel->update($id, ['estatus' => $nuevoEstatus]);
            return $this->response->setJSON(['status' => 'success', 'nuevoEstatus' => $nuevoEstatus]);
        }
        return $this->response->setJSON(['status' => 'error', 'message' => 'Restaurante no encontrado.']);
    }

    public function editar_negocio($id)
    {
        if (session('rol') !== 'admin') return redirect()->to(base_url('login'));

        $resModel = new RestauranteModel();
        $userModel = new UserModel();
        
        $data['negocio'] = $resModel->find($id);
        // Enviamos la lista de posibles dueños para que el admin asigne el local
        $data['duenos'] = $userModel->where('rol', 'dueno')->findAll();

        if (!$data['negocio']) return redirect()->to(base_url('admin/dashboard'))->with('error', 'Negocio no encontrado.');

        return view('admin/editar_negocio', $data);
    }

    public function actualizar_negocio($id)
    {
        if (session('rol') !== 'admin') return redirect()->to(base_url('login'));
        $resModel = new RestauranteModel();
        
        $data = [
            'nombre_negocio' => $this->request->getPost('nombre_negocio'),
            'direccion'      => $this->request->getPost('direccion'),
            'descripcion'    => $this->request->getPost('descripcion'),
            'id_dueno'       => $this->request->getPost('id_dueno') // ASIGNACIÓN DEL DUEÑO
        ];

        // Lógica para actualizar la imagen si el admin sube una
        $archivoImagen = $this->request->getFile('imagen');
        if ($archivoImagen && $archivoImagen->isValid() && !$archivoImagen->hasMoved()) {
            $nombreImagen = $archivoImagen->getRandomName();
            $archivoImagen->move('img/restaurantes', $nombreImagen);
            $data['imagen_url'] = $nombreImagen;
        }

        $resModel->update($id, $data);

        return redirect()->back()->with('success', 'El negocio ha sido actualizado correctamente.');
    }

    public function eliminar_negocio($id)
    {
        if (session('rol') !== 'admin') return redirect()->to(base_url('login'));
        
        $resModel = new RestauranteModel();
        $resModel->delete($id);
        return redirect()->back()->with('success', 'El restaurante fue eliminado exitosamente del sistema.');
    }

    public function crear_negocio()
    {
        if (session('rol') !== 'admin') return redirect()->to(base_url('login'));
        $userModel = new UserModel();
        // Enviamos la lista de posibles dueños a la vista
        $data['duenos'] = $userModel->where('rol', 'dueno')->findAll();
        return view('admin/crear_negocio', $data);
    }

    public function guardar_negocio()
    {
        if (session('rol') !== 'admin') return redirect()->to(base_url('login'));
        $resModel = new RestauranteModel();
        
        $data = [
            'nombre_negocio' => $this->request->getPost('nombre_negocio'), 
            'direccion'      => $this->request->getPost('direccion'), 
            'descripcion'    => $this->request->getPost('descripcion'), 
            'estatus'        => 'cerrado',
            'id_dueno'       => $this->request->getPost('id_dueno') // ASIGNACIÓN DEL DUEÑO AL CREAR
        ];

        $archivoImagen = $this->request->getFile('imagen');
        if ($archivoImagen && $archivoImagen->isValid() && !$archivoImagen->hasMoved()) {
            $nombreImagen = $archivoImagen->getRandomName();
            $archivoImagen->move('img/restaurantes', $nombreImagen);
            $data['imagen_url'] = $nombreImagen;
        }
        
        $resModel->insert($data);

        return redirect()->back()->with('success', 'El nuevo restaurante fue creado y asignado exitosamente.');
    }
}