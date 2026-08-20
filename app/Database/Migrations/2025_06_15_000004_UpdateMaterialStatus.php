<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdateMaterialStatus extends Migration
{
    public function up()
    {
        // Update specific material to SCRAP status
        $this->db->query("UPDATE materials SET status = 'SCRAP' WHERE qr_code = 'M1G6E9N21R'");
    }

    public function down()
    {
        // Revert back to INSTOK
        $this->db->query("UPDATE materials SET status = 'INSTOK' WHERE qr_code = 'M1G6E9N21R'");
    }
}
