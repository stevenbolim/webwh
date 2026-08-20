<?php

namespace App\Controllers;

class DashboardController extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        try {
            $warehouses = $db->table('warehouses')
                ->select('id_warehouse, warehouse_name')
                ->orderBy('warehouse_name')
                ->get()
                ->getResultArray();

            // INUSE per warehouse
            $inuseByBranch = $db->table('materials')
                ->select('id_warehouse, COUNT(DISTINCT id_material) as inuse_count')
                ->where('status', 'USED')
                ->groupBy('id_warehouse')
                ->get()
                ->getResultArray();

            $inuseMap = [];
            foreach ($inuseByBranch as $row) {
                if ($row['id_warehouse'] !== null) {
                    $inuseMap[(int)$row['id_warehouse']] = (int)$row['inuse_count'];
                }
            }

            // STOCK per warehouse
            $stockByBranch = $db->table('materials')
                ->select('id_warehouse, COUNT(DISTINCT id_material) as stock_count')
                ->where('status !=', 'USED')
                ->groupBy('id_warehouse')
                ->get()
                ->getResultArray();

            $stockMap = [];
            foreach ($stockByBranch as $row) {
                if ($row['id_warehouse'] !== null) {
                    $stockMap[(int)$row['id_warehouse']] = (int)$row['stock_count'];
                }
            }

            $warehouseStats = [];
            foreach ($warehouses as $w) {
                $bid = (int)$w['id_warehouse'];
                $warehouseStats[] = [
                    'branch_id' => $bid,
                    'branch_name' => $w['warehouse_name'],
                    'stock_count' => $stockMap[$bid] ?? 0,
                    'inuse_count' => $inuseMap[$bid] ?? 0,
                ];
            }

            return view('dashboard', [
                'warehouseStats' => $warehouseStats,
                'prediction' => [
                    'total_instok' => 100,
                    'target_distribution' => 65,
                    'prediction' => [
                        ['month' => 'January', 'probability' => 0.8, 'predicted_amount' => 50, 'confidence_score' => 75],
                    ]
                ]
            ]);
        } catch (\Exception $e) {
            log_message('error', 'DashboardController error: ' . $e->getMessage());
            return view('dashboard', [
                'warehouseStats' => [],
                'prediction' => [
                    'total_instok' => 0,
                    'target_distribution' => 0,
                    'prediction' => []
                ]
            ]);
        }
    }
}