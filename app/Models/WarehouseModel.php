<?php

namespace App\Models;

use CodeIgniter\Model;

class WarehouseModel extends Model
{
    protected $table      = 'warehouses';
    protected $primaryKey = 'id_warehouse';

    protected $allowedFields = [
        'warehouse_name',
        'address',
        'google_maps_link',
        'latitude',
        'longitude',
        'created_at'
    ];

    protected $returnType = 'array';
    protected $useTimestamps = false;
}