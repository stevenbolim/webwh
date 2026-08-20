<?php

namespace App\Controllers;

use App\Models\MaterialModel;
use CodeIgniter\Controller;

class Materials extends BaseController
{
    protected $materialModel;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        $role = session()->get('role');

        $router = \Config\Services::router();
        $method = $router->methodName();
        $writeMethods = ['create', 'store', 'edit', 'update', 'delete', 'requestMaterial', 'approveRequest', 'rejectRequest', 'importCSV'];
        if (($role === 'manager' || $role === 'teknisi') && in_array($method, $writeMethods)) {
            session()->setFlashdata('error', 'You are not authorized to perform this action.');
            header('Location: /materials');
            exit;
        }
    }

    public function __construct()
    {
        helper(['form', 'filesystem']);
        $this->materialModel = new MaterialModel();
    }

    public function index()
    {
        // Automatically sync SCRAP materials to OBSOLETE status if they are currently AVAILABLE
        $this->materialModel->where('category', 'SCRAP')
            ->where('status', 'AVAILABLE')
            ->set(['status' => 'OBSOLETE'])
            ->update();

        // Automatically sync INSTOK materials to AVAILABLE status if they are currently OBSOLETE
        $this->materialModel->where('category', 'INSTOK')
            ->where('status', 'OBSOLETE')
            ->set(['status' => 'AVAILABLE'])
            ->update();

        $role = session()->get('role');
        $warehouseId = $this->getUserWarehouseId();

        $instokQuery = $this->materialModel->where('category', 'INSTOK')
            ->where('status !=', 'USED')
            ->where('status !=', 'PENDING');
            
        if ($role === 'staff' && $warehouseId !== null) {
            $instokQuery->where('materials.id_warehouse', $warehouseId);
        }

        $instok = $instokQuery->select("materials.*, warehouses.warehouse_name,
                     CASE WHEN year_of_manufacture = '0000' OR year_of_manufacture IS NULL THEN '-' 
                          ELSE year_of_manufacture END as year_of_manufacture,
                     IF(core_capacity = '0' OR core_capacity IS NULL, '-', core_capacity) as core_capacity")
            ->join('warehouses', 'warehouses.id_warehouse = materials.id_warehouse', 'left')
            ->findAll();

        $scrapQuery = $this->materialModel->where('category', 'SCRAP')
            ->where('status !=', 'USED')
            ->where('status !=', 'PENDING');
            
        if ($role === 'staff' && $warehouseId !== null) {
            $scrapQuery->where('materials.id_warehouse', $warehouseId);
        }

        $scrap = $scrapQuery->select("materials.*, warehouses.warehouse_name,
                     CASE WHEN year_of_manufacture = '0000' OR year_of_manufacture IS NULL THEN '-' 
                          ELSE year_of_manufacture END as year_of_manufacture,
                     IF(core_capacity = '0' OR core_capacity IS NULL, '-', core_capacity) as core_capacity")
            ->join('warehouses', 'warehouses.id_warehouse = materials.id_warehouse', 'left')
            ->findAll();

        $db = \Config\Database::connect();
        
        // 1. Get other warehouses' stock (category INSTOK, status AVAILABLE, id_warehouse != user's id_warehouse)
        $otherStock = [];
        if (($role === 'staff' || $role === 'admin') && $warehouseId !== null) {
            $otherStock = $this->materialModel->where('category', 'INSTOK')
                ->where('status', 'AVAILABLE')
                ->where('materials.id_warehouse !=', $warehouseId)
                ->select("materials.*, warehouses.warehouse_name,
                         CASE WHEN year_of_manufacture = '0000' OR year_of_manufacture IS NULL THEN '-' 
                              ELSE year_of_manufacture END as year_of_manufacture,
                         IF(core_capacity = '0' OR core_capacity IS NULL, '-', core_capacity) as core_capacity")
                ->join('warehouses', 'warehouses.id_warehouse = materials.id_warehouse', 'left')
                ->findAll();

            foreach ($otherStock as &$item) {
                $item['is_requested'] = $db->table('material_requests')
                    ->where('id_material', $item['id_material'])
                    ->where('id_requesting_warehouse', $warehouseId)
                    ->where('status', 'Pending')
                    ->countAllResults() > 0;
            }
        }

        // 2. Get incoming requests (permintaan masuk ke gudang kita)
        $incomingRequests = [];
        if ($warehouseId !== null) {
            $incomingRequests = $db->table('material_requests')
                ->select('material_requests.*, materials.material_name, materials.qr_code, materials.material_type, 
                          w_req.warehouse_name as requesting_branch_name, materials.photo')
                ->join('materials', 'materials.id_material = material_requests.id_material', 'left')
                ->join('warehouses w_req', 'w_req.id_warehouse = material_requests.id_requesting_warehouse', 'left')
                ->where('material_requests.id_target_warehouse', $warehouseId)
                ->orderBy("CASE WHEN material_requests.status = 'Pending' THEN 0 ELSE 1 END", "ASC", false)
                ->orderBy("CASE WHEN material_requests.status = 'Pending' THEN material_requests.created_at END", "ASC", false)
                ->orderBy("material_requests.created_at", "DESC", false)
                ->get()
                ->getResultArray();
        }

        // 3. Get sent requests (permintaan yang kita kirim ke gudang lain)
        $sentRequests = [];
        if ($warehouseId !== null) {
            $sentRequests = $db->table('material_requests')
                ->select('material_requests.*, materials.material_name, materials.qr_code, materials.material_type, 
                          w_tar.warehouse_name as target_branch_name, materials.photo')
                ->join('materials', 'materials.id_material = material_requests.id_material', 'left')
                ->join('warehouses w_tar', 'w_tar.id_warehouse = material_requests.id_target_warehouse', 'left')
                ->where('material_requests.id_requesting_warehouse', $warehouseId)
                ->orderBy("CASE WHEN material_requests.status = 'Pending' THEN 0 ELSE 1 END", "ASC", false)
                ->orderBy("CASE WHEN material_requests.status = 'Pending' THEN material_requests.created_at END", "ASC", false)
                ->orderBy("material_requests.created_at", "DESC", false)
                ->get()
                ->getResultArray();
        }

        return view('materials/index', [
            'instok'           => $instok,
            'scrap'            => $scrap,
            'otherStock'       => $otherStock,
            'incomingRequests' => $incomingRequests,
            'sentRequests'     => $sentRequests,
            'title'            => 'Materials'
        ]);
    }

    public function create()
    {
        $catalogModel = new \App\Models\MaterialCatalogModel();
        $catalog = $catalogModel->orderBy('catalog_code', 'ASC')->findAll();
        return view('materials/create', [
            'catalog' => $catalog,
            'title'   => 'Add Material'
        ]);
    }

    public function store()
    {
        $yearInput = trim($this->request->getPost('year_of_manufacture') ?? '');
        if ($yearInput === '-' || $yearInput === '0' || $yearInput === '0000' || $yearInput === '') {
            $_POST['year_of_manufacture'] = '0000';
        }
        $lengthInput = trim($this->request->getPost('length') ?? '');
        if ($lengthInput === '-' || $lengthInput === '0' || $lengthInput === '0.00' || $lengthInput === '') {
            $_POST['length'] = '0.00';
        }
        $coreInput = trim($this->request->getPost('core_capacity') ?? '');
        if ($coreInput === '-' || $coreInput === '0' || $coreInput === '') {
            $_POST['core_capacity'] = '0';
        }

        $qrCode = $this->request->getPost('qr_code');
        $existing = $this->materialModel->where('qr_code', $qrCode)->first();
        
        $qrRule = 'required|is_unique[materials.qr_code]';
        $photoRule = 'uploaded[photo]|is_image[photo]|max_size[photo,2048]|mime_in[photo,image/jpg,image/jpeg,image/gif,image/png]';
        
        if ($existing && $existing['status'] === 'PENDING') {
            $qrRule = 'required|is_unique[materials.qr_code,id_material,' . $existing['id_material'] . ']';
            // Make photo optional if it already exists from INWH
            $photoRule = 'is_image[photo]|max_size[photo,2048]|mime_in[photo,image/jpg,image/jpeg,image/gif,image/png]';
        }

        $rules = [
            'qr_code' => $qrRule,
            'material_name' => 'required',
            'material_type' => 'required|in_list[KU,KD,DC,ODP,ODC,Tiang,Closure]',
            'unit' => 'required',
            'category' => 'required|in_list[INSTOK,SCRAP]',
            'year_of_manufacture' => 'required',
            'length' => 'required',
            'core_capacity' => 'required',
            'photo' => $photoRule,
        ];

        if (! $this->validate($rules)) {
            return view('materials/create', [
                'validation' => $this->validator,
                'title' => 'Add Material'
            ]);
        }

        $img = $this->request->getFile('photo');
        $photoName = null;

        if ($img->isValid() && ! $img->hasMoved()) {
            $photoName = $img->getRandomName();
            try {
                $img->move(FCPATH . 'uploads', $photoName);
                log_message('debug', 'Photo uploaded: ' . $photoName);
            } catch (\Exception $e) {
                log_message('error', 'Failed to upload photo: ' . $e->getMessage());
                return redirect()->back()->with('error', 'Failed to upload photo: ' . $e->getMessage());
            }
        }

        $data = [
            'qr_code' => $this->request->getPost('qr_code'),
            'material_name' => $this->request->getPost('material_name'),
            'material_type' => $this->request->getPost('material_type'),
            'unit' => $this->request->getPost('unit'),
            'category' => $this->request->getPost('category'),
            'year_of_manufacture' => $this->request->getPost('year_of_manufacture'),
            'length' => $this->request->getPost('length'),
            'core_capacity' => $this->request->getPost('core_capacity'),
            'status' => ($this->request->getPost('category') === 'SCRAP') ? 'OBSOLETE' : 'AVAILABLE',
            'id_warehouse' => $this->getUserWarehouseId(),
        ];

        if ($photoName !== null) {
            $data['photo'] = $photoName;
        }

        if ($existing && $existing['status'] === 'PENDING') {
            $data['id_material'] = $existing['id_material'];
        }

        log_message('debug', 'Saving material data: ' . json_encode($data));

        $saved = $this->materialModel->save($data);

        if (!$saved) {
            log_message('error', 'Failed to save material: ' . json_encode($this->materialModel->errors()));
            return redirect()->back()->with('error', 'Failed to save material data');
        }

        return redirect()->to('/materials')->with('success', 'Material added successfully.');
    }

    public function delete($id_material = null)
    {
        try {
            $materialModel = new MaterialModel();

            if ($materialModel->delete($id_material)) {
                return redirect()->to('/materials')
                    ->with('success', 'Material deleted successfully');
            }

            return redirect()->to('/materials')
                ->with('error', 'Failed to delete material');
        } catch (\Exception $e) {
            log_message('error', 'Error deleting material: ' . $e->getMessage());
            return redirect()->to('/materials')
                ->with('error', 'Cannot delete material: It may be referenced by other records');
        }
    }

    public function edit($id_material)
    {
        $material = $this->materialModel->find($id_material);
        if (!$material) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Material not found');
        }
        $catalogModel = new \App\Models\MaterialCatalogModel();
        $catalog = $catalogModel->orderBy('catalog_code', 'ASC')->findAll();
        return view('materials/edit', [
            'material' => $material,
            'catalog'  => $catalog,
            'title'    => 'Edit Material'
        ]);
    }

    public function view($id_material)
    {
        $material = $this->materialModel->builder()
            ->select("materials.*, 
                    IF(year_of_manufacture = '0000' OR year_of_manufacture IS NULL, '-', year_of_manufacture) as year_of_manufacture,
                    IF(core_capacity = '0' OR core_capacity IS NULL, '-', core_capacity) as core_capacity")
            ->where('id_material', $id_material)
            ->get()
            ->getRowArray();

        if (!$material) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Material not found');
        }
        return view('materials/view', ['material' => $material, 'title' => 'Material Details']);
    }

    public function update($id_material)
    {
        $yearInput = trim($this->request->getPost('year_of_manufacture') ?? '');
        if ($yearInput === '-' || $yearInput === '0' || $yearInput === '0000' || $yearInput === '') {
            $_POST['year_of_manufacture'] = '0000';
        }
        $lengthInput = trim($this->request->getPost('length') ?? '');
        if ($lengthInput === '-' || $lengthInput === '0' || $lengthInput === '0.00' || $lengthInput === '') {
            $_POST['length'] = '0.00';
        }
        $coreInput = trim($this->request->getPost('core_capacity') ?? '');
        if ($coreInput === '-' || $coreInput === '0' || $coreInput === '') {
            $_POST['core_capacity'] = '0';
        }

        $material = $this->materialModel->find($id_material);
        if (!$material) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Material not found');
        }

        $rules = [
            'qr_code' => 'required|is_unique[materials.qr_code,id_material,' . $id_material . ']',
            'material_name' => 'required',
            'material_type' => 'required|in_list[KU,KD,DC,ODP,ODC,Tiang,Closure]',
            'unit' => 'required',
            'category' => 'required|in_list[INSTOK,SCRAP]',
            'year_of_manufacture' => 'required',
            'length' => 'required',
            'core_capacity' => 'required',
            'photo' => 'is_image[photo]|max_size[photo,2048]|mime_in[photo,image/jpg,image/jpeg,image/gif,image/png]',
        ];

        if (!$this->validate($rules)) {
            return view('materials/edit', [
                'validation' => $this->validator,
                'material' => $material,
                'title' => 'Edit Material'
            ]);
        }

        $data = [
            'qr_code' => $this->request->getPost('qr_code'),
            'material_name' => $this->request->getPost('material_name'),
            'material_type' => $this->request->getPost('material_type'),
            'unit' => $this->request->getPost('unit'),
            'category' => $this->request->getPost('category'),
            'year_of_manufacture' => $this->request->getPost('year_of_manufacture'),
            'length' => $this->request->getPost('length'),
            'core_capacity' => $this->request->getPost('core_capacity'),
        ];

        // Automatically update status based on category change
        if ($data['category'] === 'SCRAP') {
            if ($material['status'] === 'AVAILABLE' || $material['status'] === 'PENDING') {
                $data['status'] = 'OBSOLETE';
            }
        } else if ($data['category'] === 'INSTOK') {
            if ($material['status'] === 'OBSOLETE' || $material['status'] === 'PENDING') {
                $data['status'] = 'AVAILABLE';
            }
        }

        // Handle photo upload if new photo is provided
        $img = $this->request->getFile('photo');
        if ($img->isValid() && !$img->hasMoved()) {
            if (!empty($material['photo'])) {
                $oldPhotoPath = FCPATH . 'uploads/' . $material['photo'];
                if (is_file($oldPhotoPath)) {
                    unlink($oldPhotoPath);
                }
            }

            $photoName = $img->getRandomName();
            $img->move(FCPATH . 'uploads', $photoName);
            $data['photo'] = $photoName;
        }

        $this->materialModel->update($id_material, $data);

        return redirect()->to('/materials')->with('success', 'Material updated successfully.');
    }

    public function getByQr($qrCode)
    {
        $material = $this->materialModel->where('qr_code', $qrCode)->first();

        if ($material) {
            $db = \Config\Database::connect();
            // Find if there is an older material of the same type in the same warehouse
            $older = $db->table('materials')
                ->where('material_type', $material['material_type'])
                ->where('id_warehouse', $material['id_warehouse'])
                ->where('category', 'INSTOK')
                ->where('status', 'AVAILABLE')
                ->where('created_at <', $material['created_at'])
                ->orderBy('created_at', 'ASC')
                ->get()
                ->getRowArray();

            $fifo_warning = null;
            if ($older) {
                $fifo_warning = [
                    'qr_code' => $older['qr_code'],
                    'created_at' => date('d M Y', strtotime($older['created_at'])),
                    'material_name' => $older['material_name']
                ];
            }

            return $this->response->setJSON([
                'success' => true,
                'material' => $material,
                'fifo_warning' => $fifo_warning
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Material not found'
        ]);
    }

    public function requestMaterial($id_material)
    {
        $material = $this->materialModel->find($id_material);
        if (!$material) {
            return redirect()->to('/materials')->with('error', 'Material not found.');
        }

        $warehouseId = $this->getUserWarehouseId();
        if ($warehouseId === null) {
            return redirect()->to('/materials')->with('error', 'You must be associated with a warehouse to request materials.');
        }

        if ((int)$material['id_warehouse'] === $warehouseId) {
            return redirect()->to('/materials')->with('error', 'You cannot request materials from your own warehouse.');
        }

        $db = \Config\Database::connect();
        $existing = $db->table('material_requests')
            ->where('id_material', $id_material)
            ->where('id_requesting_warehouse', $warehouseId)
            ->where('status', 'Pending')
            ->get()
            ->getRowArray();

        if ($existing) {
            return redirect()->to('/materials')->with('error', 'This material has already been requested by your warehouse.');
        }

        $note = $this->request->getPost('note');
        $priority = $this->request->getPost('priority') ?: 'Medium';

        $db->table('material_requests')->insert([
            'id_material'             => $id_material,
            'id_requesting_warehouse' => $warehouseId,
            'id_target_warehouse'     => $material['id_warehouse'],
            'status'                  => 'Pending',
            'note'                    => $note,
            'priority'                => $priority
        ]);

        return redirect()->to('/materials')->with('success', 'Material request sent successfully.');
    }

    public function approveRequest($id_material_request)
    {
        $db = \Config\Database::connect();
        $request = $db->table('material_requests')->where('id_material_request', $id_material_request)->get()->getRowArray();
        if (!$request) {
            return redirect()->to('/materials')->with('error', 'Request not found.');
        }

        $warehouseId = $this->getUserWarehouseId();
        if (session()->get('role') !== 'admin' && (int)$request['id_target_warehouse'] !== $warehouseId) {
            return redirect()->to('/materials')->with('error', 'You do not have permission to approve this request.');
        }

        $db->table('material_requests')->where('id_material_request', $id_material_request)->update([
            'status' => 'Approved'
        ]);

        // Automatically reject all other pending requests for the same material
        $db->table('material_requests')
            ->where('id_material', $request['id_material'])
            ->where('id_material_request !=', $id_material_request)
            ->where('status', 'Pending')
            ->update([
                'status' => 'Rejected'
            ]);

        return redirect()->to('/materials')->with('success', 'Request approved! You can now ship the material via distribution.');
    }

    public function rejectRequest($id_material_request)
    {
        $db = \Config\Database::connect();
        $request = $db->table('material_requests')->where('id_material_request', $id_material_request)->get()->getRowArray();
        if (!$request) {
            return redirect()->to('/materials')->with('error', 'Request not found.');
        }

        $warehouseId = $this->getUserWarehouseId();
        if (session()->get('role') !== 'admin' && (int)$request['id_target_warehouse'] !== $warehouseId) {
            return redirect()->to('/materials')->with('error', 'You do not have permission to reject this request.');
        }

        $db->table('material_requests')->where('id_material_request', $id_material_request)->update([
            'status' => 'Rejected'
        ]);

        return redirect()->to('/materials')->with('success', 'Request rejected.');
    }

    public function print($id_material)
    {
        $role = session()->get('role');
        if ($role === 'teknisi') {
            session()->setFlashdata('error', 'You are not authorized to perform this action.');
            return redirect()->to('/materials');
        }

        $material = $this->materialModel->select("materials.*, warehouses.warehouse_name,
                     CASE WHEN year_of_manufacture = '0000' OR year_of_manufacture IS NULL THEN '-' 
                          ELSE year_of_manufacture END as year_of_manufacture,
                     IF(core_capacity = '0' OR core_capacity IS NULL, '-', core_capacity) as core_capacity")
            ->join('warehouses', 'warehouses.id_warehouse = materials.id_warehouse', 'left')
            ->find($id_material);

        if (!$material) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Material not found');
        }

        return view('materials/print', ['material' => $material]);
    }

    public function printLabel($id_material)
    {
        $material = $this->materialModel->select("materials.*, warehouses.warehouse_name,
                     CASE WHEN year_of_manufacture = '0000' OR year_of_manufacture IS NULL THEN '-' 
                          ELSE year_of_manufacture END as year_of_manufacture,
                     IF(core_capacity = '0' OR core_capacity IS NULL, '-', core_capacity) as core_capacity")
            ->join('warehouses', 'warehouses.id_warehouse = materials.id_warehouse', 'left')
            ->find($id_material);

        if (!$material) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Material not found');
        }

        return view('materials/print_label', ['material' => $material]);
    }

    public function stockTake()
    {
        $role = session()->get('role');
        $warehouseId = $this->getUserWarehouseId();

        $selectedWarehouseId = $this->request->getGet('warehouse_id');
        if ($selectedWarehouseId !== null) {
            $selectedWarehouseId = (int)$selectedWarehouseId;
        } else {
            $selectedWarehouseId = $warehouseId;
        }

        $type = $this->request->getGet('type');
        if ($type === 'INSTOK' || $type === 'SCRAP') {
            $type = strtoupper($type);
        } else {
            $type = 'ALL';
        }

        $query = $this->materialModel->select("materials.*, warehouses.warehouse_name,
                     CASE WHEN year_of_manufacture = '0000' OR year_of_manufacture IS NULL THEN '-' 
                          ELSE year_of_manufacture END as year_of_manufacture,
                     IF(core_capacity = '0' OR core_capacity IS NULL, '-', core_capacity) as core_capacity")
            ->join('warehouses', 'warehouses.id_warehouse = materials.id_warehouse', 'left')
            ->where('materials.status !=', 'USED')
            ->where('materials.status !=', 'PENDING');

        if ($type !== 'ALL') {
            $query->where('materials.category', $type);
        }

        if ($role === 'staff' && $warehouseId !== null) {
            $query->where('materials.id_warehouse', $warehouseId);
            $selectedWarehouseName = session()->get('warehouse_name') ?: 'Gudang Cabang';
        } else if ($selectedWarehouseId !== null) {
            $query->where('materials.id_warehouse', $selectedWarehouseId);
            $db = \Config\Database::connect();
            $warehouseObj = $db->table('warehouses')->where('id_warehouse', $selectedWarehouseId)->get()->getRowArray();
            $selectedWarehouseName = $warehouseObj ? $warehouseObj['warehouse_name'] : 'Semua Gudang';
        } else {
            $selectedWarehouseName = 'Semua Gudang';
        }

        $materials = $query->findAll();

        return view('materials/stock_take_print', [
            'materials' => $materials,
            'branchName' => $selectedWarehouseName,
            'type' => $type
        ]);
    }
}
