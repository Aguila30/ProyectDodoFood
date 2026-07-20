<?php

namespace App\Models;

use CodeIgniter\Model;

class PlatilloModel extends Model
{
    protected $table      = 'platillos';
    protected $primaryKey = 'id_platillo';

    // Los campos que el dueño del restaurante puede llenar
    protected $allowedFields = ['id_restaurante', 'nombre_platillo', 'descripcion', 'categoria','precio', 'imagen_url', 'disponible'];
}