<?php

namespace App\Controllers;

use App\Models\WarehouseModel;
use CodeIgniter\Controller;

class Warehouses extends BaseController
{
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
        $writeMethods = ['create', 'store', 'edit', 'update', 'delete'];
        if ($role === 'manager' && in_array($method, $writeMethods)) {
            session()->setFlashdata('error', 'Managers are only allowed to monitor data.');
            header('Location: /warehouses');
            exit;
        }
    }

    public function __construct()
    {
        $this->warehouseModel = new WarehouseModel();
        helper(['form']);
    }

    public function index()
    {
        $data['warehouses'] = $this->warehouseModel->findAll();
        return view('warehouses/index', $data);
    }

    public function create()
    {
        return view('warehouses/create');
    }

    public function store()
    {
        $rules = [
            'warehouse_name' => 'required|is_unique[warehouses.warehouse_name]'
        ];

        if (! $this->validate($rules)) {
            return view('warehouses/create', [
                'validation' => $this->validator
            ]);
        }

        $this->warehouseModel->insert([
            'warehouse_name' => $this->request->getPost('warehouse_name'),
            'address'     => $this->request->getPost('address'),
            'google_maps_link' => $this->request->getPost('google_maps_link'),
            'latitude'    => $this->request->getPost('latitude'),
            'longitude'   => $this->request->getPost('longitude')
        ]);

        return redirect()->to('/warehouses')->with('success', 'Warehouse added successfully.');
    }

    public function edit($id_warehouse)
    {
        $warehouse = $this->warehouseModel->find($id_warehouse);
        if (!$warehouse) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Warehouse not found');
        }
        return view('warehouses/edit', ['warehouse' => $warehouse]);
    }

    public function update($id_warehouse)
    {
        $rules = [
            'warehouse_name' => 'required|is_unique[warehouses.warehouse_name,id_warehouse,' . $id_warehouse . ']'
        ];

        if (! $this->validate($rules)) {
            return view('warehouses/edit', [
                'validation' => $this->validator,
                'warehouse' => $this->warehouseModel->find($id_warehouse)
            ]);
        }

        $this->warehouseModel->update($id_warehouse, [
            'warehouse_name' => $this->request->getPost('warehouse_name'),
            'address'     => $this->request->getPost('address'),
            'google_maps_link' => $this->request->getPost('google_maps_link'),
            'latitude'    => $this->request->getPost('latitude'),
            'longitude'   => $this->request->getPost('longitude')
        ]);

        return redirect()->to('/warehouses')->with('success', 'Warehouse updated successfully.');
    }

    public function delete($id_warehouse)
    {
        $this->warehouseModel->delete($id_warehouse);
        return redirect()->to('/warehouses')->with('success', 'Warehouse deleted successfully.');
    }
}