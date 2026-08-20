<?php

namespace App\Controllers;

use App\Models\MaterialCatalogModel;
use CodeIgniter\Controller;

class Catalog extends BaseController
{
    protected $catalogModel;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        $role = session()->get('role');

        // Only allow admin and manager to edit catalog items
        $router = \Config\Services::router();
        $method = $router->methodName();
        $writeMethods = ['create', 'store', 'edit', 'update', 'delete'];
        if (($role === 'manager' || $role === 'teknisi' || $role === 'staff') && in_array($method, $writeMethods)) {
            session()->setFlashdata('error', 'You are not authorized to perform this action.');
            header('Location: /catalog');
            exit;
        }
    }

    public function __construct()
    {
        helper(['form', 'filesystem']);
        $this->catalogModel = new MaterialCatalogModel();
    }

    public function index()
    {
        $catalogItems = $this->catalogModel->orderBy('catalog_code', 'ASC')->findAll();

        return view('catalog/index', [
            'catalogItems' => $catalogItems,
            'title'        => 'Katalog Material'
        ]);
    }

    public function create()
    {
        return view('catalog/create', ['title' => 'Tambah Katalog Material']);
    }

    public function store()
    {
        $rules = [
            'catalog_code'  => 'required|is_unique[material_catalog.catalog_code]',
            'material_name' => 'required',
            'material_type' => 'required|in_list[KU,KD,DC,ODP,ODC,Tiang,Closure]',
            'unit'          => 'required',
            'core_capacity' => 'required',
        ];

        if (! $this->validate($rules)) {
            return view('catalog/create', [
                'validation' => $this->validator,
                'title'      => 'Tambah Katalog Material'
            ]);
        }

        $data = [
            'catalog_code'  => trim($this->request->getPost('catalog_code')),
            'material_name' => trim($this->request->getPost('material_name')),
            'material_type' => $this->request->getPost('material_type'),
            'unit'          => trim($this->request->getPost('unit')),
            'core_capacity' => trim($this->request->getPost('core_capacity')),
            'created_at'    => date('Y-m-d H:i:s'),
        ];

        $this->catalogModel->save($data);

        return redirect()->to('/catalog')->with('success', 'Katalog material berhasil ditambahkan.');
    }

    public function edit($id_catalog)
    {
        $item = $this->catalogModel->find($id_catalog);
        if (!$item) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Katalog material tidak ditemukan');
        }
        return view('catalog/edit', [
            'item'  => $item,
            'title' => 'Ubah Katalog Material'
        ]);
    }

    public function update($id_catalog)
    {
        $item = $this->catalogModel->find($id_catalog);
        if (!$item) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Katalog material tidak ditemukan');
        }

        $rules = [
            'catalog_code'  => 'required|is_unique[material_catalog.catalog_code,id_catalog,' . $id_catalog . ']',
            'material_name' => 'required',
            'material_type' => 'required|in_list[KU,KD,DC,ODP,ODC,Tiang,Closure]',
            'unit'          => 'required',
            'core_capacity' => 'required',
        ];

        if (!$this->validate($rules)) {
            return view('catalog/edit', [
                'validation' => $this->validator,
                'item'       => $item,
                'title'      => 'Ubah Katalog Material'
            ]);
        }

        $data = [
            'catalog_code'  => trim($this->request->getPost('catalog_code')),
            'material_name' => trim($this->request->getPost('material_name')),
            'material_type' => $this->request->getPost('material_type'),
            'unit'          => trim($this->request->getPost('unit')),
            'core_capacity' => trim($this->request->getPost('core_capacity')),
        ];

        $this->catalogModel->update($id_catalog, $data);

        return redirect()->to('/catalog')->with('success', 'Katalog material berhasil diperbarui.');
    }

    public function delete($id_catalog)
    {
        $item = $this->catalogModel->find($id_catalog);
        if (!$item) {
            return redirect()->to('/catalog')->with('error', 'Katalog material tidak ditemukan.');
        }

        $this->catalogModel->delete($id_catalog);
        return redirect()->to('/catalog')->with('success', 'Katalog material berhasil dihapus.');
    }

    /**
     * API JSON Endpoint for Autocomplete/Autofill
     */
    public function getDetail($code)
    {
        $item = $this->catalogModel->where('catalog_code', $code)->first();

        if ($item) {
            return $this->response->setJSON([
                'success' => true,
                'data'    => $item
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Detail katalog tidak ditemukan'
        ]);
    }
}
