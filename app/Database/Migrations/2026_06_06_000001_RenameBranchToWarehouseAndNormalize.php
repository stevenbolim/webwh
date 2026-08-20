<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RenameBranchToWarehouseAndNormalize extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();

        // 1. Rename tables
        $db->query("RENAME TABLE branches TO warehouses");

        // 2. Rename columns and primary keys
        $db->query("ALTER TABLE warehouses CHANGE id id_warehouse INT(11) NOT NULL AUTO_INCREMENT");
        $db->query("ALTER TABLE warehouses CHANGE branch_name warehouse_name VARCHAR(100) NOT NULL");

        $db->query("ALTER TABLE users CHANGE id id_user INT(11) NOT NULL AUTO_INCREMENT");

        $db->query("ALTER TABLE materials CHANGE id id_material INT(11) NOT NULL AUTO_INCREMENT");
        $db->query("ALTER TABLE materials CHANGE branch_id id_warehouse INT(11) NULL");

        $db->query("ALTER TABLE inwh CHANGE id id_inwh INT(11) NOT NULL AUTO_INCREMENT");
        $db->query("ALTER TABLE inwh CHANGE material_id id_material INT(11) NOT NULL");
        $db->query("ALTER TABLE inwh CHANGE warehouse_asal id_warehouse_asal INT(11) NULL");

        $db->query("ALTER TABLE inwh_log CHANGE id id_inwh_log INT(11) NOT NULL AUTO_INCREMENT");
        $db->query("ALTER TABLE inwh_log CHANGE material_id id_material INT(11) NOT NULL");
        $db->query("ALTER TABLE inwh_log CHANGE warehouse_asal id_warehouse_asal INT(11) NULL");
        $db->query("ALTER TABLE inwh_log CHANGE branch_id id_warehouse INT(11) NULL");

        $db->query("ALTER TABLE distribution CHANGE id id_distribution INT(11) NOT NULL AUTO_INCREMENT");
        $db->query("ALTER TABLE distribution CHANGE material_id id_material INT(11) NOT NULL");
        $db->query("ALTER TABLE distribution CHANGE branch_id id_warehouse INT(11) NOT NULL");
        $db->query("ALTER TABLE distribution CHANGE source_branch_id id_source_warehouse INT(11) NULL");

        $db->query("ALTER TABLE material_catalog CHANGE id id_catalog INT(11) NOT NULL AUTO_INCREMENT");

        $db->query("ALTER TABLE material_requests CHANGE id id_material_request INT(11) NOT NULL AUTO_INCREMENT");
        $db->query("ALTER TABLE material_requests CHANGE material_id id_material INT(11) NOT NULL");
        $db->query("ALTER TABLE material_requests CHANGE requesting_branch_id id_requesting_warehouse INT(11) NOT NULL");
        $db->query("ALTER TABLE material_requests CHANGE target_branch_id id_target_warehouse INT(11) NOT NULL");

        $db->query("ALTER TABLE technician_requests CHANGE id id_technician_request INT(11) NOT NULL AUTO_INCREMENT");
        $db->query("ALTER TABLE technician_requests CHANGE material_id id_material INT(11) NOT NULL");
        $db->query("ALTER TABLE technician_requests CHANGE branch_id id_warehouse INT(11) NOT NULL");
        $db->query("ALTER TABLE technician_requests CHANGE destination_branch_id id_destination_warehouse INT(11) NULL");
        $db->query("ALTER TABLE technician_requests CHANGE technician_id id_technician INT(11) NOT NULL");

        $db->query("ALTER TABLE chats CHANGE id id_chat INT(11) NOT NULL AUTO_INCREMENT");
        $db->query("ALTER TABLE chats CHANGE sender_id id_sender INT(11) NOT NULL");
        $db->query("ALTER TABLE chats CHANGE receiver_id id_receiver INT(11) NOT NULL");

        $db->query("ALTER TABLE password_otps CHANGE id id_otp INT(11) NOT NULL AUTO_INCREMENT");

        $db->query("ALTER TABLE predictions CHANGE id id_prediction INT(11) NOT NULL AUTO_INCREMENT");
        $db->query("ALTER TABLE predictions CHANGE branch warehouse VARCHAR(100) NOT NULL");

        // 3. Drop redundant columns
        $db->query("ALTER TABLE inwh 
            DROP COLUMN qr_code, 
            DROP COLUMN material_name, 
            DROP COLUMN material_type, 
            DROP COLUMN unit, 
            DROP COLUMN year_of_manufacture, 
            DROP COLUMN length, 
            DROP COLUMN core_capacity, 
            DROP COLUMN photo, 
            DROP COLUMN category");

        $db->query("ALTER TABLE inwh_log 
            DROP COLUMN qr_code, 
            DROP COLUMN material_name, 
            DROP COLUMN material_type, 
            DROP COLUMN category, 
            DROP COLUMN unit, 
            DROP COLUMN year_of_manufacture, 
            DROP COLUMN length, 
            DROP COLUMN core_capacity, 
            DROP COLUMN photo");

        $db->query("ALTER TABLE distribution DROP COLUMN qr_code");
    }

    public function down()
    {
        // Not required for this one-way master migration
    }
}
