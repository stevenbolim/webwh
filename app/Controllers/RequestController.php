<?php

namespace App\Controllers;

use App\Models\TechnicianRequestModel;
use App\Models\MaterialModel;
use CodeIgniter\Controller;

class RequestController extends BaseController
{
    protected $requestModel;
    protected $materialModel;

    public function __construct()
    {
        $this->requestModel = new TechnicianRequestModel();
        $this->materialModel = new MaterialModel();
        helper(['form', 'url']);
    }

    public function index()
    {
        $role = session()->get('role');
        $userId = session()->get('user_id');

        if (!$role) {
            return redirect()->to('/login');
        }

        // Technicians can only see their own requests
        if ($role === 'teknisi') {
            $requests = $this->requestModel->getDetailedRequests($userId);
        } else {
            // Admin, Staff, and Managers can monitor all technician requests
            $requests = $this->requestModel->getDetailedRequests(null);
        }

        return view('request/index', [
            'requests' => $requests,
            'role'     => $role
        ]);
    }

    public function create()
    {
        $role = session()->get('role');
        if ($role !== 'teknisi' && $role !== 'admin' && $role !== 'staff') {
            return redirect()->to('/request')->with('error', 'Only Area Staff, Branch Staff, and Technicians can submit material requests.');
        }

        $db = \Config\Database::connect();
        $warehouses = $db->table('warehouses')
            ->select('id_warehouse, warehouse_name')
            ->orderBy('warehouse_name')
            ->get()
            ->getResultArray();

        $destWarehouses = $warehouses;
        if ($role === 'teknisi') {
            $userWH = session()->get('warehouse');
            if ($userWH) {
                $filtered = array_filter($warehouses, function($w) use ($userWH) {
                    return strcasecmp($w['warehouse_name'], $userWH) === 0;
                });
                if (!empty($filtered)) {
                    $destWarehouses = array_values($filtered);
                }
            }
        }

        return view('request/create', [
            'branches' => $warehouses, // key name kept for view compatibility
            'destBranches' => $destWarehouses
        ]);
    }

    public function store()
    {
        $role = session()->get('role');
        if ($role !== 'teknisi' && $role !== 'admin' && $role !== 'staff') {
            return redirect()->to('/request')->with('error', 'Only Area Staff, Branch Staff, and Technicians can submit material requests.');
        }

        $validationRules = [
            'ticket_number'            => 'required',
            'id_warehouse'             => 'required|integer',
            'id_destination_warehouse' => 'required|integer',
            'material_ids'             => 'required',
            'inet_tel'                 => 'required',
            'work_note'                => 'required',
            'priority'                 => 'required|in_list[Low,Medium,High]',
            'work_type'                => 'required|in_list[Rutin,Insidental]'
        ];

        if (!$this->validate($validationRules)) {
            $db = \Config\Database::connect();
            $warehouses = $db->table('warehouses')->select('id_warehouse, warehouse_name')->orderBy('warehouse_name')->get()->getResultArray();
            $destWarehouses = $warehouses;
            if ($role === 'teknisi') {
                $userWH = session()->get('warehouse');
                if ($userWH) {
                    $filtered = array_filter($warehouses, function($w) use ($userWH) {
                        return strcasecmp($w['warehouse_name'], $userWH) === 0;
                    });
                    if (!empty($filtered)) {
                        $destWarehouses = array_values($filtered);
                    }
                }
            }
            return view('request/create', [
                'validation' => $this->validator,
                'branches'   => $warehouses,
                'destBranches' => $destWarehouses
            ]);
        }

        $materialIds = $this->request->getPost('material_ids');
        if (empty($materialIds) || !is_array($materialIds)) {
            return redirect()->back()->withInput()->with('error', 'Please select at least one material.');
        }

        // Check if all selected materials are actually available in the selected warehouse
        foreach ($materialIds as $matId) {
            $material = $this->materialModel->find($matId);
            if (!$material || $material['id_warehouse'] != $this->request->getPost('id_warehouse') || $material['status'] !== 'AVAILABLE' || $material['category'] !== 'INSTOK') {
                return redirect()->back()->withInput()->with('error', 'One of the selected materials is not available at this warehouse.');
            }
        }

        // Insert separate request entries for each checked material
        foreach ($materialIds as $matId) {
            $requestData = [
                'ticket_number'             => $this->request->getPost('ticket_number'),
                'id_warehouse'              => $this->request->getPost('id_warehouse'),
                'id_destination_warehouse'  => $this->request->getPost('id_destination_warehouse') ?: null,
                'id_material'               => $matId,
                'inet_tel'                  => $this->request->getPost('inet_tel'),
                'work_note'                 => $this->request->getPost('work_note'),
                'priority'                  => $this->request->getPost('priority'),
                'status'                    => 'Pending',
                'id_technician'             => session()->get('user_id'),
                'work_type'                 => $this->request->getPost('work_type')
            ];
            $this->requestModel->insert($requestData);
        }

        return redirect()->to('/request')->with('success', 'Material request submitted successfully.');
    }

