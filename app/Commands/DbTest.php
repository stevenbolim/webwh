<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class DbTest extends BaseCommand
{
    /**
     * The Command's Group
     *
     * @var string
     */
    protected $group = 'App';

    protected $name = 'app:dbtest';
    protected $description = 'Inspect database materials';
    protected $usage = 'app:dbtest';

    public function run(array $params)
    {
        $db = \Config\Database::connect();
        
        // Update password for Steven and stevenaditya
        $newHash = password_hash('password123', PASSWORD_DEFAULT);
        $db->table('users')->where('username', 'Steven')->update(['password' => $newHash]);
        $db->table('users')->where('username', 'stevenaditya')->update(['password' => $newHash]);
        CLI::write("Updated passwords successfully!");

        // 000. Materials with NULL id_warehouse
        CLI::write("\n=== Materials with NULL id_warehouse (Central Warehouse) ===");
        $nullBranchMats = $db->table('materials')
            ->where('id_warehouse', null)
            ->get()
            ->getResultArray();
        if (empty($nullBranchMats)) {
            CLI::write("No central materials found.");
        } else {
            foreach ($nullBranchMats as $m) {
                CLI::write("ID: {$m['id_material']} | Name: {$m['material_name']} | Type: {$m['material_type']} | Category: {$m['category']} | Status: {$m['status']}");
            }
        }

        // 00. Users list
        CLI::write("=== Users in DB ===");
        $users = $db->table('users')->get()->getResultArray();
        foreach ($users as $u) {
            CLI::write("ID: {$u['id']} | Username: {$u['username']} | Role: {$u['role']} | Email: {$u['email']}");
        }

        // 0. Warehouses list
        CLI::write("=== Warehouses in DB ===");
        $warehouses = $db->table('warehouses')->orderBy('id_warehouse', 'ASC')->get()->getResultArray();
        foreach ($warehouses as $br) {
            CLI::write("ID: {$br['id_warehouse']} | Name: {$br['warehouse_name']}");
        }

        // 1. Grouped counts
        CLI::write("=== Material counts grouped by Category, Status ===");
        $counts = $db->table('materials')
            ->select('category, status, COUNT(*) as qty')
            ->groupBy('category, status')
            ->get()
            ->getResultArray();
        foreach ($counts as $c) {
            CLI::write("Category: {$c['category']} | Status: {$c['status']} | Count: {$c['qty']}");
        }

        // 2. SCRAP items
        CLI::write("\n=== SCRAP materials details ===");
        $scrap = $db->table('materials')
            ->select('materials.*, warehouses.warehouse_name')
            ->join('warehouses', 'warehouses.id_warehouse = materials.id_warehouse', 'left')
            ->where('materials.category', 'SCRAP')
            ->get()
            ->getResultArray();

        if (empty($scrap)) {
            CLI::write("No SCRAP materials found.");
        } else {
            foreach ($scrap as $s) {
                CLI::write("ID: {$s['id_material']} | Name: {$s['material_name']} | Type: {$s['material_type']} | Warehouse: {$s['warehouse_name']} (ID: {$s['id_warehouse']}) | Status: {$s['status']}");
            }
        }

        // 3. Pivot Query test
        CLI::write("\n=== Pivot Query Raw Results ===");
        $pivotQuery = $db->query("
            SELECT 
                b.warehouse_name,
                UPPER(m.material_type) as material_type,
                CASE
                    WHEN m.status = 'PENDING' THEN 'INWH'
                    WHEN m.status = 'AVAILABLE' AND m.category = 'INSTOK' THEN 'INSTOK'
                    WHEN m.category = 'SCRAP' THEN 'SCRAP'
                    WHEN m.status = 'USED' THEN 'INUSE'
                    ELSE 'OTHER'
                END as display_status,
                COUNT(m.id_material) as qty
            FROM warehouses b
            LEFT JOIN materials m ON m.id_warehouse = b.id_warehouse
            GROUP BY b.id_warehouse, b.warehouse_name, material_type, display_status
        ")->getResultArray();

        foreach ($pivotQuery as $row) {
            CLI::write("Warehouse: {$row['warehouse_name']} | Type: {$row['material_type']} | Status: {$row['display_status']} | Qty: {$row['qty']}");
        }
    }
}
