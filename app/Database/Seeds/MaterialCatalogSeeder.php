<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MaterialCatalogSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'catalog_code'  => 'AC-OF-SM-1B',
                'material_name' => 'DC FO 1 Core Single mode',
                'material_type' => 'DC',
                'unit'          => 'METER',
                'core_capacity' => '1',
                'created_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'catalog_code'  => 'ODP-PB-8',
                'material_name' => 'ODP Core 8',
                'material_type' => 'ODP',
                'unit'          => 'PCS',
                'core_capacity' => '8',
                'created_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'catalog_code'  => 'ODP-PB-16',
                'material_name' => 'ODP Core 16',
                'material_type' => 'ODP',
                'unit'          => 'PCS',
                'core_capacity' => '16',
                'created_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'catalog_code'  => 'PU-S7.0-400NM',
                'material_name' => 'Tiang Besi 7 Meter',
                'material_type' => 'Tiang',
                'unit'          => 'BATANG',
                'core_capacity' => '0',
                'created_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'catalog_code'  => 'ODC-C-48',
                'material_name' => 'ODC Core 48',
                'material_type' => 'ODC',
                'unit'          => 'PCS',
                'core_capacity' => '48',
                'created_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'catalog_code'  => 'ODC-C-144',
                'material_name' => 'ODC Core 144',
                'material_type' => 'ODC',
                'unit'          => 'PCS',
                'core_capacity' => '144',
                'created_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'catalog_code'  => 'ODC-C-288',
                'material_name' => 'ODC Core 288',
                'material_type' => 'ODC',
                'unit'          => 'PCS',
                'core_capacity' => '288',
                'created_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'catalog_code'  => 'AC-OF-SM-12-SC',
                'material_name' => 'KU Core 12',
                'material_type' => 'KU',
                'unit'          => 'METER',
                'core_capacity' => '12',
                'created_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'catalog_code'  => 'AC-OF-SM-24-SC',
                'material_name' => 'KU Core 24',
                'material_type' => 'KU',
                'unit'          => 'METER',
                'core_capacity' => '24',
                'created_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'catalog_code'  => 'AC-OF-SM-48-SC',
                'material_name' => 'KU Core 48',
                'material_type' => 'KU',
                'unit'          => 'METER',
                'core_capacity' => '48',
                'created_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'catalog_code'  => 'AC-OF-SM-96-SC',
                'material_name' => 'KU Core 96',
                'material_type' => 'KU',
                'unit'          => 'METER',
                'core_capacity' => '96',
                'created_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'catalog_code'  => 'DC-OF-SM-12D',
                'material_name' => 'KD Core 12',
                'material_type' => 'KD',
                'unit'          => 'METER',
                'core_capacity' => '12',
                'created_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'catalog_code'  => 'DC-OF-SM-24D',
                'material_name' => 'KD Core 24',
                'material_type' => 'KD',
                'unit'          => 'METER',
                'core_capacity' => '24',
                'created_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'catalog_code'  => 'DC-OF-SM-48D',
                'material_name' => 'KD Core 48',
                'material_type' => 'KD',
                'unit'          => 'METER',
                'core_capacity' => '48',
                'created_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'catalog_code'  => 'DC-OF-SM-96D',
                'material_name' => 'KD Core 96',
                'material_type' => 'KD',
                'unit'          => 'METER',
                'core_capacity' => '96',
                'created_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'catalog_code'  => 'DC-OF-SM-144D',
                'material_name' => 'KD Core 144',
                'material_type' => 'KD',
                'unit'          => 'METER',
                'core_capacity' => '144',
                'created_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'catalog_code'  => 'DC-OF-SM-288D',
                'material_name' => 'KD Core 288',
                'material_type' => 'KD',
                'unit'          => 'METER',
                'core_capacity' => '288',
                'created_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'catalog_code'  => 'SC-OF-SM-24',
                'material_name' => 'Closure Core 24',
                'material_type' => 'Closure',
                'unit'          => 'PCS',
                'core_capacity' => '24',
                'created_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'catalog_code'  => 'SC-OF-SM-48',
                'material_name' => 'Closure Core 48',
                'material_type' => 'Closure',
                'unit'          => 'PCS',
                'core_capacity' => '48',
                'created_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'catalog_code'  => 'SC-OF-SM-288',
                'material_name' => 'Closure Core 288',
                'material_type' => 'Closure',
                'unit'          => 'PCS',
                'core_capacity' => '288',
                'created_at'    => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('material_catalog')->insertBatch($data);
    }
}
