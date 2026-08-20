<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RestoreInwhLogUnitCategory extends Migration
{
    public function up()
    {
        // Safe query to restore correct unit and category in inwh_log from the materials table
        $this->db->query("
            UPDATE inwh_log 
            JOIN materials ON materials.id = inwh_log.material_id
            SET 
                inwh_log.unit = materials.unit,
                inwh_log.category = materials.category
            WHERE 
                inwh_log.unit IN ('INSTOK', 'SCRAP')
                OR inwh_log.category IN ('METER', 'BATANG', 'PCS')
        ");
    }

    public function down()
    {
        // No down migration is needed as we are only fixing incorrect data
    }
}
