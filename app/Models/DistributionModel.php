<?php

namespace App\Models;

use CodeIgniter\Model;

class DistributionModel extends Model
{
    protected $table = 'distribution';
    protected $primaryKey = 'id_distribution';
    protected $allowedFields = [
        'ticket_number',
        'id_material',
        'id_warehouse',
        'id_source_warehouse',
        'status',
        'created_at',
        'updated_at',
        'biteship_order_id',
        'biteship_awb',
        'biteship_status',
        'courier_company',
        'courier_type',
        'biteship_price',
        'kendala_text',
    ];
}
