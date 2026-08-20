<?php

namespace App\Models;

use CodeIgniter\Model;

class MaterialCatalogModel extends Model
{
    protected $table      = 'material_catalog';
    protected $primaryKey = 'id_catalog';

    protected $allowedFields = [
        'catalog_code',
        'material_name',
        'material_type',
        'unit',
        'core_capacity',
        'photo',
        'created_at'
    ];

    protected $returnType = 'array';
    protected $useTimestamps = false;
}
