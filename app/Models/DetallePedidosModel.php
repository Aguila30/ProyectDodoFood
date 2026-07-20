<?php

namespace App\Models;

use CodeIgniter\Model;

class PedidoModel extends Model
{
    // 1. Le decimos el nombre exacto de la tabla en MySQL
    protected $table      = 'detalle_pedidos'; 

    // 2. Definimos cuál es la llave primaria
    protected $primaryKey = 'id_detalle';

    // 3. IMPORTANTÍSIMO: Listamos los campos que el sistema tiene permiso de llenar.
    // Si olvidas uno aquí, CodeIgniter lo ignorará al intentar guardar.
    protected $allowedFields = [
        'id_pedido',
        'id_platillo',
        'cantidad',
        'precio_unitario'
    ];

    // 4. Indicamos que use las etiquetas de tiempo automáticas si las tenemos
    protected $useTimestamps = false; 
}