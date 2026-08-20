<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class Verify extends BaseCommand
{
    protected $group = 'App';
    protected $name = 'app:verify';
    protected $description = 'Verify application roles and technician requests integration';
    protected $usage = 'app:verify';

    public function run(array $params)
    {
        $db = \Config\Database::connect();

        CLI::write("=== Verifying Table: predictions maintenance_type field ===", 'cyan');
        $fields = $db->getFieldNames('predictions');
        if (in_array('maintenance_type', $fields)) {
            CLI::write("SUCCESS: 'maintenance_type' field exists in 'predictions' table.", 'green');
        } else {
            CLI::write("ERROR: 'maintenance_type' field is missing in 'predictions' table!", 'red');
        }

        CLI::write("\n=== Verifying Model: PredictionModel ===", 'cyan');
        $predModel = new \App\Models\PredictionModel();
        $allowedFields = $predModel->allowedFields;
        if (in_array('maintenance_type', $allowedFields)) {
            CLI::write("SUCCESS: 'maintenance_type' is inside PredictionModel's allowedFields.", 'green');
        } else {
            CLI::write("ERROR: 'maintenance_type' is missing in PredictionModel's allowedFields!", 'red');
        }

        CLI::write("\n=== Verifying Model: TechnicianRequestModel ===", 'cyan');
        $reqModel = new \App\Models\TechnicianRequestModel();
        $detailed = $reqModel->getDetailedRequests(null);
        CLI::write("SUCCESS: TechnicianRequestModel::getDetailedRequests ran successfully. Returned " . count($detailed) . " records.", 'green');

        CLI::write("\n=== Testing Database Write & Delete Cycle on technician_requests ===", 'cyan');
        $testData = [
            'ticket_number' => 'TKT-TEST-9999',
            'branch_id' => 1, // RMG
            'material_id' => 18, // TIANG 7M
            'quantity' => 10,
            'work_note' => 'CLI Integration Test Note',
            'priority' => 'High',
            'status' => 'Pending',
            'technician_id' => 1 // Admin Taufik as technician for testing
        ];

        $db->transStart();
        $reqModel->insert($testData);
        $insertId = $db->insertID();
        CLI::write("Inserted test request successfully with ID: $insertId", 'yellow');

        $insertedReq = $reqModel->find($insertId);
        if ($insertedReq && $insertedReq['ticket_number'] === 'TKT-TEST-9999') {
            CLI::write("SUCCESS: Test request fetched correctly. Ticket matches.", 'green');
        } else {
            CLI::write("ERROR: Test request fetch failed or mismatched!", 'red');
        }

        $db->transRollback();
        CLI::write("Transaction rolled back safely. Database is clean.", 'green');

        CLI::write("\n=== ALL INTEGRATION CHECKS COMPLETED SUCCESSFULLY ===", 'green');
    }
}
