<?php

namespace App\Controllers;

use App\Models\PlatilloModel;
use App\Models\RestauranteModel; // NUEVO: Importamos el modelo del restaurante

class Platillos extends BaseController
{
    // Mostrar lista de platillos del dueño
    public function index()
    {
        if (session('rol') !== 'dueno') return redirect()->to(base_url('login'));
        
        // 🌟 CAMBIO DINÁMICO: Buscamos el local del dueño actual
        $resModel = new RestauranteModel();
        $negocio = $resModel->where('id_dueno', session('usuario_id'))->first();
        if (!$negocio) return redirect()->to(base_url('login'))->with('error', 'No tienes un local asignado.');
        
        $modelo = new PlatilloModel();
        $data['platillos'] = $modelo->where('id_restaurante', $negocio['id_restaurante'])->findAll();
        
        return view('dueno_platillos', $data);
    }

    // Función para mostrar el formulario
    public function crear()
    {
        if (session('rol') !== 'dueno') return redirect()->to(base_url('login'));
        
        // 🌟 CAMBIO DINÁMICO
        $resModel = new RestauranteModel();
        $negocio = $resModel->where('id_dueno', session('usuario_id'))->first();
        if (!$negocio) return redirect()->to(base_url('login'));

        $modelo = new PlatilloModel();
        $data['categorias'] = $modelo->select('categoria')->where('id_restaurante', $negocio['id_restaurante'])->distinct()->findAll();
        return view('nuevo_platillo', $data);
    }

    // Función para procesar y guardar los datos
    public function guardar()
    {
        if (session('rol') !== 'dueno') return redirect()->to(base_url('login'));
        
        // 🌟 CAMBIO DINÁMICO
        $resModel = new RestauranteModel();
        $negocio = $resModel->where('id_dueno', session('usuario_id'))->first();
        if (!$negocio) return redirect()->to(base_url('login'));

        $modelo = new PlatilloModel();
        
        // 1. Recibimos la imagen del formulario
        $archivoImagen = $this->request->getFile('imagen');
        $nombreImagen = '';

        // 2. Verificamos que la imagen sea válida y la subimos
        if ($archivoImagen->isValid() && ! $archivoImagen->hasMoved()) {
            $nombreImagen = $archivoImagen->getRandomName();
            $archivoImagen->move('img/platillos', $nombreImagen);
        }

        // Le damos prioridad a la nueva categoría si el dueño escribió algo en ese campo
        $categoria = $this->request->getPost('nueva_categoria');
        if (empty(trim((string)$categoria))) {
            $categoria = $this->request->getPost('categoria');
        }

        // 3. Preparamos los datos para la base de datos
        $datos = [
            'id_restaurante'  => $negocio['id_restaurante'], // 🌟 CAMBIO: Ahora se guarda en el local correcto
            'nombre_platillo' => $this->request->getPost('nombre_platillo'),
            'descripcion'     => $this->request->getPost('descripcion'),
            'categoria'       => $categoria, 
            'precio'          => $this->request->getPost('precio'),
            'imagen_url'      => $nombreImagen, 
            'disponible'      => 1
        ];

        // 4. Guardamos en la base de datos
        $modelo->insert($datos);

        // 5. Redirigimos a la lista de platillos
        return redirect()->to(base_url('dueno/platillos'))->with('success', '¡Platillo guardado con éxito!');
    }

    // Mostrar formulario de edición
    public function editar($id)
    {
        if (session('rol') !== 'dueno') return redirect()->to(base_url('login'));
        
        // 🌟 CAMBIO DINÁMICO
        $resModel = new RestauranteModel();
        $negocio = $resModel->where('id_dueno', session('usuario_id'))->first();
        if (!$negocio) return redirect()->to(base_url('login'));
        
        $modelo = new PlatilloModel();
        $data['platillo'] = $modelo->find($id);
        
        // Traemos las categorías existentes de SU restaurante para el select
        $data['categorias'] = $modelo->select('categoria')->where('id_restaurante', $negocio['id_restaurante'])->distinct()->findAll();
        
        if (!$data['platillo']) return redirect()->to(base_url('dueno/platillos'))->with('error', 'Platillo no encontrado.');
        
        return view('editar_platillo', $data);
    }

    // Procesar la actualización
    public function actualizar($id)
    {
        if (session('rol') !== 'dueno') return redirect()->to(base_url('login'));
        $modelo = new PlatilloModel();
        
        // Misma lógica para editar: verificamos si hay una categoría nueva
        $categoria = $this->request->getPost('nueva_categoria');
        if (empty(trim((string)$categoria))) {
            $categoria = $this->request->getPost('categoria');
        }

        $datos = [
            'nombre_platillo' => $this->request->getPost('nombre_platillo'), 
            'descripcion'     => $this->request->getPost('descripcion'), 
            'precio'          => $this->request->getPost('precio'),
            'categoria'       => $categoria 
        ];

        $archivoImagen = $this->request->getFile('imagen');
        if ($archivoImagen && $archivoImagen->isValid() && !$archivoImagen->hasMoved()) {
            $nombreImagen = $archivoImagen->getRandomName();
            $archivoImagen->move('img/platillos', $nombreImagen);
            $datos['imagen_url'] = $nombreImagen;
        }

        $modelo->update($id, $datos);
        return redirect()->to(base_url('dueno/platillos'))->with('success', '¡Platillo actualizado correctamente!');
    }

    public function eliminar($id)
    {
        if (session('rol') !== 'dueno') return redirect()->to(base_url('login'));
        $modelo = new PlatilloModel();
        $modelo->delete($id);
        return redirect()->back()->with('success', 'El platillo fue eliminado de tu menú.');
    }
}