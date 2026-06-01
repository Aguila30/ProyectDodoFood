<?php

namespace App\Controllers;

use App\Models\PlatilloModel;

class Platillos extends BaseController
{
    // Mostrar lista de platillos del dueño
    public function index()
    {
        if (session('rol') !== 'dueno') return redirect()->to(base_url('login'));
        
        $modelo = new PlatilloModel();
        $data['platillos'] = $modelo->where('id_restaurante', 1)->findAll(); // Fijo al ID 1 temporalmente
        
        return view('dueno_platillos', $data);
    }

    // Función para mostrar el formulario
    public function crear()
    {
        if (session('rol') !== 'dueno') return redirect()->to(base_url('login'));
        $modelo = new PlatilloModel();
        $data['categorias'] = $modelo->select('categoria')->where('id_restaurante', 1)->distinct()->findAll();
        return view('nuevo_platillo', $data);
    }

    // Función para procesar y guardar los datos
    public function guardar()
    {
        if (session('rol') !== 'dueno') return redirect()->to(base_url('login'));
        $modelo = new PlatilloModel();
        
        // 1. Recibimos la imagen del formulario
        $archivoImagen = $this->request->getFile('imagen');
        $nombreImagen = '';

        // 2. Verificamos que la imagen sea válida y la subimos
        if ($archivoImagen->isValid() && ! $archivoImagen->hasMoved()) {
            // Le damos un nombre aleatorio para que no choquen los nombres (ej. taco1.jpg y taco1.png)
            $nombreImagen = $archivoImagen->getRandomName();
            
            // La movemos a la carpeta que creaste en el preparativo
            $archivoImagen->move('img/platillos', $nombreImagen);
        }

        // Le damos prioridad a la nueva categoría si el dueño escribió algo en ese campo
        $categoria = $this->request->getPost('nueva_categoria');
        if (empty(trim((string)$categoria))) {
            $categoria = $this->request->getPost('categoria');
        }

        // 3. Preparamos los datos para la base de datos
        $datos = [
            'id_restaurante'  => 1, // <- HARDCODEADO temporalmente (Taquería El Buen Pastor)
            'nombre_platillo' => $this->request->getPost('nombre_platillo'),
            'descripcion'     => $this->request->getPost('descripcion'),
            'categoria'       => $categoria, // Guardamos la categoría existente o nueva
            'precio'          => $this->request->getPost('precio'),
            'imagen_url'      => $nombreImagen, // Guardamos solo el nombre del archivo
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
        
        $modelo = new PlatilloModel();
        $data['platillo'] = $modelo->find($id);
        // Traemos las categorías existentes para mostrarlas en el select
        $data['categorias'] = $modelo->select('categoria')->where('id_restaurante', 1)->distinct()->findAll();
        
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
            'categoria'       => $categoria // Actualizamos la categoría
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