    public function approve($id_technician_request)
    {
        $role = session()->get('role');
        if ($role !== 'admin' && $role !== 'staff') {
            return redirect()->to('/request')->with('error', 'Only Admin or Staff can approve requests.');
        }

        $request = $this->requestModel->find($id_technician_request);
        if (!$request) {
            return redirect()->to('/request')->with('error', 'Request not found.');
        }

        // Branch check: must belong to the source branch
        $userWarehouseId = $this->getUserWarehouseId();
        if ($request['id_warehouse'] != $userWarehouseId) {
            return redirect()->to('/request')->with('error', 'You are not authorized to approve requests for this warehouse.');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        // 1. Change request status to Approved
        $this->requestModel->update($id_technician_request, ['status' => 'Approved']);

        // Update the physical material status to IN_TRANSIT to reflect distribution movement
        $this->materialModel->update($request['id_material'], ['status' => 'IN_TRANSIT']);

        // 2. Insert automatically into the distribution table
        $distributionData = [
            'id_material'          => $request['id_material'],
            'id_warehouse'         => $request['id_warehouse'],
            'id_source_warehouse'  => $request['id_destination_warehouse'] ?: 11,
            'ticket_number'        => $request['ticket_number'],
            'status'               => 'Approved',
            'kendala_text'         => !empty($request['work_note']) ? $request['work_note'] : '-',
            'courier_company'      => 'Ambil Sendiri',
            'courier_type'         => '-',
            'biteship_price'       => 0,
            'biteship_awb'         => '-',
            'biteship_status'      => 'delivered',
            'created_at'           => date('Y-m-d H:i:s'),
            'updated_at'           => date('Y-m-d H:i:s')
        ];
        $db->table('distribution')->insert($distributionData);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->to('/request')->with('error', 'Failed to approve request. Transaction failed.');
        }

        return redirect()->to('/distribution')->with('success', 'Request approved successfully. Material is now IN TRANSIT, and distribution recorded.');
    }

    public function reject($id_technician_request)
    {
        $role = session()->get('role');
        if ($role !== 'admin' && $role !== 'staff') {
            return redirect()->to('/request')->with('error', 'Only Admin or Staff can reject requests.');
        }

        $request = $this->requestModel->find($id_technician_request);
        if (!$request) {
            return redirect()->to('/request')->with('error', 'Request not found.');
        }

        // Branch check: must belong to the source branch
        $userWarehouseId = $this->getUserWarehouseId();
        if ($request['id_warehouse'] != $userWarehouseId) {
            return redirect()->to('/request')->with('error', 'You are not authorized to reject requests for this warehouse.');
        }

        $this->requestModel->update($id_technician_request, ['status' => 'Rejected']);

        return redirect()->to('/request')->with('success', 'Request has been rejected.');
    }

    public function print($id_technician_request)
    {
        $request = $this->requestModel->getDetailedRequestById($id_technician_request);
        if (!$request) {
            return redirect()->to('/request')->with('error', 'Request not found.');
        }

        return view('request/print', [
            'req' => $request
        ]);
    }

    public function getMaterialsByWarehouse($warehouseId)
    {
        // Fetch materials that are available and INSTOK in the selected warehouse
        $materials = $this->materialModel
            ->where('id_warehouse', $warehouseId)
            ->where('category', 'INSTOK')
            ->where('status', 'AVAILABLE')
            ->findAll();

        foreach ($materials as &$m) {
            $len = $m['length'] !== null ? floatval($m['length']) : 0.0;
            $m['measure'] = (fmod($len, 1) == 0) ? intval($len) : $len;
            $m['year_of_manufacture'] = ($m['year_of_manufacture'] === '0000' || empty($m['year_of_manufacture'])) ? '-' : $m['year_of_manufacture'];
            $m['core_capacity'] = ($m['core_capacity'] === '0' || empty($m['core_capacity'])) ? '-' : $m['core_capacity'];
        }

        return $this->response->setJSON($materials);
    }

    // Keep alias for routing/AJAX compatibility
    public function getMaterialsByBranch($warehouseId)
    {
        return $this->getMaterialsByWarehouse($warehouseId);
    }

