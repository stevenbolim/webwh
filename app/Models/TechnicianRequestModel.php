<?php

namespace App\Models;

use CodeIgniter\Model;

class TechnicianRequestModel extends Model
{
    protected $table = 'technician_requests';
    protected $primaryKey = 'id_technician_request';
    protected $allowedFields = [
        'ticket_number',
        'id_warehouse',
        'id_destination_warehouse',
        'id_material',
        'inet_tel',
        'work_note',
        'priority',
        'status',
        'id_technician',
        'work_type'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Get request details with join parameters
     */
    public function getDetailedRequests($id_technician = null)
    {
        $builder = $this->builder();
        $builder->select('technician_requests.*, 
            materials.material_name, materials.material_type, materials.unit, materials.qr_code, materials.photo,
            materials.year_of_manufacture, materials.length, materials.core_capacity,
            warehouses.warehouse_name,
            dest_warehouses.warehouse_name as destination_warehouse_name,
            users.username as technician_name');
        $builder->join('materials', 'materials.id_material = technician_requests.id_material', 'left')
                ->join('warehouses', 'warehouses.id_warehouse = technician_requests.id_warehouse', 'left')
                ->join('warehouses AS dest_warehouses', 'dest_warehouses.id_warehouse = technician_requests.id_destination_warehouse', 'left')
                ->join('users', 'users.id_user = technician_requests.id_technician', 'left');

        if ($id_technician !== null) {
            $builder->where('technician_requests.id_technician', $id_technician);
        }

        return $builder->orderBy('technician_requests.created_at', 'DESC')->get()->getResultArray();
    }

    public function getDetailedRequestById($id_technician_request)
    {
        $builder = $this->builder();
        $builder->select('technician_requests.*, 
            materials.material_name, materials.material_type, materials.unit, materials.qr_code, materials.photo,
            materials.year_of_manufacture, materials.length, materials.core_capacity,
            warehouses.warehouse_name,
            dest_warehouses.warehouse_name as destination_warehouse_name,
            users.username as technician_name, users.phone as technician_phone, users.email as technician_email');
        $builder->join('materials', 'materials.id_material = technician_requests.id_material', 'left')
                ->join('warehouses', 'warehouses.id_warehouse = technician_requests.id_warehouse', 'left')
                ->join('warehouses AS dest_warehouses', 'dest_warehouses.id_warehouse = technician_requests.id_destination_warehouse', 'left')
                ->join('users', 'users.id_user = technician_requests.id_technician', 'left');
        return $builder->where('technician_requests.id_technician_request', $id_technician_request)->get()->getRowArray();
    }
}
