<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class DropUniqueTicketNumber extends Migration
{
    public function up()
    {
        // Suppress errors in case the index does not exist or has a different name
        try {
            $this->db->query("ALTER TABLE technician_requests DROP INDEX ticket_number");
        } catch (\Throwable $e) {
            // Index might not exist or be named differently, try to drop it if it exists
        }
    }

    public function down()
    {
        try {
            $this->db->query("ALTER TABLE technician_requests ADD UNIQUE (ticket_number)");
        } catch (\Throwable $e) {
        }
    }
}
