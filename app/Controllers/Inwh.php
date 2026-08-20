<?php

namespace App\Controllers;

use App\Models\InwhModel;
use App\Models\MaterialModel;
use CodeIgniter\Controller;

class Inwh extends BaseController
{
    protected $inwhModel;
    protected $materialModel;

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
        $writeMethods = ['create', 'store', 'edit', 'update', 'delete'];
        if ($role === 'manager' && in_array($method, $writeMethods)) {
            session()->setFlashdata('error', 'Managers are only allowed to monitor data.');
            header('Location: /inwh');
            exit;
        }
    }

    public function __construct()
    {
        $this->inwhModel = new InwhModel();
        $this->materialModel = new MaterialModel();
        helper(['form']);
    }

    public function create()
    {
        // Ambil data untuk dropdown
        $data['materials'] = $this->materialModel->findAll();

        $catalogModel = new \App\Models\MaterialCatalogModel();
        $data['catalog'] = $catalogModel->orderBy('catalog_code', 'ASC')->findAll();

        $db = \Config\Database::connect();
        $data['warehouses'] = $db->table('warehouses')
            ->select('id_warehouse, warehouse_name')
            ->orderBy('warehouse_name')
            ->get()
            ->getResultArray();

        return view('inwh/create', $data);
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

        $validationRules = [
            'ticket_number' => [
                'rules' => 'required|is_unique[inwh.ticket_number]',
                'errors' => [
                    'required' => 'Ticket number is required',
                    'is_unique' => 'This ticket number has already been used'
                ]
            ],
            'qr_code' => 'required',
            'material_name' => 'required',
            'material_type' => 'required|in_list[KU,KD,DC,ODP,ODC,Tiang,Closure]',
            'unit' => 'required',
            'category' => 'required|in_list[INSTOK,SCRAP]',
            'year_of_manufacture' => 'required',
            'length' => 'required',
            'core_capacity' => 'required',
            'kendala_level' => 'permit_empty|integer|less_than_equal_to[10]|greater_than_equal_to[1]',
            'kendala_text' => 'permit_empty|string',
            'warehouse_asal' => 'permit_empty|integer',
            'photo' => 'uploaded[photo]|max_size[photo,2048]|is_image[photo]|mime_in[photo,image/jpg,image/jpeg,image/gif,image/png]',
        ];

        if (! $this->validate($validationRules)) {
            $catalogModel = new \App\Models\MaterialCatalogModel();
            $catalog = $catalogModel->orderBy('catalog_code', 'ASC')->findAll();

            $db = \Config\Database::connect();
            $warehouses = $db->table('warehouses')
                ->select('id_warehouse, warehouse_name')
                ->orderBy('warehouse_name')
                ->get()
                ->getResultArray();

            $data = [
                'validation' => $this->validator,
                'materials' => $this->materialModel->findAll(),
                'warehouses' => $warehouses,
                'catalog' => $catalog
            ];
            return view('inwh/create', $data);
        }

        $img = $this->request->getFile('photo');
        $photoName = null;

        if ($img->isValid() && ! $img->hasMoved()) {
            $photoName = $img->getRandomName();
            try {
                $img->move(FCPATH . 'uploads', $photoName);
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Failed to upload photo: ' . $e->getMessage());
            }
        }

        // Simpan data material terlebih dahulu
        $materialData = [
            'qr_code' => $this->request->getPost('qr_code'),
            'material_name' => $this->request->getPost('material_name'),
            'material_type' => $this->request->getPost('material_type'),
            'unit' => $this->request->getPost('unit'),
            'category' => $this->request->getPost('category'),
            'year_of_manufacture' => $this->request->getPost('year_of_manufacture'),
            'length' => $this->request->getPost('length'),
            'core_capacity' => $this->request->getPost('core_capacity'),
            'photo' => $photoName,
            'status' => 'PENDING',
            'id_warehouse' => $this->getUserWarehouseId(),
        ];

        $id_material = $this->materialModel->insert($materialData);

        // Simpan data inwh dengan id_material yang baru dibuat
        $inwhData = [
            'ticket_number'       => $this->request->getPost('ticket_number'),
            'id_material'         => $id_material,
            'kendala_level'       => $this->request->getPost('kendala_level'),
            'kendala_text'        => $this->request->getPost('kendala_text'),
            'id_warehouse_asal'   => $this->request->getPost('warehouse_asal'),
        ];

        $this->inwhModel->insert($inwhData);

        // Double Insert: Simpan ke inwh_log sebagai arsip permanen (status: STAGING)
        $db = \Config\Database::connect();
        $db->table('inwh_log')->insert([
            'ticket_number'       => $this->request->getPost('ticket_number'),
            'id_material'         => $id_material,
            'kendala_level'       => $this->request->getPost('kendala_level'),
            'kendala_text'        => $this->request->getPost('kendala_text'),
            'id_warehouse_asal'   => $this->request->getPost('warehouse_asal'),
            'id_warehouse'        => $this->getUserWarehouseId(),
            'status'              => 'STAGING',
            'created_at'          => date('Y-m-d H:i:s')
        ]);

        return redirect()->to('/inwh')->with('success', 'INWH entry created successfully.');
    }

    public function index()
    {
        $builder = $this->inwhModel->builder();
        $builder->select('inwh.*, materials.material_name, materials.material_type, materials.category, 
            materials.qr_code, materials.unit, materials.photo,
            COALESCE(materials.year_of_manufacture, "-") as year_of_manufacture,
            materials.length, materials.core_capacity,
            w_asal.warehouse_name as warehouse_asal_name');
        $builder->join('materials', 'materials.id_material = inwh.id_material', 'left')
            ->join('warehouses w_asal', 'w_asal.id_warehouse = inwh.id_warehouse_asal', 'left')
            ->where('materials.status', 'PENDING');

        $warehouseId = $this->getUserWarehouseId();
        if ($warehouseId !== null) {
            $builder->where('materials.id_warehouse', $warehouseId);
        }

        $data['materials'] = $builder->get()->getResultArray();

        return view('inwh/index', $data);
    }

    public function log()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('inwh_log');
        $builder->select('inwh_log.*, materials.material_name, materials.material_type, materials.category, 
            materials.qr_code, materials.unit, materials.photo,
            COALESCE(materials.year_of_manufacture, "-") as year_of_manufacture,
            materials.length, materials.core_capacity,
            w_asal.warehouse_name as warehouse_asal_name, w_dest.warehouse_name as warehouse_name');
        $builder->join('materials', 'materials.id_material = inwh_log.id_material', 'left');
        $builder->join('warehouses w_asal', 'w_asal.id_warehouse = inwh_log.id_warehouse_asal', 'left');
        $builder->join('warehouses w_dest', 'w_dest.id_warehouse = inwh_log.id_warehouse', 'left');

        $warehouseId = $this->getUserWarehouseId();
        if ($warehouseId !== null) {
            $builder->where('inwh_log.id_warehouse', $warehouseId);
        }

        $builder->orderBy('inwh_log.created_at', 'DESC');
        $data['logs'] = $builder->get()->getResultArray();

        return view('inwh/log', $data);
    }

    public function view($id_inwh)
    {
        $builder = $this->inwhModel->builder();
        $builder->select('inwh.*, materials.material_name, materials.material_type, materials.category, 
            materials.qr_code, materials.unit, materials.photo,
            IF(materials.year_of_manufacture = "0000" OR materials.year_of_manufacture IS NULL, "-", materials.year_of_manufacture) as year_of_manufacture,
            IF(materials.core_capacity = "0" OR materials.core_capacity IS NULL, "-", materials.core_capacity) as core_capacity,
            materials.length, w_asal.warehouse_name as warehouse_asal_name');
        $builder->join('materials', 'materials.id_material = inwh.id_material', 'left');
        $builder->join('warehouses w_asal', 'w_asal.id_warehouse = inwh.id_warehouse_asal', 'left');
        $builder->where('inwh.id_inwh', $id_inwh);
        $inwh = $builder->get()->getRowArray();

        if (!$inwh) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('INWH entry not found');
        }

        $data = [
            'inwh' => $inwh,
            'materials' => $this->materialModel->findAll()
        ];

        return view('inwh/view', $data);
    }

    public function edit($id_inwh)
    {
        $builder = $this->inwhModel->builder();
        $builder->select('inwh.*, materials.material_name, materials.material_type, materials.category, 
            materials.qr_code, materials.unit, materials.photo,
            COALESCE(materials.year_of_manufacture, "") as year_of_manufacture,
            materials.length, materials.core_capacity');
        $builder->join('materials', 'materials.id_material = inwh.id_material', 'left');
        $builder->where('inwh.id_inwh', $id_inwh);
        $inwh = $builder->get()->getRowArray();

        if (!$inwh) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('INWH entry not found');
        }

        $db = \Config\Database::connect();
        $warehouses = $db->table('warehouses')
            ->select('id_warehouse, warehouse_name')
            ->orderBy('warehouse_name')
            ->get()
            ->getResultArray();

        $catalogModel = new \App\Models\MaterialCatalogModel();
        $catalog = $catalogModel->orderBy('catalog_code', 'ASC')->findAll();

        return view('inwh/edit', [
            'inwh' => $inwh,
            'branches' => $warehouses,
            'catalog' => $catalog,
        ]);
    }

    public function update($id_inwh)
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

        $inwh = $this->inwhModel->find($id_inwh);
        if (!$inwh) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('INWH entry not found');
        }

        $validationRules = [
            'ticket_number' => [
                'rules' => 'required|is_unique[inwh.ticket_number,id_inwh,' . $id_inwh . ']',
                'errors' => [
                    'required' => 'Ticket number is required',
                    'is_unique' => 'This ticket number has already been used'
                ]
            ],
            'material_name' => 'required',
            'material_type' => 'required|in_list[KU,KD,DC,ODP,ODC,Tiang,Closure]',
            'unit' => 'required',
            'category' => 'required|in_list[INSTOK,SCRAP]',
            'year_of_manufacture' => 'required',
            'length' => 'required',
            'core_capacity' => 'required',
            'kendala_level' => 'permit_empty|integer|less_than_equal_to[10]|greater_than_equal_to[1]',
            'kendala_text' => 'permit_empty|string',
            'warehouse_asal' => 'permit_empty|integer',
            'photo' => 'permit_empty|max_size[photo,2048]|is_image[photo]|mime_in[photo,image/jpg,image/jpeg,image/gif,image/png]',
        ];

        if (!$this->validate($validationRules)) {
            $builder = $this->inwhModel->builder();
            $builder->select('inwh.*, materials.material_name, materials.material_type, materials.category, 
                materials.qr_code, materials.unit, materials.photo,
                COALESCE(materials.year_of_manufacture, "") as year_of_manufacture,
                materials.length, materials.core_capacity');
            $builder->join('materials', 'materials.id_material = inwh.id_material', 'left');
            $builder->where('inwh.id_inwh', $id_inwh);
            $inwhFull = $builder->get()->getRowArray();

            $db = \Config\Database::connect();
            $warehouses = $db->table('warehouses')
                ->select('id_warehouse, warehouse_name')
                ->orderBy('warehouse_name')
                ->get()
                ->getResultArray();

            $catalogModel = new \App\Models\MaterialCatalogModel();
            $catalog = $catalogModel->orderBy('catalog_code', 'ASC')->findAll();

            return view('inwh/edit', [
                'validation' => $this->validator,
                'inwh' => $inwhFull,
                'branches' => $warehouses,
                'catalog' => $catalog,
            ]);
        }

        // Update material data
        $existingMaterial = $this->materialModel->find($inwh['id_material']);
        $newStatus = $existingMaterial['status'] ?? 'PENDING';
        $newCategory = $this->request->getPost('category');
        
        if ($newCategory === 'SCRAP') {
            if ($newStatus === 'AVAILABLE' || $newStatus === 'PENDING') {
                $newStatus = 'OBSOLETE';
            }
        } elseif ($newCategory === 'INSTOK') {
            if ($newStatus === 'OBSOLETE') {
                $newStatus = 'AVAILABLE';
            }
        }

        $materialData = [
            'material_name' => $this->request->getPost('material_name'),
            'material_type' => $this->request->getPost('material_type'),
            'unit' => $this->request->getPost('unit'),
            'category' => $newCategory,
            'year_of_manufacture' => $this->request->getPost('year_of_manufacture'),
            'length' => $this->request->getPost('length'),
            'core_capacity' => $this->request->getPost('core_capacity'),
            'status' => $newStatus,
        ];

        $img = $this->request->getFile('photo');
        if ($img && $img->isValid() && !$img->hasMoved()) {
            $photoName = $img->getRandomName();
            try {
                $img->move(FCPATH . 'uploads', $photoName);
                
                // Delete old photo if it exists
                if (!empty($existingMaterial['photo'])) {
                    $oldPath = FCPATH . 'uploads/' . $existingMaterial['photo'];
                    if (is_file($oldPath)) {
                        @unlink($oldPath);
                    }
                }
                
                $materialData['photo'] = $photoName;
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Failed to upload photo: ' . $e->getMessage());
            }
        }

        $this->materialModel->update($inwh['id_material'], $materialData);

        // Update INWH data
        $inwhData = [
            'ticket_number'       => $this->request->getPost('ticket_number'),
            'kendala_level'       => $this->request->getPost('kendala_level'),
            'kendala_text'        => $this->request->getPost('kendala_text'),
            'id_warehouse_asal'   => $this->request->getPost('warehouse_asal'),
        ];

        $this->inwhModel->update($id_inwh, $inwhData);

        // Update inwh_log entry if exists
        $db = \Config\Database::connect();
        $db->table('inwh_log')
            ->where('id_material', $inwh['id_material'])
            ->update([
                'ticket_number'       => $this->request->getPost('ticket_number'),
                'kendala_level'       => $this->request->getPost('kendala_level'),
                'kendala_text'        => $this->request->getPost('kendala_text'),
                'id_warehouse_asal'   => $this->request->getPost('warehouse_asal'),
            ]);

        return redirect()->to('/inwh')->with('success', 'INWH entry updated successfully.');
    }

    public function delete($id_inwh)
    {
        $inwh = $this->inwhModel->find($id_inwh);
        if (!$inwh) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('INWH entry not found');
        }

        // Delete photo if exists in materials
        $material = $this->materialModel->find($inwh['id_material']);
        if ($material && !empty($material['photo'])) {
            $filePath = FCPATH . 'uploads/' . $material['photo'];
            if (is_file($filePath)) {
                unlink($filePath);
            }
        }

        // Delete INWH entry
        $this->inwhModel->delete($id_inwh);

        // Delete related material
        $this->materialModel->delete($inwh['id_material']);

        // Delete from inwh_log if exists
        $db = \Config\Database::connect();
        $db->table('inwh_log')->where('id_material', $inwh['id_material'])->delete();

        return redirect()->to('/inwh')->with('success', 'INWH entry deleted successfully.');
    }

    public function print($id_inwh)
    {
        $builder = $this->inwhModel->builder();
        $builder->select('inwh.*, materials.material_name, materials.material_type, materials.category, 
            materials.qr_code, materials.unit, materials.photo,
            COALESCE(materials.year_of_manufacture, "-") as year_of_manufacture,
            materials.length, materials.core_capacity, b.warehouse_name as warehouse_asal_name');
        $builder->join('materials', 'materials.id_material = inwh.id_material', 'left');
        $builder->join('warehouses b', 'b.id_warehouse = inwh.id_warehouse_asal', 'left');
        $builder->where('inwh.id_inwh', $id_inwh);
        $inwh = $builder->get()->getRowArray();

        if (!$inwh) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('INWH entry not found');
        }

        return view('inwh/print', ['inwh' => $inwh]);
    }

    public function printLog($id_inwh_log)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('inwh_log');
        $builder->select('inwh_log.*, materials.material_name, materials.material_type, materials.category, 
            materials.qr_code, materials.unit, materials.photo,
            COALESCE(materials.year_of_manufacture, "-") as year_of_manufacture,
            materials.length, materials.core_capacity,
            w_asal.warehouse_name as warehouse_asal_name, w_dest.warehouse_name as warehouse_name');
        $builder->join('materials', 'materials.id_material = inwh_log.id_material', 'left');
        $builder->join('warehouses w_asal', 'w_asal.id_warehouse = inwh_log.id_warehouse_asal', 'left');
        $builder->join('warehouses w_dest', 'w_dest.id_warehouse = inwh_log.id_warehouse', 'left');
        $builder->where('inwh_log.id_inwh_log', $id_inwh_log);
        $inwh = $builder->get()->getRowArray();

        if (!$inwh) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('INWH log entry not found');
        }

        return view('inwh/print', ['inwh' => $inwh]);
    }

    public function shift($id_inwh)
    {
        $inwh = $this->inwhModel->find($id_inwh);
        if (!$inwh) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('INWH entry not found');
        }

        $pendingMaterial = $this->materialModel->find($inwh['id_material']);
        if (!$pendingMaterial) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Associated material not found');
        }

        $db = \Config\Database::connect();
        try {
            $db->transStart();

            // 1. Check if an active material with the same QR code, category, branch, etc. already exists as AVAILABLE (or OBSOLETE if SCRAP)
            $targetStatus = ($pendingMaterial['category'] === 'SCRAP') ? 'OBSOLETE' : 'AVAILABLE';

            $existingMaterial = $this->materialModel
                ->where('qr_code', $pendingMaterial['qr_code'])
                ->where('id_warehouse', $pendingMaterial['id_warehouse'])
                ->where('category', $pendingMaterial['category'])
                ->where('status', $targetStatus)
                ->first();

            if ($existingMaterial) {
                // Accumulate stock
                $newLength = (float)$existingMaterial['length'] + (float)$pendingMaterial['length'];
                $this->materialModel->update($existingMaterial['id_material'], [
                    'length' => $newLength
                ]);

                // Delete the temporary pending material record
                $db->table('materials')->where('id_material', $pendingMaterial['id_material'])->delete();

                // Update inwh_log to point to the existing material ID
                $db->table('inwh_log')
                    ->where('id_material', $pendingMaterial['id_material'])
                    ->update(['id_material' => $existingMaterial['id_material']]);
            } else {
                // If it doesn't exist, change the pending material's status to AVAILABLE/OBSOLETE
                $this->materialModel->update($pendingMaterial['id_material'], [
                    'status' => $targetStatus
                ]);
            }

            // 2. Delete the inwh record (the temporary rack item)
            $this->inwhModel->delete($inwh['id_inwh']);

            // 3. Update the matching record in the inwh_log to 'MOVED'
            $db->table('inwh_log')
                ->where('id_material', $pendingMaterial['id_material'])
                ->update([
                    'status' => 'MOVED',
                    'updated_at' => date('Y-m-d H:i:s')
                ]);

            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new \Exception('Transaction failed');
            }

            return redirect()->to('/inwh')->with('success', 'Material shifted to Materials page successfully.');

        } catch (\Exception $e) {
            log_message('error', 'Failed to shift material: ' . $e->getMessage());
            return redirect()->to('/inwh')->with('error', 'Failed to shift material: ' . $e->getMessage());
        }
    }

    public function shiftAll()
    {
        $role = session()->get('role');
        if ($role === 'manager') {
            return redirect()->to('/inwh')->with('error', 'Managers are not allowed to perform this action.');
        }

        $warehouseId = $this->getUserWarehouseId();

        $builder = $this->inwhModel->builder();
        $builder->select('inwh.*, materials.qr_code, materials.id_warehouse, materials.category');
        $builder->join('materials', 'materials.id_material = inwh.id_material', 'left')
            ->where('materials.status', 'PENDING');

        if ($warehouseId !== null) {
            $builder->where('materials.id_warehouse', $warehouseId);
        }

        $inwhRecords = $builder->get()->getResultArray();

        if (empty($inwhRecords)) {
            return redirect()->to('/inwh')->with('error', 'No pending inwarehouse materials to shift.');
        }

        $db = \Config\Database::connect();
        try {
            $db->transStart();

            $shiftedCount = 0;
            foreach ($inwhRecords as $inwh) {
                $pendingMaterial = $this->materialModel->find($inwh['id_material']);
                if (!$pendingMaterial) {
                    continue;
                }

                $targetStatus = ($pendingMaterial['category'] === 'SCRAP') ? 'OBSOLETE' : 'AVAILABLE';

                $existingMaterial = $this->materialModel
                    ->where('qr_code', $pendingMaterial['qr_code'])
                    ->where('id_warehouse', $pendingMaterial['id_warehouse'])
                    ->where('category', $pendingMaterial['category'])
                    ->where('status', $targetStatus)
                    ->first();

                if ($existingMaterial) {
                    $newLength = (float)$existingMaterial['length'] + (float)$pendingMaterial['length'];
                    $this->materialModel->update($existingMaterial['id_material'], [
                        'length' => $newLength
                    ]);

                    $db->table('materials')->where('id_material', $pendingMaterial['id_material'])->delete();

                    // Update inwh_log to point to the existing material ID
                    $db->table('inwh_log')
                        ->where('id_material', $pendingMaterial['id_material'])
                        ->update(['id_material' => $existingMaterial['id_material']]);
                } else {
                    $this->materialModel->update($pendingMaterial['id_material'], [
                        'status' => $targetStatus
                    ]);
                }

                $this->inwhModel->delete($inwh['id_inwh']);

                $db->table('inwh_log')
                    ->where('id_material', $pendingMaterial['id_material'])
                    ->update([
                        'status' => 'MOVED',
                        'updated_at' => date('Y-m-d H:i:s')
                    ]);

                $shiftedCount++;
            }

            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new \Exception('Database transaction failed.');
            }

            return redirect()->to('/inwh')->with('success', "Successfully shifted $shiftedCount materials to active inventory.");

        } catch (\Exception $e) {
            log_message('error', 'Failed to shift all materials: ' . $e->getMessage());
            return redirect()->to('/inwh')->with('error', 'Failed to shift materials: ' . $e->getMessage());
        }
    }
}
