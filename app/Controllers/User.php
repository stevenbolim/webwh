<?php

namespace App\Controllers;

use App\Models\UserModel;

class User extends BaseController
{
    public function __construct()
    {
        helper(['form']);
    }

    public function index()
    {
        $userModel = new UserModel();
        $data['users'] = $userModel->findAll();
        return view('users/index', $data);
    }

    public function create()
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/users')->with('error', 'Only admins can access this page.');
        }
        return view('users/create');
    }

    public function store()
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/users')->with('error', 'Only admins can perform this action.');
        }

        $rules = [
            'username'  => 'required|min_length[3]|max_length[50]|is_unique[users.username]',
            'email'     => 'required|valid_email|is_unique[users.email]',
            'phone'     => 'required|min_length[10]|max_length[20]',
            'password'  => 'required|min_length[6]',
            'role'      => 'required|in_list[admin,staff,manager,teknisi]',
            'warehouse' => 'required|in_list[RC,AREA,JTN,RMG,PGG,PGB,KRG,PSR,CWA,KLD,PDK,GAN]'
        ];

        if (!$this->validate($rules)) {
            return view('users/create', ['validation' => $this->validator]);
        }

        $userModel = new UserModel();
        $warehouse = $this->request->getPost('warehouse');

        $data = [
            'username'  => $this->request->getPost('username'),
            'email'     => $this->request->getPost('email'),
            'phone'     => $this->request->getPost('phone'),
            'password'  => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'      => $this->request->getPost('role'),
            'warehouse' => $warehouse === 'RC' ? 'AREA' : $warehouse
        ];

        $userModel->save($data);
        return redirect()->to('/users')->with('success', 'User created successfully');
    }

    public function edit($id_user = null)
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/users')->with('error', 'Only admins can access this page.');
        }
        $userModel = new UserModel();
        $data['user'] = $userModel->find($id_user);
        return view('users/edit', $data);
    }

    public function update($id_user = null)
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/users')->with('error', 'Only admins can perform this action.');
        }
        $userModel = new UserModel();

        // Validate warehouse
        $warehouse = $this->request->getPost('warehouse');
        if (empty($warehouse)) {
            return redirect()->back()->with('error', 'Warehouse cannot be empty');
        }

        // Convert RC to AREA if needed
        if ($warehouse == 'RC') {
            $warehouse = 'AREA';
        }

        // Validation rules
        $rules = [
            'username'  => 'required|min_length[3]|max_length[50]|is_unique[users.username,id_user,' . $id_user . ']',
            'email'     => 'required|valid_email|is_unique[users.email,id_user,' . $id_user . ']',
            'phone'     => 'required|min_length[10]|max_length[20]',
            'role'      => 'required|in_list[admin,staff,manager,teknisi]',
            'warehouse' => 'required|in_list[RC,AREA,JTN,RMG,PGG,PGB,KRG,PSR,CWA,KLD,PDK,GAN]',
            'password'  => 'permit_empty|min_length[6]',
            'photo'     => 'permit_empty|is_image[photo]|max_size[photo,2048]|mime_in[photo,image/jpg,image/jpeg,image/png,image/gif]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', $this->validator->listErrors());
        }

        $data = [
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
            'role' => $this->request->getPost('role'),
            'warehouse' => $warehouse
        ];

        $photo = $this->request->getFile('photo');
        if ($photo && $photo->isValid() && !$photo->hasMoved()) {
            $newName = $photo->getRandomName();
            $photo->move(FCPATH . 'uploads', $newName);
            $data['photo'] = $newName;

            // Update session if editing own profile
            if (session()->get('user_id') == $id_user) {
                session()->set('photo', $newName);
            }
        }

        $newPassword = $this->request->getPost('password');
        if (!empty($newPassword)) {
            $data['password'] = password_hash($newPassword, PASSWORD_DEFAULT);
        }

        // Log the update attempt
        log_message('debug', 'Update attempt for user ' . $id_user);

        $updated = $userModel->updateUser($id_user, $data);

        if ($updated) {
            return redirect()->to('/users')->with('success', 'User updated successfully');
        }

        return redirect()->back()->with('error', 'Failed to update user. Please check logs.');
    }

    public function delete($id_user = null)
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/users')->with('error', 'Only admins can perform this action.');
        }
        $userModel = new UserModel();
        $userModel->delete($id_user);
        return redirect()->to('/users')->with('success', 'User deleted successfully');
    }
}
