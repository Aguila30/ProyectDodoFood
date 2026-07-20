<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table      = 'usuarios';
    protected $primaryKey = 'id_usuario';

    // Campos que permitimos manipular
    protected $allowedFields = ['nombre', 'correo', 'password', 'telefono', 'rol', 'foto_perfil', 'mp_access_token', 'mp_public_key',
    'reset_token', 'reset_expires'];
}