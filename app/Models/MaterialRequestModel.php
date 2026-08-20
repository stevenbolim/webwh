<?php

namespace App\Models;

use CodeIgniter\Model;

class MaterialRequestModel extends Model
{
    protected $table      = 'material_requests';
    protected $primaryKey = 'id_material_request';

    protected $allowedFields = [
        'id_material',
        'id_requesting_warehouse',
        'id_target_warehouse',
        'status',
        'note',
        'priority'
    ];

    protected $returnType = 'array';
    protected $useTimestamps = false;
}
