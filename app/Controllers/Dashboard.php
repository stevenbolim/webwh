<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        try {
            $materials = []; // Not used in new UI? We will just keep it empty to save memory if not needed.

            // Pivot query
            $pivotQuery = $db->query("
                SELECT 
                    w.warehouse_name,
                    UPPER(m.material_type) as material_type,
                    CASE
                        WHEN m.status = 'PENDING' THEN 'INWH'
                        WHEN m.status = 'AVAILABLE' AND m.category = 'INSTOK' THEN 'INSTOK'
                        WHEN m.category = 'SCRAP' THEN 'SCRAP'
                        WHEN m.status = 'USED' THEN 'INUSE'
                        ELSE 'OTHER'
                    END as display_status,
                    COUNT(m.id_material) as qty,
                    SUM(COALESCE(m.length, 0)) as total_measure
                FROM warehouses w
                LEFT JOIN materials m ON m.id_warehouse = w.id_warehouse
                GROUP BY w.id_warehouse, w.warehouse_name, material_type, display_status
            ");
            
            $pivotData = $pivotQuery->getResultArray();

            $statuses = ['INWH', 'INSTOK', 'SCRAP', 'INUSE'];
            $materialTypesList = ['KU', 'KD', 'DC', 'ODP', 'ODC', 'TIANG', 'CLOSURE'];
            
            $allBranches = $db->table('warehouses')->orderBy('id_warehouse', 'ASC')->get()->getResultArray();
            $pivot = [];
            $pivotSummary = [];
            
            foreach ($allBranches as $br) {
                $bname = $br['warehouse_name'];
                $pivot[$bname] = [];
                foreach ($statuses as $s) {
                    foreach ($materialTypesList as $mt) {
                        $pivot[$bname][$s][$mt] = 0;
                    }
                }
                
                $pivotSummary[$bname] = [
                    'INWH' => ['qty' => 0, 'measure' => 0],
                    'INSTOK' => ['qty' => 0, 'measure' => 0],
                    'INUSE' => ['qty' => 0, 'measure' => 0],
                    'SCRAP' => ['qty' => 0, 'measure' => 0],
                ];
            }

            foreach ($pivotData as $row) {
                $bname = $row['warehouse_name'];
                $s = $row['display_status'];
                $mt = strtoupper($row['material_type'] ?? '');
                
                if (isset($pivot[$bname][$s][$mt])) {
                    $pivot[$bname][$s][$mt] += $row['qty'];
                }
                
                if (isset($pivotSummary[$bname]) && isset($pivotSummary[$bname][$s])) {
                    $pivotSummary[$bname][$s]['qty'] += (int)$row['qty'];
                    $pivotSummary[$bname][$s]['measure'] += (float)$row['total_measure'];
                }
            }

            // Prepare chart data
            $materialTypes = [];
            $materialData = [];
            $categoryLabels = [];
            $categoryData = [];
            $distributionByBranch = [];
            $monthlyStats = [];
            $trend = [];
            $forecast = [];

            // We skip materials iteration since we don't have $materials, we can use pivotData to populate charts if needed
            $chartQuery = $db->query("
                SELECT 
                    material_type, 
                    category, 
                    COUNT(id_material) as qty 
                FROM materials 
                GROUP BY material_type, category
            ")->getResultArray();

            foreach ($chartQuery as $row) {
                if ($row['material_type']) {
                    if (!isset($materialTypes[$row['material_type']])) {
                        $materialTypes[$row['material_type']] = 0;
                    }
                    $materialTypes[$row['material_type']] += $row['qty'];
                }
                
                $category = $row['category'] ?: $row['material_type'];
                if ($category) {
                    if (!isset($categoryLabels[$category])) {
                        $categoryLabels[$category] = 0;
                    }
                    $categoryLabels[$category] += $row['qty'];
                }
            }

            // Convert to arrays for charts
            $materialLabels = array_keys($materialTypes);
            $materialData = array_values($materialTypes);
            $categoryData = array_values($categoryLabels);
            $categoryLabels = array_keys($categoryLabels);

            // Query actual distribution statistics grouped by warehouse and status
            $distributionByBranch = $db->query("
                SELECT 
                    w.warehouse_name,
                    w.warehouse_name as branch_name,
                    COUNT(CASE WHEN LOWER(d.status) IN ('approved', 'received', 'disetujui') THEN 1 END) as approved,
                    COUNT(CASE WHEN LOWER(d.status) = 'pending' THEN 1 END) as pending,
                    COUNT(CASE WHEN LOWER(d.status) IN ('rejected', 'ditolak') THEN 1 END) as rejected
                FROM warehouses w
                LEFT JOIN distribution d ON d.id_warehouse = w.id_warehouse
                GROUP BY w.id_warehouse, w.warehouse_name
                ORDER BY w.warehouse_name ASC
            ")->getResultArray();

            // Query actual monthly distribution statistics
            $monthlyStats = $db->query("
                SELECT 
                    DATE_FORMAT(created_at, '%b %Y') as month,
                    COUNT(id_distribution) as approved
                FROM distribution
                WHERE LOWER(status) IN ('approved', 'received', 'disetujui')
                GROUP BY DATE_FORMAT(created_at, '%Y-%m'), DATE_FORMAT(created_at, '%b %Y')
                ORDER BY MIN(created_at) ASC
            ")->getResultArray();

            if (empty($monthlyStats)) {
                $monthlyStats = [
                    ['month' => 'Jan', 'approved' => 0],
                    ['month' => 'Feb', 'approved' => 0],
                    ['month' => 'Mar', 'approved' => 0]
                ];
            }

            $trend = array_column($monthlyStats, 'approved');
            
            // Calculate SMA (n=3) forecast and Absolute Error ($errors) continuously
            $forecast = [];
            $errors = [];
            $n = 3;
            for ($i = 0; $i < count($trend); $i++) {
                if ($i == 0) {
                    $forecastVal = $trend[$i];
                } else {
                    $useN = min($i, $n);
                    $slice = array_slice($trend, $i - $useN, $useN);
                    $avg = array_sum($slice) / $useN;
                    $forecastVal = round($avg, 2);
                }
                $forecast[] = $forecastVal;
                $errors[] = round(abs($trend[$i] - $forecastVal), 2);
            }

            // Calculate KU/KD Summary
            $kuKdList = [
                ['type' => 'KU', 'capacity' => '12', 'label' => 'KU Core 12'],
                ['type' => 'KU', 'capacity' => '24', 'label' => 'KU Core 24'],
                ['type' => 'KU', 'capacity' => '48', 'label' => 'KU Core 48'],
                ['type' => 'KU', 'capacity' => '96', 'label' => 'KU Core 96'],
                ['type' => 'KD', 'capacity' => '12', 'label' => 'KD Core 12'],
                ['type' => 'KD', 'capacity' => '24', 'label' => 'KD Core 24'],
                ['type' => 'KD', 'capacity' => '48', 'label' => 'KD Core 48'],
                ['type' => 'KD', 'capacity' => '96', 'label' => 'KD Core 96'],
                ['type' => 'KD', 'capacity' => '144', 'label' => 'KD Core 144'],
                ['type' => 'KD', 'capacity' => '288', 'label' => 'KD Core 288'],
            ];

            $kuKdQuery = $db->query("
                SELECT 
                    UPPER(m.material_type) as material_type,
                    m.core_capacity,
                    CASE
                        WHEN m.status = 'PENDING' THEN 'INWH'
                        WHEN m.status = 'AVAILABLE' AND m.category = 'INSTOK' THEN 'INSTOK'
                        WHEN m.category = 'SCRAP' THEN 'SCRAP'
                        WHEN m.status = 'USED' THEN 'INUSE'
                        ELSE 'OTHER'
                    END as display_status,
                    SUM(COALESCE(m.length, 0)) as total_length,
                    COUNT(m.id_material) as total_count
                FROM materials m
                WHERE UPPER(m.material_type) IN ('KU', 'KD')
                GROUP BY material_type, m.core_capacity, display_status
            ")->getResultArray();

            $kuKdData = [];
            $kuKdCount = [];
            foreach ($kuKdList as $item) {
                $label = $item['label'];
                $kuKdData[$label] = [
                    'INWH' => 0,
                    'INSTOK' => 0,
                    'INUSE' => 0,
                    'SCRAP' => 0,
                ];
                $kuKdCount[$label] = [
                    'INWH' => 0,
                    'INSTOK' => 0,
                    'INUSE' => 0,
                    'SCRAP' => 0,
                ];
            }

            foreach ($kuKdQuery as $row) {
                $type = $row['material_type'];
                $cap = (int)$row['core_capacity'];
                $status = $row['display_status'];
                $lenVal = (float)$row['total_length'];
                $cntVal = (int)$row['total_count'];
                
                $label = $type . ' Core ' . $cap;
                if (isset($kuKdData[$label]) && isset($kuKdData[$label][$status])) {
                    $kuKdData[$label][$status] = $lenVal;
                    $kuKdCount[$label][$status] = $cntVal;
                }
            }

            // Calculate capacity percentages for each warehouse
            $warehousesCapacity = $db->query("
                SELECT w.id_warehouse, w.warehouse_name, w.max_capacity, COUNT(m.id_material) as current_qty,
                       ROUND((COUNT(m.id_material) / w.max_capacity) * 100, 1) as percentage
                FROM warehouses w
                LEFT JOIN materials m ON m.id_warehouse = w.id_warehouse AND m.category = 'INSTOK'
                GROUP BY w.id_warehouse, w.warehouse_name, w.max_capacity
            ")->getResultArray();

            return view('dashboard', [
                'materials' => $materials,
                'materialTypes' => $materialLabels,
                'materialData' => $materialData,
                'categoryLabels' => $categoryLabels,
                'categoryData' => $categoryData,
                'distributionByBranch' => $distributionByBranch,
                'pivot' => $pivot,
                'pivotSummary' => $pivotSummary,
                'statuses' => $statuses,
                'materialTypesList' => $materialTypesList,
                'monthlyStats' => $monthlyStats,
                'trend' => $trend,
                'forecast' => $forecast,
                'errors' => $errors,
                'kuKdData' => $kuKdData,
                'kuKdCount' => $kuKdCount,
                'warehousesCapacity' => $warehousesCapacity,
                'prediction' => ['total_instok' => 0, 'target_distribution' => 0, 'prediction' => []],
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Dashboard error: ' . $e->getMessage());
            return view('dashboard', [
                'materials' => [],
                'materialTypes' => [],
                'materialData' => [],
                'categoryLabels' => [],
                'categoryData' => [],
                'distributionByBranch' => [],
                'pivot' => [],
                'pivotSummary' => [],
                'statuses' => [],
                'materialTypesList' => [],
                'monthlyStats' => [],
                'trend' => [],
                'forecast' => [],
                'kuKdData' => [],
                'kuKdCount' => [],
                'warehousesCapacity' => [],
                'prediction' => [
                    'total_instok' => 0,
                    'target_distribution' => 0,
                    'prediction' => []
                ]
            ]);
        }
    }

    public function pivotDetails()
    {
        try {
            $branchName = $this->request->getGet('branch_name');
            $status = $this->request->getGet('status');
            $type = $this->request->getGet('type');

            if (!$branchName || !$status || !$type) {
                return $this->response->setJSON([]);
            }

            $db = \Config\Database::connect();
            $builder = $db->table('materials')
                ->select('materials.*, warehouses.warehouse_name, technician_requests.work_type as request_work_type')
                ->join('warehouses', 'warehouses.id_warehouse = materials.id_warehouse', 'left')
                ->join('technician_requests', 'technician_requests.id_material = materials.id_material', 'left')
                ->where('warehouses.warehouse_name', $branchName)
                ->where('UPPER(materials.material_type)', strtoupper($type));

            if ($status === 'INWH') {
                $builder->where('materials.status', 'PENDING');
            } elseif ($status === 'INSTOK') {
                $builder->where('materials.status', 'AVAILABLE')
                        ->where('materials.category', 'INSTOK');
            } elseif ($status === 'SCRAP') {
                $builder->where('materials.category', 'SCRAP')
                        ->where('materials.status !=', 'USED')
                        ->where('materials.status !=', 'PENDING');
            } elseif ($status === 'INUSE') {
                $builder->where('materials.status', 'USED');
                $workType = $this->request->getGet('work_type');
                if ($workType && in_array($workType, ['Rutin', 'Insidental'])) {
                    $builder->where('technician_requests.work_type', $workType);
                }
            } else {
                return $this->response->setJSON([]);
            }

            $results = $builder->get()->getResultArray();
            
            foreach ($results as &$r) {
                $r['photo_url'] = !empty($r['photo']) ? '/uploads/' . $r['photo'] : null;
                $len = $r['length'] !== null ? floatval($r['length']) : 0.0;
                $r['measure'] = (fmod($len, 1) == 0) ? intval($len) : $len;
                $r['year_of_manufacture'] = ($r['year_of_manufacture'] === '0000' || empty($r['year_of_manufacture'])) ? '-' : $r['year_of_manufacture'];
                $r['core_capacity'] = ($r['core_capacity'] === '0' || empty($r['core_capacity'])) ? '-' : $r['core_capacity'];
            }

            return $this->response->setJSON($results);
        } catch (\Exception $e) {
            log_message('error', 'Pivot Details Error: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
        }
    }

    public function notifications()
    {
        try {
            $db = \Config\Database::connect();
            $role = session()->get('role');
            $warehouseId = $this->getUserWarehouseId();

            $notifications = [];

            // 1. Pending Incoming Distributions (INWH) (Available for manager, admin, staff)
            if ($role !== 'teknisi') {
                $inwhQuery = $db->table('inwh')
                    ->select('inwh.id_inwh, materials.material_name, materials.qr_code, inwh.created_at')
                    ->join('materials', 'materials.id_material = inwh.id_material', 'left')
                    ->where('materials.status', 'PENDING');
                if ($warehouseId !== null) {
                    $inwhQuery->where('materials.id_warehouse', $warehouseId);
                }
                $pendingInwhs = $inwhQuery->orderBy('inwh.created_at', 'DESC')->limit(10)->get()->getResultArray();
                
                foreach ($pendingInwhs as $inwh) {
                    $notifications[] = [
                        'key' => 'inwh_' . $inwh['id_inwh'],
                        'type' => 'inwh',
                        'title' => 'Barang Masuk Baru (INWH)',
                        'text' => ($inwh['material_name'] ?? 'Material') . ' (' . ($inwh['qr_code'] ?? '-') . ') butuh klasifikasi.',
                        'url' => '/inwh',
                        'icon' => 'bi-inboxes-fill',
                        'color' => 'text-warning',
                        'time' => $inwh['created_at']
                    ];
                }
            }

            // 2. Distributions pending approval (Available for manager, admin, staff)
            if ($role === 'admin' || $role === 'manager' || $role === 'staff') {
                $distQuery = $db->table('distribution')
                    ->select('distribution.id_distribution, materials.material_name, warehouses.warehouse_name, distribution.created_at')
                    ->join('materials', 'materials.id_material = distribution.id_material', 'left')
                    ->join('warehouses', 'warehouses.id_warehouse = distribution.id_warehouse', 'left')
                    ->where('distribution.status', 'Pending');
                if ($role === 'staff' && $warehouseId !== null) {
                    $distQuery->where('distribution.id_warehouse', $warehouseId);
                }
                $pendingDists = $distQuery->orderBy('distribution.created_at', 'DESC')->limit(10)->get()->getResultArray();
                
                foreach ($pendingDists as $dist) {
                    $notifications[] = [
                        'key' => 'dist_' . $dist['id_distribution'],
                        'type' => 'pending_distribution',
                        'title' => 'Persetujuan Distribusi',
                        'text' => 'Distribusi ' . ($dist['material_name'] ?? 'Material') . ' ke ' . ($dist['warehouse_name'] ?? 'Gudang') . ' butuh persetujuan.',
                        'url' => '/distribution',
                        'icon' => 'bi-clock-history',
                        'color' => 'text-warning',
                        'time' => $dist['created_at']
                    ];
                }
            }

            // 3. Warehouse-to-Warehouse Material Requests (Available for manager, admin, staff)
            if ($role !== 'teknisi') {
                $reqQuery = $db->table('material_requests')
                    ->select('material_requests.id_material_request, material_requests.status, material_requests.updated_at, material_requests.created_at, materials.material_name, 
                              requesting.warehouse_name as requesting_branch, owning.warehouse_name as owning_branch,
                              material_requests.id_requesting_warehouse, materials.id_warehouse as owning_branch_id')
                    ->join('materials', 'materials.id_material = material_requests.id_material', 'left')
                    ->join('warehouses as requesting', 'requesting.id_warehouse = material_requests.id_requesting_warehouse', 'left')
                    ->join('warehouses as owning', 'owning.id_warehouse = materials.id_warehouse', 'left');
                
                if ($role === 'staff' && $warehouseId !== null) {
                    $reqQuery->groupStart()
                             ->where('material_requests.id_requesting_warehouse', $warehouseId)
                             ->orWhere('materials.id_warehouse', $warehouseId)
                             ->groupEnd();
                }
                
                $mReqs = $reqQuery->orderBy('material_requests.created_at', 'DESC')->limit(15)->get()->getResultArray();
                foreach ($mReqs as $req) {
                    $status = $req['status'];
                    $isRequestor = ($warehouseId !== null && (int)$warehouseId === (int)$req['id_requesting_warehouse']);
                    $isProvider = ($warehouseId !== null && (int)$warehouseId === (int)$req['owning_branch_id']);
                    
                    $color = $status === 'Approved' ? 'text-success' : ($status === 'Rejected' ? 'text-danger' : 'text-info');
                    $icon = $status === 'Approved' ? 'bi-check-circle-fill' : ($status === 'Rejected' ? 'bi-x-circle-fill' : 'bi-truck');
                    
                    if ($status === 'Pending') {
                        if ($isRequestor) {
                            continue;
                        }
                        
                        $text = $isProvider 
                            ? "Cabang " . ($req['requesting_branch'] ?? 'Gudang') . " meminta " . ($req['material_name'] ?? 'Material') . " dari Anda. Silakan proses."
                            : ($req['requesting_branch'] ?? 'Gudang') . ' meminta ' . ($req['material_name'] ?? 'Material') . ' dari ' . ($req['owning_branch'] ?? 'Gudang') . '.';
                            
                        $notifications[] = [
                            'key' => 'mreq_pending_' . $req['id_material_request'],
                            'type' => 'incoming_request',
                            'title' => 'Permintaan Barang Antar-Gudang',
                            'text' => $text,
                            'url' => '/materials',
                            'icon' => 'bi-chat-left-text-fill',
                            'color' => 'text-primary',
                            'time' => $req['created_at']
                        ];
                    } else {
                        $statusText = $status === 'Approved' ? 'Disetujui' : ($status === 'Rejected' ? 'Ditolak' : 'Didistribusikan');
                        
                        if ($isRequestor) {
                            if ($status === 'Approved') {
                                $text = "Permintaan Anda untuk " . ($req['material_name'] ?? 'Material') . " telah disetujui oleh " . ($req['owning_branch'] ?? 'Gudang') . ". Silakan ambil/cek In-Warehouse.";
                            } elseif ($status === 'Rejected') {
                                $text = "Permintaan Anda untuk " . ($req['material_name'] ?? 'Material') . " ditolak oleh " . ($req['owning_branch'] ?? 'Gudang') . ".";
                            } else {
                                $text = "Permintaan Anda untuk " . ($req['material_name'] ?? 'Material') . " telah didistribusikan oleh " . ($req['owning_branch'] ?? 'Gudang') . ".";
                            }
                        } else {
                            $text = 'Permintaan ' . ($req['material_name'] ?? 'Material') . ' (' . ($req['requesting_branch'] ?? 'Gudang') . ') telah ' . strtolower($statusText) . '.';
                        }
                        
                        $notifications[] = [
                            'key' => 'mreq_status_' . $req['id_material_request'] . '_' . strtolower($status),
                            'type' => 'request_status',
                            'title' => 'Distribusi ' . $statusText,
                            'text' => $text,
                            'url' => '/materials',
                            'icon' => $icon,
                            'color' => $color,
                            'time' => $req['updated_at'] ?? $req['created_at']
                        ];
                    }
                }
            }

            // 4. Technician Request Status (Available for Technician only)
            if ($role === 'teknisi') {
                $techReqs = $db->table('technician_requests')
                    ->select('technician_requests.id_technician_request, technician_requests.status, technician_requests.updated_at, technician_requests.created_at, materials.material_name, technician_requests.ticket_number')
                    ->join('materials', 'materials.id_material = technician_requests.id_material', 'left')
                    ->where('technician_requests.id_technician', session()->get('user_id'))
                    ->whereIn('technician_requests.status', ['Approved', 'Rejected'])
                    ->orderBy('technician_requests.updated_at', 'DESC')
                    ->limit(15)
                    ->get()
                    ->getResultArray();
                
                foreach ($techReqs as $req) {
                    $status = $req['status'];
                    $color = $status === 'Approved' ? 'text-success' : 'text-danger';
                    $icon = $status === 'Approved' ? 'bi-check-circle-fill' : 'bi-x-circle-fill';
                    $statusText = $status === 'Approved' ? 'Disetujui' : 'Ditolak';
                    
                    $notifications[] = [
                        'key' => 'techreq_status_' . $req['id_technician_request'] . '_' . strtolower($status),
                        'type' => 'request_status',
                        'title' => 'Permintaan Anda ' . $statusText,
                        'text' => 'Permintaan tiket ' . ($req['ticket_number'] ?? '-') . ' untuk ' . ($req['material_name'] ?? 'Material') . ' telah ' . strtolower($statusText) . '.',
                        'url' => '/request',
                        'icon' => $icon,
                        'color' => $color,
                        'time' => $req['updated_at'] ?? $req['created_at']
                    ];
                }
            }

            // 5. New Pending Technician Requests (Available for manager, admin, staff)
            if ($role === 'admin' || $role === 'manager' || $role === 'staff') {
                $newTechReqQuery = $db->table('technician_requests')
                    ->select('technician_requests.id_technician_request, technician_requests.ticket_number, technician_requests.created_at, materials.material_name, users.username as technician_name, warehouses.warehouse_name')
                    ->join('materials', 'materials.id_material = technician_requests.id_material', 'left')
                    ->join('users', 'users.id_user = technician_requests.id_technician', 'left')
                    ->join('warehouses', 'warehouses.id_warehouse = technician_requests.id_warehouse', 'left')
                    ->where('technician_requests.status', 'Pending');
                
                if ($role === 'staff' && $warehouseId !== null) {
                    $newTechReqQuery->where('technician_requests.id_warehouse', $warehouseId);
                }
                
                $newTechReqs = $newTechReqQuery->orderBy('technician_requests.created_at', 'DESC')->limit(15)->get()->getResultArray();
                
                foreach ($newTechReqs as $req) {
                    $notifications[] = [
                        'key' => 'techreq_pending_' . $req['id_technician_request'],
                        'type' => 'incoming_request',
                        'title' => 'Permintaan Baru Teknisi',
                        'text' => 'Teknisi ' . ($req['technician_name'] ?? 'Unknown') . ' meminta ' . ($req['material_name'] ?? 'Material') . ' di ' . ($req['warehouse_name'] ?? 'Gudang') . ' (Tiket: ' . ($req['ticket_number'] ?? '-') . ').',
                        'url' => '/request',
                        'icon' => 'bi-file-earmark-plus-fill',
                        'color' => 'text-primary',
                        'time' => $req['created_at']
                    ];
                }
            }

            // Sort by time DESC (newest first) using Unix timestamps
            usort($notifications, function ($a, $b) {
                $timeA = !empty($a['time']) ? strtotime($a['time']) : 0;
                $timeB = !empty($b['time']) ? strtotime($b['time']) : 0;
                return $timeB <=> $timeA;
            });

            // Format relative time helper
            $relativeTime = function ($datetime) {
                if (empty($datetime)) return 'baru saja';
                date_default_timezone_set('Asia/Jakarta');
                $now = new \DateTime();
                $ago = new \DateTime($datetime);
                $diff = $now->diff($ago);

                $diff->w = floor($diff->d / 7);
                $diff->d -= $diff->w * 7;

                $string = [
                    'y' => 'tahun',
                    'm' => 'bulan',
                    'w' => 'minggu',
                    'd' => 'hari',
                    'h' => 'jam',
                    'i' => 'menit',
                    's' => 'detik',
                ];
                foreach ($string as $k => &$v) {
                    if ($diff->$k) {
                        $v = $diff->$k . ' ' . $v . ' yang lalu';
                    } else {
                        unset($string[$k]);
                    }
                }

                return $string ? reset($string) : 'baru saja';
            };

            foreach ($notifications as &$n) {
                $n['time_formatted'] = $relativeTime($n['time']);
            }

            return $this->response->setJSON([
                'success' => true,
                'count' => count($notifications),
                'items' => array_slice($notifications, 0, 15) // Limit to top 15
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Notifications API Error: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    public function catalogSummary()
    {
        try {
            $db = \Config\Database::connect();
            $warehouseName = $this->request->getGet('warehouse_name');
            $period = $this->request->getGet('period') ?: date('Y-m');
            
            // Get warehouse ID
            $whRow = $db->table('warehouses')->where('warehouse_name', $warehouseName)->get()->getRowArray();
            $whId = $whRow ? (int)$whRow['id_warehouse'] : null;

            // Get all catalog items
            $catalogItems = $db->table('material_catalog')->orderBy('material_type', 'ASC')->orderBy('catalog_code', 'ASC')->get()->getResultArray();

            $getReportForPeriod = function($startDateTime, $endDateTime) use ($db, $whId, $catalogItems) {
                // Initialize report
                $report = [];
                foreach ($catalogItems as $item) {
                    $code = $item['catalog_code'];
                    $report[$code] = [
                        'INWH' => 0.0,
                        'INSTOK' => 0.0,
                        'INUSE' => 0.0,
                        'SCRAP' => 0.0,
                    ];
                }

                // Helper to match catalog code
                $findMatchCode = function($name, $type, $cap) use ($catalogItems) {
                    foreach ($catalogItems as $cat) {
                        if ($name === $cat['material_name']) {
                            return $cat['catalog_code'];
                        }
                    }
                    foreach ($catalogItems as $cat) {
                        if (strtoupper($type ?? '') === strtoupper($cat['material_type'] ?? '') && 
                            (int)$cap === (int)$cat['core_capacity']) {
                            return $cat['catalog_code'];
                        }
                    }
                    return null;
                };

                // 1. INWH
                $inwhDb = $db->table('inwh_log')
                    ->select('inwh_log.*, materials.material_name, materials.material_type, materials.unit, materials.core_capacity, materials.length')
                    ->join('materials', 'materials.id_material = inwh_log.id_material', 'left')
                    ->where('inwh_log.id_warehouse', $whId)
                    ->where('inwh_log.created_at >=', $startDateTime)
                    ->where('inwh_log.created_at <=', $endDateTime)
                    ->groupStart()
                        ->where('inwh_log.status', 'STAGING')
                        ->orWhere('inwh_log.updated_at >', $endDateTime)
                    ->groupEnd()
                    ->get()->getResultArray();
                foreach ($inwhDb as $row) {
                    $code = $findMatchCode($row['material_name'], $row['material_type'], $row['core_capacity']);
                    if ($code && isset($report[$code])) {
                        $isMeter = (strtoupper($row['unit'] ?? '') === 'METER');
                        $val = $isMeter ? (float)$row['length'] : 1.0;
                        $report[$code]['INWH'] += $val;
                    }
                }

                // 2. INSTOK
                $instokDb = $db->table('inwh_log')
                    ->select('inwh_log.*, materials.material_name, materials.material_type, materials.unit, materials.core_capacity, materials.length')
                    ->join('materials', 'materials.id_material = inwh_log.id_material', 'left')
                    ->where('inwh_log.id_warehouse', $whId)
                    ->where('materials.category', 'INSTOK')
                    ->where('inwh_log.status', 'MOVED')
                    ->where('inwh_log.updated_at >=', $startDateTime)
                    ->where('inwh_log.updated_at <=', $endDateTime)
                    ->get()->getResultArray();
                foreach ($instokDb as $row) {
                    $code = $findMatchCode($row['material_name'], $row['material_type'], $row['core_capacity']);
                    if ($code && isset($report[$code])) {
                        $isMeter = (strtoupper($row['unit'] ?? '') === 'METER');
                        $val = $isMeter ? (float)$row['length'] : 1.0;
                        $report[$code]['INSTOK'] += $val;
                    }
                }
                
                $distDb = $db->table('distribution')
                    ->select('distribution.*, materials.material_name, materials.material_type, materials.unit, materials.core_capacity, materials.length')
                    ->join('materials', 'materials.id_material = distribution.id_material', 'left')
                    ->where('distribution.id_warehouse', $whId)
                    ->where('distribution.status', 'Received')
                    ->where('distribution.updated_at >=', $startDateTime)
                    ->where('distribution.updated_at <=', $endDateTime)
                    ->get()->getResultArray();
                foreach ($distDb as $row) {
                    $code = $findMatchCode($row['material_name'], $row['material_type'], $row['core_capacity']);
                    if ($code && isset($report[$code])) {
                        $isMeter = (strtoupper($row['unit'] ?? '') === 'METER');
                        $val = $isMeter ? (float)$row['length'] : 1.0;
                        $report[$code]['INSTOK'] += $val;
                    }
                }

                // 3. INUSE
                $useDb = $db->table('technician_requests')
                    ->select('technician_requests.*, materials.material_name, materials.material_type, materials.unit, materials.core_capacity, materials.length')
                    ->join('materials', 'materials.id_material = technician_requests.id_material', 'left')
                    ->where('technician_requests.id_warehouse', $whId)
                    ->where('technician_requests.status', 'USED')
                    ->where('technician_requests.updated_at >=', $startDateTime)
                    ->where('technician_requests.updated_at <=', $endDateTime)
                    ->get()->getResultArray();
                foreach ($useDb as $row) {
                    $code = $findMatchCode($row['material_name'], $row['material_type'], $row['core_capacity']);
                    if ($code && isset($report[$code])) {
                        $isMeter = (strtoupper($row['unit'] ?? '') === 'METER');
                        $val = $isMeter ? (float)$row['length'] : 1.0;
                        $report[$code]['INUSE'] += $val;
                    }
                }

                // 4. SCRAP
                $scrapDb = $db->table('inwh_log')
                    ->select('inwh_log.*, materials.material_name, materials.material_type, materials.unit, materials.core_capacity, materials.length')
                    ->join('materials', 'materials.id_material = inwh_log.id_material', 'left')
                    ->where('inwh_log.id_warehouse', $whId)
                    ->where('materials.category', 'SCRAP')
                    ->where('inwh_log.status', 'MOVED')
                    ->where('inwh_log.updated_at >=', $startDateTime)
                    ->where('inwh_log.updated_at <=', $endDateTime)
                    ->get()->getResultArray();
                foreach ($scrapDb as $row) {
                    $code = $findMatchCode($row['material_name'], $row['material_type'], $row['core_capacity']);
                    if ($code && isset($report[$code])) {
                        $isMeter = (strtoupper($row['unit'] ?? '') === 'METER');
                        $val = $isMeter ? (float)$row['length'] : 1.0;
                        $report[$code]['SCRAP'] += $val;
                    }
                }

                return $report;
            };

            $currentPeriod = date('Y-m');
            $isCurrentMonth = ($period === $currentPeriod);

            if ($period > $currentPeriod) {
                $reportH = [];
                $reportH1 = [];
                foreach ($catalogItems as $item) {
                    $code = $item['catalog_code'];
                    $reportH[$code] = ['INWH' => 0.0, 'INSTOK' => 0.0, 'INUSE' => 0.0, 'SCRAP' => 0.0];
                    $reportH1[$code] = ['INWH' => 0.0, 'INSTOK' => 0.0, 'INUSE' => 0.0, 'SCRAP' => 0.0];
                }
            } elseif ($isCurrentMonth) {
                $startOfMonth = date('Y-m-01 00:00:00');
                $endToday = date('Y-m-d H:i:s');
                $endYesterday = date('Y-m-d 23:59:59', strtotime('-1 day'));

                $reportH = $getReportForPeriod($startOfMonth, $endToday);
                $reportH1 = $getReportForPeriod($startOfMonth, $endYesterday);
            } else {
                $startSelected = date('Y-m-01 00:00:00', strtotime($period . '-01'));
                $endSelected = date('Y-m-t 23:59:59', strtotime($startSelected));

                $startPrev = date('Y-m-01 00:00:00', strtotime($startSelected . ' -1 month'));
                $endPrev = date('Y-m-t 23:59:59', strtotime($startPrev));

                $reportH = $getReportForPeriod($startSelected, $endSelected);
                $reportH1 = $getReportForPeriod($startPrev, $endPrev);
            }

            // Build catalog report data
            $report = [];
            foreach ($catalogItems as $item) {
                $code = $item['catalog_code'];
                $type = strtoupper($item['material_type'] ?? '');
                
                // Map type to KD if it's KT
                if ($type === 'KT') {
                    $type = 'KD';
                }

                $report[] = [
                    'catalog_code' => $code,
                    'material_name' => $item['material_name'],
                    'material_type' => $type,
                    'unit' => ucwords(strtolower($item['unit'] ?? '')),
                    'INWH' => [
                        'H' => $reportH[$code]['INWH'],
                        'H_1' => $reportH1[$code]['INWH'],
                    ],
                    'INSTOK' => [
                        'H' => $reportH[$code]['INSTOK'],
                        'H_1' => $reportH1[$code]['INSTOK'],
                    ],
                    'INUSE' => [
                        'H' => $reportH[$code]['INUSE'],
                        'H_1' => $reportH1[$code]['INUSE'],
                    ],
                    'SCRAP' => [
                        'H' => $reportH[$code]['SCRAP'],
                        'H_1' => $reportH1[$code]['SCRAP'],
                    ],
                ];
            }

            return $this->response->setJSON([
                'success' => true,
                'warehouse_name' => $warehouseName,
                'data' => $report
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'error' => $e->getMessage()
            ]);
        }
    }
}
