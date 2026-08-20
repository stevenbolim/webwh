<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddStatusToDistributionTable extends Migration
{
    public function up()
    {
        $this->forge->addColumn('distribution', [
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['Disetujui', 'Ditolak'],
                'default' => 'Disetujui',
                'null' => false,
                'after' => 'ticket_number',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('distribution', 'status');
    }
}
