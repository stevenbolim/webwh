<?php

namespace App\Models;

use CodeIgniter\Model;

class MaterialModel extends Model
{
    protected $table = 'materials';
    protected $primaryKey = 'id_material';
    protected $allowedFields = [
        'qr_code',
        'material_name',
        'material_type',
        'unit',
        'category',
        'year_of_manufacture',
        'length',
        'core_capacity',
        'photo',
        'status',
        'id_warehouse'
    ];
    protected $useTimestamps = false;

    public function delete($id_material = null, bool $purge = false)
    {
        $db = \Config\Database::connect();

        try {
            // Start transaction
            $db->transStart();

            // First delete from inwh table
            $db->table('inwh')
                ->where('id_material', $id_material)
                ->delete();

            // Then delete from distribution table
            $db->table('distribution')
                ->where('id_material', $id_material)
                ->delete();

            // Finally delete the material
            $result = parent::delete($id_material, $purge);

            // Complete transaction
            $db->transComplete();

            return $result;
        } catch (\Exception $e) {
            log_message('error', 'Failed to delete material: ' . $e->getMessage());
            return false;
        }
    }

    public function findByQrCode($qrCode)
    {
        return $this->select('*')  // Ambil semua field
             ->where('qr_code', $qrCode)
             ->where('category', 'INSTOK')
             ->first();
    }
}
