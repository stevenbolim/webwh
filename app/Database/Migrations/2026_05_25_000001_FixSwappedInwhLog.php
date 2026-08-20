<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class FixSwappedInwhLog extends Migration
{
    public function up()
    {
        // Safe query to swap category and unit for mismatched rows
        $this->db->query("
            UPDATE inwh_log 
            SET 
                category = CASE 
                    WHEN unit IN ('INSTOK', 'SCRAP') THEN unit
                    ELSE category
                END,
                unit = CASE 
                    WHEN category IN ('METER', 'BATANG', 'PCS') THEN category
                    ELSE unit
                END
            WHERE 
                unit IN ('INSTOK', 'SCRAP') 
                OR category IN ('METER', 'BATANG', 'PCS')
        ");
    }

    public function down()
    {
        // No down migration is needed as we are only fixing incorrect data
    }
}
