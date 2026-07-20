<?php

namespace App\Models;

use CodeIgniter\Model;

class RestauranteModel extends Model
{
    protected $table      = 'restaurantes';
    protected $primaryKey = 'id_restaurante';

    // Los campos que permitiremos que el sistema lea o modifique
    protected $allowedFields = ['id_dueno', 'nombre_negocio', 'descripcion', 'direccion', 'estatus', 'imagen_url', 'hora_apertura', 'hora_cierre',
    'latitud', 'longitud'];
}