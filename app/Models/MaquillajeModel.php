<?php

namespace App\Models;

use CodeIgniter\Model;

class MaquillajeModel extends Model
{
    protected $table = 'maquillaje';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nombre', 'categoria', 'precio', 'descripcion', 'imagen'];
}