    public function kpi()
    {
        $db = \Config\Database::connect();
        $technicians = $db->table('users')
            ->where('role', 'teknisi')
            ->get()
            ->getResultArray();

        foreach ($technicians as &$tech) {
            // Total requests submitted (based on unique tickets)
            $tech['total_requests'] = $db->table('technician_requests')
                ->where('id_technician', $tech['id_user'])
                ->select('COUNT(DISTINCT ticket_number) as total')
                ->get()
                ->getRowArray()['total'] ?? 0;

            // Total approved requests (based on unique tickets)
            $tech['approved_requests'] = $db->table('technician_requests')
                ->where('id_technician', $tech['id_user'])
                ->where('status', 'Approved')
                ->select('COUNT(DISTINCT ticket_number) as total')
                ->get()
                ->getRowArray()['total'] ?? 0;

            // Total rejected requests (based on unique tickets)
            $tech['rejected_requests'] = $db->table('technician_requests')
                ->where('id_technician', $tech['id_user'])
                ->where('status', 'Rejected')
                ->select('COUNT(DISTINCT ticket_number) as total')
                ->get()
                ->getRowArray()['total'] ?? 0;

            // Total pending requests (based on unique tickets)
            $tech['pending_requests'] = $db->table('technician_requests')
                ->where('id_technician', $tech['id_user'])
                ->where('status', 'Pending')
                ->select('COUNT(DISTINCT ticket_number) as total')
                ->get()
                ->getRowArray()['total'] ?? 0;

            // Total material length consumed (length of materials in approved requests)
            $tech['material_consumed'] = $db->table('technician_requests')
                ->join('materials', 'materials.id_material = technician_requests.id_material')
                ->where('technician_requests.id_technician', $tech['id_user'])
                ->where('technician_requests.status', 'Approved')
                ->selectSum('materials.length')
                ->get()
                ->getRowArray()['length'] ?? 0.0;

            // Work type distribution: Rutin vs Insidental (based on unique tickets)
            $tech['rutin_requests'] = $db->table('technician_requests')
                ->where('id_technician', $tech['id_user'])
                ->where('work_type', 'Rutin')
                ->select('COUNT(DISTINCT ticket_number) as total')
                ->get()
                ->getRowArray()['total'] ?? 0;

            $tech['insidental_requests'] = $db->table('technician_requests')
                ->where('id_technician', $tech['id_user'])
                ->where('work_type', 'Insidental')
                ->select('COUNT(DISTINCT ticket_number) as total')
                ->get()
                ->getRowArray()['total'] ?? 0;

            // Success Rate (Percentage of approved requests out of non-pending ones)
            $completed = $tech['approved_requests'] + $tech['rejected_requests'];
            $tech['success_rate'] = $completed > 0 ? round(($tech['approved_requests'] / $completed) * 100, 1) : 0.0;

            // Overall Score
            $tech['overall_score'] = round(($tech['success_rate'] * 0.6) + (min($tech['approved_requests'] / 8, 1) * 40), 1);
        }

        // Sort technicians by Overall Score descending
        usort($technicians, function($a, $b) {
            return $b['overall_score'] <=> $a['overall_score'];
        });

        return view('request/kpi', [
            'technicians' => $technicians
        ]);
    }

    public function printKpi()
    {
        $db = \Config\Database::connect();
        $technicians = $db->table('users')
            ->where('role', 'teknisi')
            ->get()
            ->getResultArray();

        foreach ($technicians as &$tech) {
            // Total requests submitted (based on unique tickets)
            $tech['total_requests'] = $db->table('technician_requests')
                ->where('id_technician', $tech['id_user'])
                ->select('COUNT(DISTINCT ticket_number) as total')
                ->get()
                ->getRowArray()['total'] ?? 0;

            // Total approved requests (based on unique tickets)
            $tech['approved_requests'] = $db->table('technician_requests')
                ->where('id_technician', $tech['id_user'])
                ->where('status', 'Approved')
                ->select('COUNT(DISTINCT ticket_number) as total')
                ->get()
                ->getRowArray()['total'] ?? 0;

            // Total rejected requests (based on unique tickets)
            $tech['rejected_requests'] = $db->table('technician_requests')
                ->where('id_technician', $tech['id_user'])
                ->where('status', 'Rejected')
                ->select('COUNT(DISTINCT ticket_number) as total')
                ->get()
                ->getRowArray()['total'] ?? 0;

            // Total material length consumed (length of materials in approved requests)
            $tech['material_consumed'] = $db->table('technician_requests')
                ->join('materials', 'materials.id_material = technician_requests.id_material')
                ->where('technician_requests.id_technician', $tech['id_user'])
                ->where('technician_requests.status', 'Approved')
                ->selectSum('materials.length')
                ->get()
                ->getRowArray()['length'] ?? 0.0;

            // Work type distribution: Rutin vs Insidental (based on unique tickets)
            $tech['rutin_requests'] = $db->table('technician_requests')
                ->where('id_technician', $tech['id_user'])
                ->where('work_type', 'Rutin')
                ->select('COUNT(DISTINCT ticket_number) as total')
                ->get()
                ->getRowArray()['total'] ?? 0;

            $tech['insidental_requests'] = $db->table('technician_requests')
                ->where('id_technician', $tech['id_user'])
                ->where('work_type', 'Insidental')
                ->select('COUNT(DISTINCT ticket_number) as total')
                ->get()
                ->getRowArray()['total'] ?? 0;

            // Success Rate (Percentage of approved requests out of non-pending ones)
            $completed = $tech['approved_requests'] + $tech['rejected_requests'];
            $tech['success_rate'] = $completed > 0 ? round(($tech['approved_requests'] / $completed) * 100, 1) : 0.0;

            // Overall Score
            $tech['overall_score'] = round(($tech['success_rate'] * 0.6) + (min($tech['approved_requests'] / 8, 1) * 40), 1);
        }

        // Sort technicians by Overall Score descending
        usort($technicians, function($a, $b) {
            return $b['overall_score'] <=> $a['overall_score'];
        });

        return view('request/print_kpi', [
            'technicians' => $technicians
        ]);
    }
}
