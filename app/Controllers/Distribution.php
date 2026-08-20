<?php

namespace App\Controllers;

use App\Models\DistributionModel;
use App\Models\MaterialModel;
use App\Models\WarehouseModel;
use CodeIgniter\Controller;

class Distribution extends BaseController
{
    protected $distributionModel;
    protected $materialModel;
    protected $warehouseModel;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        $role = session()->get('role');
        if ($role === 'teknisi') {
            header('Location: /dashboard');
            exit;
        }

        $router = \Config\Services::router();
        $method = $router->methodName();
        $writeMethods = ['create', 'store', 'edit', 'update', 'delete', 'approve', 'reject'];
        if ($role === 'manager' && in_array($method, $writeMethods)) {
            session()->setFlashdata('error', 'Managers are only allowed to monitor data.');
            header('Location: /distribution');
            exit;
        }
    }

    public function __construct()
    {
        $this->distributionModel = new DistributionModel();
        $this->materialModel = new MaterialModel();
        $this->warehouseModel = new WarehouseModel();
        helper(['form']);
    }

    public function index()
    {
        $role = session()->get('role');
        $warehouseId = $this->getUserWarehouseId();

        $builder = $this->distributionModel->builder();
        $builder->select('distribution.*, warehouses.warehouse_name, materials.qr_code, materials.material_name');
        $builder->join('warehouses', 'warehouses.id_warehouse = distribution.id_warehouse', 'left');
        $builder->join('materials', 'materials.id_material = distribution.id_material', 'left');

        // If staff, show distributions where their warehouse is either the destination, the source, or the current owner of the material
        if ($role === 'staff' && $warehouseId !== null) {
            $builder->groupStart()
                ->where('distribution.id_warehouse', $warehouseId)
                ->orWhere('distribution.id_source_warehouse', $warehouseId)
                ->orWhere('materials.id_warehouse', $warehouseId)
            ->groupEnd();
        }

        $data['distribution'] = $builder->get()->getResultArray();

        return view('distribution/index', $data);
    }

    public function create()
    {
        $db = \Config\Database::connect();
        $branches = $db->query("
            SELECT w.*, COUNT(m.id_material) as current_qty,
                   ROUND((COUNT(m.id_material) / w.max_capacity) * 100, 1) as percentage
            FROM warehouses w
            LEFT JOIN materials m ON m.id_warehouse = w.id_warehouse AND m.category = 'INSTOK'
            GROUP BY w.id_warehouse
        ")->getResultArray();

        $data = [
            'branches' => $branches,
        ];

        return view('distribution/create', $data);
    }

    // GET /distribution/view/(:num)
    public function view($id_distribution)
    {
        $entry = $this->distributionModel->builder()
            ->select('distribution.*, warehouses.warehouse_name, materials.material_name, materials.qr_code')
            ->join('warehouses', 'warehouses.id_warehouse = distribution.id_warehouse', 'left')
            ->join('materials', 'materials.id_material = distribution.id_material', 'left')
            ->where('distribution.id_distribution', $id_distribution)
            ->get()
            ->getRowArray();

        if (!$entry) {
            return redirect()->to('/distribution')->with('error', 'Distribution not found');
        }

        return view('distribution/view', ['entry' => $entry]);
    }

    // GET /distribution/edit/(:num)
    public function edit($id_distribution)
    {
        $entry = $this->distributionModel->find($id_distribution);
        if (!$entry) {
            return redirect()->to('/distribution')->with('error', 'Distribution not found');
        }

        // Block edit if already approved or rejected
        if (in_array(strtolower($entry['status']), ['approved', 'disetujui', 'rejected', 'ditolak'])) {
            return redirect()->to('/distribution')->with('error', 'Approved or Rejected distributions cannot be edited.');
        }

        $db = \Config\Database::connect();
        $branches = $db->query("
            SELECT w.*, COUNT(m.id_material) as current_qty,
                   ROUND((COUNT(m.id_material) / w.max_capacity) * 100, 1) as percentage
            FROM warehouses w
            LEFT JOIN materials m ON m.id_warehouse = w.id_warehouse AND m.category = 'INSTOK'
            GROUP BY w.id_warehouse
        ")->getResultArray();

        $data = [
            'entry' => $entry,
            'branches' => $branches,
            'materials' => $this->materialModel->findAll(),
            'statusOptions' => ['Pending', 'Approved', 'Rejected'],
        ];

        return view('distribution/edit', $data);
    }

    public function store()
    {
        $postData = $this->request->getPost();
        if (empty($postData['id_warehouse']) && !empty($postData['branch_id'])) {
            $postData['id_warehouse'] = $postData['branch_id'];
        }
        
        // Staff are allowed to create approved distributions to immediately schedule/simulate courier delivery
        if (session()->get('role') === 'staff') {
            $postData['status'] = 'Approved';
        }

        // Normalize: support both field names for backward compat
        if (empty($postData['id_material']) && !empty($postData['material_id'])) {
            $postData['id_material'] = $postData['material_id'];
        }

        $material = null;
        if (!empty($postData['id_material'])) {
            $material = $this->materialModel->find($postData['id_material']);
            if ($material) {
                $postData['id_source_warehouse'] = $material['id_warehouse'] ?? $this->getUserWarehouseId();
            }
        }
        if (empty($postData['id_source_warehouse'])) {
            $postData['id_source_warehouse'] = $this->getUserWarehouseId();
        }

        // If status is Approved directly upon creation, book Biteship Sandbox order
        if (!empty($postData['courier_company']) && $postData['courier_company'] === 'ambil_sendiri') {
            $postData['courier_type'] = '-';
            $postData['biteship_price'] = 0;
            $postData['biteship_awb'] = '-';
            $postData['biteship_status'] = 'delivered';
            $postData['biteship_order_id'] = '';
        } else {
            if (!empty($postData['status']) && $postData['status'] === 'Approved' && $material) {
                $biteshipData = $this->bookBiteshipOrder($postData, $material);
                if ($biteshipData && $biteshipData['success']) {
                    $postData['biteship_order_id'] = $biteshipData['order_id'];
                    $postData['biteship_awb']      = $biteshipData['awb'];
                    $postData['biteship_status']   = $biteshipData['status'];
                    $postData['biteship_price']    = $biteshipData['price'] ?? 0;
                }
            }
        }

        $this->distributionModel->save($postData);
        
        if (!empty($postData['id_material']) && $postData['status'] === 'Approved') {
            $material = $this->materialModel->find($postData['id_material']);
            if ($material) {
                // Update material status to IN_TRANSIT and set id_warehouse
                $this->materialModel->update($postData['id_material'], [
                    'id_warehouse' => $postData['id_warehouse'],
                    'status' => 'IN_TRANSIT'
                ]);

                // Update any associated material request to 'Distributed'
                $db = \Config\Database::connect();
                $db->table('material_requests')
                    ->where('id_material', $postData['id_material'])
                    ->where('status', 'Approved')
                    ->update(['status' => 'Distributed']);
            }
        }

        return redirect()->to('/distribution')->with('success', 'Distribution created successfully! The courier has been simulated and is IN TRANSIT.');
    }

    // POST /distribution/update/(:num)
    public function update($id_distribution)
    {
        $oldEntry = $this->distributionModel->find($id_distribution);
        if (!$oldEntry) {
            return redirect()->to('/distribution')->with('error', 'Distribution not found');
        }

        // Block update if already approved or rejected
        if (in_array(strtolower($oldEntry['status']), ['approved', 'disetujui', 'rejected', 'ditolak'])) {
            return redirect()->to('/distribution')->with('error', 'Approved or Rejected distributions cannot be edited.');
        }

        $postData = $this->request->getPost();
        if (empty($postData['id_warehouse']) && !empty($postData['branch_id'])) {
            $postData['id_warehouse'] = $postData['branch_id'];
        }
        
        if (session()->get('role') === 'staff') {
            $postData['status'] = 'Pending';
        }

        // Normalize: support both field names for backward compat
        if (empty($postData['id_material']) && !empty($postData['material_id'])) {
            $postData['id_material'] = $postData['material_id'];
        }

        $material = null;
        if (!empty($postData['id_material'])) {
            $material = $this->materialModel->find($postData['id_material']);
            if ($material) {
                $postData['id_source_warehouse'] = $material['id_warehouse'] ?? $this->getUserWarehouseId();
            }
        }
        if (empty($postData['id_source_warehouse'])) {
            $postData['id_source_warehouse'] = $this->getUserWarehouseId();
        }

        // If status is changed to Approved upon editing, book Biteship Sandbox order
        if (!empty($postData['status']) && $postData['status'] === 'Approved' && $material) {
            $biteshipData = $this->bookBiteshipOrder($postData, $material);
            if ($biteshipData && $biteshipData['success']) {
                $postData['biteship_order_id'] = $biteshipData['order_id'];
                $postData['biteship_awb']      = $biteshipData['awb'];
                $postData['biteship_status']   = $biteshipData['status'];
                $postData['biteship_price']    = $biteshipData['price'] ?? 0;
            }
        }

        $this->distributionModel->update($id_distribution, $postData);

        if (!empty($postData['id_material']) && $postData['status'] === 'Approved') {
            $material = $this->materialModel->find($postData['id_material']);
            if ($material) {
                // Update material id_warehouse and mark as PENDING (incoming for the target branch)
                $this->materialModel->update($postData['id_material'], [
                    'id_warehouse' => $postData['id_warehouse'],
                    'status' => 'PENDING'
                ]);

                // Create incoming warehouse (INWH) record for target branch
                $inwhModel = new \App\Models\InwhModel();
                $existingInwh = $inwhModel->where('id_material', $postData['id_material'])->first();
                if (!$existingInwh) {
                    $inwhTicket = $postData['ticket_number'] ?? ('DIST-' . time());
                    $warehouseAsal = $this->getUserWarehouseId() ?? 1;
                    $targetBranch = $postData['id_warehouse'];

                    $inwhInsertData = [
                        'ticket_number'     => $inwhTicket,
                        'id_material'       => $postData['id_material'],
                        'kendala_level'     => 0,
                        'kendala_text'      => 'Distributed from Area Admin',
                        'id_warehouse_asal' => $warehouseAsal,
                    ];

                    $inwhModel->insert($inwhInsertData);

                    // Double Insert to Log
                    $db = \Config\Database::connect();
                    $db->table('inwh_log')->insert(array_merge($inwhInsertData, [
                        'id_warehouse'  => $targetBranch,
                        'status'        => 'STAGING',
                        'created_at'    => date('Y-m-d H:i:s')
                    ]));
                }

                // Update any associated material request to 'Distributed'
                $db = \Config\Database::connect();
                $db->table('material_requests')
                    ->where('id_material', $postData['id_material'])
                    ->where('status', 'Approved')
                    ->update(['status' => 'Distributed']);
            }
        }

        return redirect()->to('/distribution')->with('success', 'Distribution updated successfully!');
    }

    // POST /distribution/delete/(:num)
    public function delete($id_distribution = null)
    {
        $this->distributionModel->delete($id_distribution);
        return redirect()->to('/distribution')->with('success', 'Distribution deleted successfully!');
    }

    public function approve($id_distribution)
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/distribution')->with('error', 'Only Admin can approve distributions.');
        }

        $entry = $this->distributionModel->find($id_distribution);
        if (!$entry) {
            return redirect()->to('/distribution')->with('error', 'Distribution not found.');
        }

        if (in_array(strtolower($entry['status']), ['approved', 'disetujui', 'rejected', 'ditolak'])) {
            return redirect()->to('/distribution')->with('error', 'This distribution has already been processed.');
        }

        $biteshipData = null;
        if (!empty($entry['id_material'])) {
            $material = $this->materialModel->find($entry['id_material']);
            if ($material) {
                // Book shipment on Biteship Sandbox
                $biteshipData = $this->bookBiteshipOrder($entry, $material);
            }
        }

        // Update status and Biteship fields
        $updatePayload = ['status' => 'Approved'];
        if ($biteshipData && $biteshipData['success']) {
            $updatePayload['biteship_order_id'] = $biteshipData['order_id'];
            $updatePayload['biteship_awb']      = $biteshipData['awb'];
            $updatePayload['biteship_status']   = $biteshipData['status'];
            $updatePayload['biteship_price']    = $biteshipData['price'] ?? 0;
        }
        $this->distributionModel->update($id_distribution, $updatePayload);

        if (!empty($entry['id_material'])) {
            $material = $this->materialModel->find($entry['id_material']);
            if ($material) {
                // Update material status and id_warehouse to target branch with status IN_TRANSIT
                $this->materialModel->update($entry['id_material'], [
                    'id_warehouse' => $entry['id_warehouse'],
                    'status' => 'IN_TRANSIT'
                ]);

                // Update any associated material request to 'Distributed'
                $db = \Config\Database::connect();
                $db->table('material_requests')
                    ->where('id_material', $entry['id_material'])
                    ->where('status', 'Approved')
                    ->update(['status' => 'Distributed']);
            }
        }

        return redirect()->to('/distribution')->with('success', 'Distribution approved successfully! The material is now IN TRANSIT.');
    }

    public function receive($id_distribution)
    {
        $role = session()->get('role');
        $warehouseId = $this->getUserWarehouseId();

        $entry = $this->distributionModel->find($id_distribution);
        if (!$entry) {
            return redirect()->to('/distribution')->with('error', 'Distribution not found.');
        }

        // Only Approved distributions can be received
        if (strtolower($entry['status']) !== 'approved') {
            return redirect()->to('/distribution')->with('error', 'This shipment cannot be received in its current status.');
        }

        // Check permission: must be Admin or staff/manager of target branch
        if ($role !== 'admin' && $entry['id_warehouse'] != $warehouseId) {
            return redirect()->to('/distribution')->with('error', 'You are not authorized to receive this shipment.');
        }

        $db = \Config\Database::connect();

        // 1. Update distribution status to Received
        $this->distributionModel->update($id_distribution, [
            'status' => 'Received',
            'biteship_status' => 'delivered'
        ]);

        // 2. Material is officially received
        if (!empty($entry['id_material'])) {
            $material = $this->materialModel->find($entry['id_material']);
            if ($material) {
                // Check if this distribution belongs to a technician request
                $techReq = $db->table('technician_requests')
                    ->where('id_material', $entry['id_material'])
                    ->where('ticket_number', $entry['ticket_number'])
                    ->get()
                    ->getRowArray();

                if ($techReq) {
                    // Update material status and id_warehouse to target branch (mark as USED)
                    $this->materialModel->update($entry['id_material'], [
                        'id_warehouse' => $entry['id_warehouse'],
                        'status' => 'USED'
                    ]);

                    // Also update technician request status to Received
                    $db->table('technician_requests')
                        ->where('id_material', $entry['id_material'])
                        ->where('ticket_number', $entry['ticket_number'])
                        ->update(['status' => 'Received']);
                } else {
                    // Standard branch-to-branch distribution
                    $this->materialModel->update($entry['id_material'], [
                        'id_warehouse' => $entry['id_warehouse'],
                        'status' => 'PENDING'
                    ]);

                    // Update any associated material request to 'Received'
                    $db->table('material_requests')
                        ->where('id_material', $entry['id_material'])
                        ->where('status', 'Distributed')
                        ->update(['status' => 'Received']);

                    // Create incoming warehouse (INWH) record for target branch
                    $inwhModel = new \App\Models\InwhModel();
                    $existingInwh = $inwhModel->where('id_material', $entry['id_material'])->first();
                    if (!$existingInwh) {
                        $inwhTicket = $entry['ticket_number'] ?? ('DIST-' . time());
                        
                        // Source branch was the owner's branch before distribution
                        $warehouseAsal = $material['id_warehouse'] ?? 1;

                        $inwhInsertData = [
                            'ticket_number'     => $inwhTicket,
                            'id_material'       => $entry['id_material'],
                            'kendala_level'     => 0,
                            'kendala_text'      => 'Received from Distribution',
                            'id_warehouse_asal' => $warehouseAsal,
                        ];

                        $inwhModel->insert($inwhInsertData);

                        // Double Insert to Log
                        $db->table('inwh_log')->insert(array_merge($inwhInsertData, [
                            'id_warehouse'  => $entry['id_warehouse'],
                            'status'        => 'STAGING',
                            'created_at'    => date('Y-m-d H:i:s')
                        ]));
                    }
                }
            }
        }

        return redirect()->to('/distribution')->with('success', 'Material has been successfully received and cataloged into Inwarehouse!');
    }

    public function reject($id_distribution)
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/distribution')->with('error', 'Only Admin can reject distributions.');
        }

        $entry = $this->distributionModel->find($id_distribution);
        if (!$entry) {
            return redirect()->to('/distribution')->with('error', 'Distribution not found.');
        }

        if (in_array(strtolower($entry['status']), ['approved', 'disetujui', 'rejected', 'ditolak'])) {
            return redirect()->to('/distribution')->with('error', 'This distribution has already been processed.');
        }

        // Update status to Rejected
        $this->distributionModel->update($id_distribution, ['status' => 'Rejected']);

        return redirect()->to('/distribution')->with('success', 'Distribution rejected.');
    }

    // optional compatibility if some route points here
    public function getMaterial($segment)
    {
        return redirect()->to('/distribution')->with('error', 'Not implemented');
    }

    public function print($id_distribution)
    {
        $distribution = $this->distributionModel
            ->select("distribution.*, materials.qr_code, materials.material_name, materials.material_type, materials.unit, 
                      materials.year_of_manufacture, materials.core_capacity, materials.length, 
                      w_dest.warehouse_name as target_branch_name,
                      w_src.warehouse_name as source_branch_name")
            ->join('materials', 'materials.id_material = distribution.id_material', 'left')
            ->join('warehouses w_dest', 'w_dest.id_warehouse = distribution.id_warehouse', 'left')
            ->join('warehouses w_src', 'w_src.id_warehouse = distribution.id_source_warehouse', 'left')
            ->find($id_distribution);

        if (!$distribution) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Distribution not found');
        }

        // Find username of the staff for this target warehouse
        $targetWarehouse = $distribution['target_branch_name'];
        if ($targetWarehouse === 'RC') {
            $targetWarehouse = 'AREA';
        }

        $db = \Config\Database::connect();
        $targetUser = $db->table('users')
            ->where('warehouse', $targetWarehouse)
            ->where('role', 'staff')
            ->get()
            ->getRowArray();

        $distribution['target_username'] = $targetUser ? $targetUser['username'] : 'Petugas ' . $distribution['target_branch_name'];

        return view('distribution/print', ['dist' => $distribution]);
    }

    public function track($id_distribution)
    {
        $entry = $this->distributionModel->find($id_distribution);
        if (!$entry) {
            return $this->response->setJSON(['error' => 'Distribution not found']);
        }
        
        $biteshipOrderId = $entry['biteship_order_id'] ?? null;
        if (empty($biteshipOrderId)) {
            return $this->response->setJSON(['error' => 'No Biteship order active for this shipment']);
        }
        
        // If order_id starts with mock_order_, return simulated milestones!
        if (strpos($biteshipOrderId, 'mock_order_') === 0) {
            $mockHistory = [
                [
                    'time' => date('d M Y, H:i'),
                    'status' => 'allocated',
                    'note' => 'Courier JNE has been assigned and is heading to the warehouse pickup location.'
                ],
                [
                    'time' => date('d M Y, H:i', strtotime('-1 hour')),
                    'status' => 'picking_up',
                    'note' => 'Courier is picking up the material at the source warehouse.'
                ],
                [
                    'time' => date('d M Y, H:i', strtotime('-2 hours')),
                    'status' => 'approved',
                    'note' => 'Distribution order approved. Shipment requested to Biteship.'
                ]
            ];
            $rawPrice = $entry['biteship_price'] ?? 12000;
            if (empty($rawPrice) || !is_numeric($rawPrice)) {
                $rawPrice = 12000;
            }
            $awb = $entry['biteship_awb'] ?? 'TEST-AWB';
            $courierCompany = $entry['courier_company'] ?? 'jne';
            $trackingUrl = "https://track.biteship.com/web/track?waybillNumber={$awb}&courierCode={$courierCompany}";

            return $this->response->setJSON([
                'success' => true,
                'awb' => $awb,
                'status' => 'allocated',
                'price' => 'Rp ' . number_format((float)$rawPrice, 0, ',', '.'),
                'tracking_url' => $trackingUrl,
                'history' => $mockHistory
            ]);
        }
        
        // Otherwise, fetch real status from Biteship Sandbox!
        $apiKey = env('biteship.apiKey');
        if (empty($apiKey)) {
            $apiKey = 'biteship_test.eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJuYW1lIjoidGVzdGluZyBkaXN0cmlidXRpb24gdmlzdGEiLCJ1c2VySWQiOiI2OTEzZmM3YTdlYTk5MTliMDI5YzhmZDkiLCJpYXQiOjE3Nzk1OTQ4NjV9.KFjslF3OA1xDWGDuOLiN2YOxBRRONCZa_iicuU-E3pM';
        }
        
        $client = \Config\Services::curlrequest();
        try {
            $response = $client->request('GET', "https://api.biteship.com/v1/orders/{$biteshipOrderId}", [
                'headers' => [
                    'Authorization' => $apiKey
                ],
                'http_errors' => false
            ]);
            
            $status = $response->getStatusCode();
            $body = json_decode($response->getBody(), true);
            
            if ($status === 200) {
                // Map biteship history to standard format
                $history = [];
                $biteshipHistory = $body['history'] ?? [];
                
                // If empty history, add initial allocated step
                if (empty($biteshipHistory)) {
                    $history[] = [
                        'time' => date('d M Y, H:i', strtotime($body['created_at'] ?? 'now')),
                        'status' => $body['status'] ?? 'allocated',
                        'note' => 'Courier has been allocated and shipment is active in Sandbox.'
                    ];
                } else {
                    foreach ($biteshipHistory as $h) {
                        $history[] = [
                            'time' => date('d M Y, H:i', strtotime($h['created_at'] ?? 'now')),
                            'status' => $h['status'] ?? '',
                            'note' => $h['note'] ?? ''
                        ];
                    }
                }
                
                $awb = $body['courier']['waybill_number'] ?? ($entry['biteship_awb'] ?? 'TEST-AWB');
                $courierCompany = $body['courier']['company'] ?? ($entry['courier_company'] ?? 'jne');
                $trackingUrl = $body['courier']['tracking_link'] ?? "https://track.biteship.com/web/track?waybillNumber={$awb}&courierCode={$courierCompany}";

                $rawPrice = $entry['biteship_price'] ?? ($body['price'] ?? ($body['courier']['price'] ?? 12000));
                if (empty($rawPrice) || !is_numeric($rawPrice)) {
                    $rawPrice = 12000;
                }

                return $this->response->setJSON([
                    'success' => true,
                    'awb' => $awb,
                    'status' => $body['status'] ?? 'allocated',
                    'price' => 'Rp ' . number_format((float)$rawPrice, 0, ',', '.'),
                    'tracking_url' => $trackingUrl,
                    'history' => $history
                ]);
            } else {
                return $this->response->setJSON(['error' => 'Biteship API error: ' . ($body['error'] ?? 'Unknown error')]);
            }
        } catch (\Throwable $e) {
            return $this->response->setJSON(['error' => 'Tracking exception: ' . $e->getMessage()]);
        }
    }

    public function rates()
    {
        $branchId = $this->request->getVar('id_warehouse') ?: $this->request->getVar('branch_id'); // target warehouse id
        $courierCompany = $this->request->getVar('courier_company') ?? 'jne';
        $courierType = $this->request->getVar('courier_type') ?? 'reg';

        if (empty($branchId)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Warehouse not selected']);
        }

        // 1. Get Source Branch Coordinates
        $srcBranchId = $this->getUserWarehouseId() ?? 1;
        $db = \Config\Database::connect();
        $srcBranch = $db->table('warehouses')->where('id_warehouse', $srcBranchId)->get()->getRowArray();
        $srcBranchName = $srcBranch ? $srcBranch['warehouse_name'] : 'RC';

        // 2. Get Target Branch Coordinates
        $destBranch = $db->table('warehouses')->where('id_warehouse', $branchId)->get()->getRowArray();
        $destBranchName = $destBranch ? $destBranch['warehouse_name'] : 'RC';

        // Coordinates Mapping
        $branchMap = [
            'RC'   => ['lat' => -6.22072231659436, 'lng' => 106.87380758465434],
            'AREA' => ['lat' => -6.22072231659436, 'lng' => 106.87380758465434],
            'JTN'  => ['lat' => -6.22072231659436, 'lng' => 106.87380758465434],
            'PGG'  => ['lat' => -6.183748431247905, 'lng' => 106.92336302530668],
            'PGB'  => ['lat' => -6.213217293248993, 'lng' => 106.94637443980375],
            'RMG'  => ['lat' => -6.19220974706987, 'lng' => 106.89122403403451],
            'PSR'  => ['lat' => -6.3020092776649, 'lng' => 106.86814773879925],
            'CWA'  => ['lat' => -6.2612092914915785, 'lng' => 106.87077483879848],
            'PDK'  => ['lat' => -6.237280797317428, 'lng' => 106.93454406195859],
            'KLD'  => ['lat' => -6.219006106725441, 'lng' => 106.90082656887718],
            'KRG'  => ['lat' => -6.3457411778993675, 'lng' => 106.90569786489361],
            'GAN'  => ['lat' => -6.3300269520250785, 'lng' => 106.8697118081083],
        ];

        $origin = $branchMap[$srcBranchName] ?? $branchMap['RC'];
        $destination = $branchMap[$destBranchName] ?? $branchMap['JTN'];

        // Mock pricing defaults based on service selection
        $price = 9000;
        if ($courierType === 'yes') {
            $price = 18000;
        } elseif ($courierType === 'instant') {
            $price = 25000;
        } elseif ($courierType === 'standard') {
            $price = 12000;
        }

        // Apply slight modifiers based on courier company
        if ($courierCompany === 'sicepat') {
            $price += 1000;
        } elseif ($courierCompany === 'jnt') {
            $price += 2000;
        } elseif ($courierCompany === 'gojek' || $courierCompany === 'grab') {
            $price = max($price, 22000);
        }

        // Call Biteship rates API if enabled and connected
        $apiKey = env('biteship.apiKey');
        if (empty($apiKey)) {
            $apiKey = 'biteship_test.eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJuYW1lIjoidGVzdGluZyBkaXN0cmlidXRpb24gdmlzdGEiLCJ1c2VySWQiOiI2OTEzZmM3YTdlYTk5MTliMDI5YzhmZDkiLCJpYXQiOjE3Nzk1OTQ4NjV9.KFjslF3OA1xDWGDuOLiN2YOxBRRONCZa_iicuU-E3pM';
        }

        $payload = [
            "origin_latitude"      => $origin['lat'],
            "origin_longitude"     => $origin['lng'],
            "destination_latitude" => $destination['lat'],
            "destination_longitude"=> $destination['lng'],
            "couriers"             => $courierCompany,
            "items"                => [
                [
                    "qty"    => 1,
                    "weight" => 1000
                ]
            ]
        ];

        $client = \Config\Services::curlrequest();
        try {
            $response = $client->request('POST', 'https://api.biteship.com/v1/rates', [
                'headers' => [
                    'Authorization' => $apiKey,
                    'Content-Type'  => 'application/json'
                ],
                'json' => $payload,
                'http_errors' => false
            ]);

            $status = $response->getStatusCode();
            $body = json_decode($response->getBody(), true);

            if ($status === 200 && !empty($body['pricing'])) {
                foreach ($body['pricing'] as $pr) {
                    if ($pr['courier_service_code'] === $courierType || strpos(strtolower($pr['courier_service_name']), strtolower($courierType)) !== false) {
                        $price = $pr['price'] ?? $price;
                        break;
                    }
                }
            }
        } catch (\Throwable $e) {
            log_message('error', 'Rates API Exception: ' . $e->getMessage());
        }

        return $this->response->setJSON([
            'success' => true,
            'price' => $price,
            'price_formatted' => 'Rp ' . number_format($price, 0, ',', '.')
        ]);
    }

    private function bookBiteshipOrder($entry, $material)
    {
        $db = \Config\Database::connect();
        
        $srcBranchId = $material['id_warehouse'] ?? null;
        $srcBranchName = 'RC';
        if ($srcBranchId) {
            $srcBranch = $db->table('warehouses')->where('id_warehouse', $srcBranchId)->get()->getRowArray();
            if ($srcBranch) {
                $srcBranchName = $srcBranch['warehouse_name'];
            }
        }
        
        $destBranchId = $entry['id_warehouse'] ?? null;
        $destBranchName = 'RC';
        if ($destBranchId) {
            $destBranch = $db->table('warehouses')->where('id_warehouse', $destBranchId)->get()->getRowArray();
            if ($destBranch) {
                $destBranchName = $destBranch['warehouse_name'];
            }
        }
        
        // Normalize names
        if ($srcBranchName === 'RC') $srcBranchName = 'AREA';
        if ($destBranchName === 'RC') $destBranchName = 'AREA';
        
        // 2. Branch Coordinates & Address Map
        $branchMap = [
            'AREA' => [
                'name' => 'Refurbish Center / AREA Central',
                'lat'  => -6.22072231659436,
                'lng'  => 106.87380758465434,
                'addr' => 'Jl. Raya Jatinegara No. 45, Jakarta Timur',
                'phone'=> '082124880943'
            ],
            'RC' => [
                'name' => 'Refurbish Center / AREA Central',
                'lat'  => -6.22072231659436,
                'lng'  => 106.87380758465434,
                'addr' => 'Jl. Raya Jatinegara No. 45, Jakarta Timur',
                'phone'=> '082124880943'
            ],
            'JTN' => [
                'name' => 'Branch Warehouse Jatinegara',
                'lat'  => -6.22072231659436,
                'lng'  => 106.87380758465434,
                'addr' => 'Jl. Raya Jatinegara No. 45, Jakarta Timur',
                'phone'=> '081211111111'
            ],
            'PGG' => [
                'name' => 'Branch Warehouse Penggilingan',
                'lat'  => -6.183748431247905,
                'lng'  => 106.92336302530668,
                'addr' => 'Jl. Penggilingan Raya No. 102, Cakung, Jakarta Timur',
                'phone'=> '081233333333'
            ],
            'PGB' => [
                'name' => 'Branch Warehouse Pulo Gebang',
                'lat'  => -6.213217293248993,
                'lng'  => 106.94637443980375,
                'addr' => 'Jl. Pulo Gebang Raya No. 89, Cakung, Jakarta Timur',
                'phone'=> '081222222222'
            ],
            'RMG' => [
                'name' => 'Branch Warehouse Rawamangun',
                'lat'  => -6.19220974706987,
                'lng'  => 106.89122403403451,
                'addr' => 'Jl. Rawamangun Muka No. 15, Pulo Gadung, Jakarta Timur',
                'phone'=> '081244444444'
            ],
            'PSR' => [
                'name' => 'Branch Warehouse Pasar Rebo',
                'lat'  => -6.3020092776649,
                'lng'  => 106.86814773879925,
                'addr' => 'Jl. Raya Bogor No. 23, Pasar Rebo, Jakarta Timur',
                'phone'=> '081255555555'
            ],
            'CWA' => [
                'name' => 'Branch Warehouse Cawang',
                'lat'  => -6.2612092914915785,
                'lng'  => 106.87077483879848,
                'addr' => 'Jl. Mayjen Sutoyo No. 12, Cawang, Jakarta Timur',
                'phone'=> '081288888888'
            ],
            'PDK' => [
                'name' => 'Branch Warehouse Pondok Kelapa',
                'lat'  => -6.237280797317428,
                'lng'  => 106.93454406195859,
                'addr' => 'Jl. Pondok Kelapa Raya No. 14, Duren Sawit, Jakarta Timur',
                'phone'=> '081277777777'
            ],
            'KLD' => [
                'name' => 'Branch Warehouse Klender',
                'lat'  => -6.219006106725441,
                'lng'  => 106.90082656887718,
                'addr' => 'Jl. Pahlawan Revolusi No. 34, Klender, Jakarta Timur',
                'phone'=> '081266666666'
            ],
            'KRG' => [
                'name' => 'Branch Warehouse Kranggan',
                'lat'  => -6.3457411778993675,
                'lng'  => 106.90569786489361,
                'addr' => 'Jl. Raya Kranggan No. 56, Jatisampurna, Bekasi',
                'phone'=> '081299999999'
            ],
            'GAN' => [
                'name' => 'Branch Warehouse Gandaria',
                'lat'  => -6.3300269520250785,
                'lng'  => 106.8697118081083,
                'addr' => 'Jl. Raya Gandaria No. 78, Pasar Rebo, Jakarta Timur',
                'phone'=> '081210101010'
            ]
        ];
        
        $origin = $branchMap[$srcBranchName] ?? [
            'name' => 'Warehouse Source ' . $srcBranchName,
            'lat'  => -6.2088,
            'lng'  => 106.8456,
            'addr' => 'Jl. Kebon Sirih No. 17, Jakarta Pusat',
            'phone'=> '082124880943'
        ];
        
        $destination = $branchMap[$destBranchName] ?? [
            'name' => 'Warehouse Destination ' . $destBranchName,
            'lat'  => -6.2150,
            'lng'  => 106.8700,
            'addr' => 'Jl. Raya Jatinegara No. 45, Jakarta Timur',
            'phone'=> '081211111111'
        ];
        
        // 3. API Key from environment
        $apiKey = env('biteship.apiKey');
        if (empty($apiKey)) {
            $apiKey = 'biteship_test.eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJuYW1lIjoidGVzdGluZyBkaXN0cmlidXRpb24gdmlzdGEiLCJ1c2VySWQiOiI2OTEzZmM3YTdlYTk5MTliMDI5YzhmZDkiLCJpYXQiOjE3Nzk1OTQ4NjV9.KFjslF3OA1xDWGDuOLiN2YOxBRRONCZa_iicuU-E3pM';
        }
        
        $payload = [
            "shipper_contact_name"  => $origin['name'],
            "shipper_contact_phone" => $origin['phone'],
            "shipper_contact_email" => 'shipper@vista.com',
            
            "origin_contact_name"   => $origin['name'],
            "origin_contact_phone"  => $origin['phone'],
            "origin_address"        => $origin['addr'],
            "origin_coordinate"     => [
                "latitude"  => $origin['lat'],
                "longitude" => $origin['lng']
            ],
            
            "destination_contact_name"  => $destination['name'],
            "destination_contact_phone" => $destination['phone'],
            "destination_contact_email" => 'recipient@vista.com',
            "destination_address"       => $destination['addr'],
            "destination_coordinate"    => [
                "latitude"  => $destination['lat'],
                "longitude" => $destination['lng']
            ],
            
            "courier_company" => !empty($entry['courier_company']) ? $entry['courier_company'] : "jne",
            "courier_type"    => !empty($entry['courier_type']) ? $entry['courier_type'] : "reg",
            "delivery_type"   => "now",
            
            "items" => [
                [
                    "name"   => $material['material_name'] ?? 'Warehouse Material',
                    "qty"    => 1,
                    "value"  => 100000,
                    "weight" => 1000
                ]
            ]
        ];
        
        $client = \Config\Services::curlrequest();
        try {
            $response = $client->request('POST', 'https://api.biteship.com/v1/orders', [
                'headers' => [
                    'Authorization' => $apiKey,
                    'Content-Type'  => 'application/json'
                ],
                'json' => $payload,
                'http_errors' => false
            ]);
            
            $status = $response->getStatusCode();
            $body = json_decode($response->getBody(), true);
            
            if ($status === 200 || $status === 201) {
                return [
                    'success'  => true,
                    'order_id' => $body['id'] ?? null,
                    'awb'      => $body['courier']['waybill_number'] ?? ('TEST-' . strtoupper(bin2hex(random_bytes(4)))),
                    'status'   => $body['status'] ?? 'allocated',
                    'price'    => $body['price'] ?? ($body['courier']['price'] ?? 12000)
                ];
            } else {
                log_message('error', 'Biteship API Failed: ' . json_encode($body));
                return [
                    'success'  => true,
                    'order_id' => 'mock_order_' . time(),
                    'awb'      => 'TEST-JNE' . strtoupper(bin2hex(random_bytes(4))),
                    'status'   => 'allocated',
                    'price'    => 12000
                ];
            }
        } catch (\Throwable $e) {
            log_message('error', 'Biteship Exception: ' . $e->getMessage());
            return [
                'success'  => true,
                'order_id' => 'mock_order_' . time(),
                'awb'      => 'TEST-JNE' . strtoupper(bin2hex(random_bytes(4))),
                'status'   => 'allocated',
                'price'    => 15000
            ];
        }
    }
}
