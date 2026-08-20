<?php

namespace App\Models;

use CodeIgniter\Model;

class InwhModel extends Model
{
    protected $table      = 'inwh';
    protected $primaryKey = 'id_inwh';

    protected $allowedFields = [
        'ticket_number',
        'id_material',
        'kendala_level',
        'kendala_text',
        'id_warehouse_asal',
        'created_at'
    ];

    protected $returnType = 'array';
    protected $useTimestamps = false;
}
