<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class Users extends Controller
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        helper(['form']);
    }

    public function index()
    {
        $data['users'] = $this->userModel->findAll();
        return view('users/index', $data);
    }

    public function create()
    {
        return view('users/create');
    }

    public function store()
    {
        $rules = [
            'username'  => 'required|min_length[3]|max_length[50]|is_unique[users.username]',
            'email'     => 'required|valid_email|is_unique[users.email]',
            'phone'     => 'required|min_length[10]|max_length[20]',
            'password'  => 'required|min_length[6]',
            'role'      => 'required|in_list[admin,staff,manager,teknisi]',
            'warehouse' => 'required|in_list[RC,AREA,JTN,RMG,PGG,PGB,KRG,PSR,CWA,KLD,PDK,GAN]'
        ];

        if (! $this->validate($rules)) {
            return view('users/create', ['validation' => $this->validator]);
        }

        $this->userModel->insert([
            'username'  => $this->request->getPost('username'),
            'email'     => $this->request->getPost('email'),
            'phone'     => $this->request->getPost('phone'),
            'password'  => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'      => $this->request->getPost('role'),
            'warehouse' => $this->request->getPost('warehouse')
        ]);

        return redirect()->to('/users')->with('success', 'User added successfully.');
    }

    public function edit($id_user)
    {
        $user = $this->userModel->find($id_user);
        if (!$user) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('User not found');
        }
        return view('users/edit', ['user' => $user]);
    }

    public function update($id_user)
    {
        $user = $this->userModel->find($id_user);
        if (!$user) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('User not found');
        }

        $rules = [
            'username'  => 'required|min_length[3]|max_length[50]|is_unique[users.username,id_user,' . $id_user . ']',
            'email'     => 'required|valid_email|is_unique[users.email,id_user,' . $id_user . ']',
            'phone'     => 'required|min_length[10]|max_length[20]',
            'role'      => 'required|in_list[admin,staff,manager,teknisi]',
            'warehouse' => 'required|in_list[RC,AREA,JTN,RMG,PGG,PGB,KRG,PSR,CWA,KLD,PDK,GAN]',
            'photo'     => 'permit_empty|is_image[photo]|max_size[photo,2048]|mime_in[photo,image/jpg,image/jpeg,image/png,image/gif]'
        ];

        if (!$this->validate($rules)) {
            return view('users/edit', [
                'validation' => $this->validator,
                'user' => $user
            ]);
        }

        try {
            $db = \Config\Database::connect();

            $data = [
                'username' => $this->request->getPost('username'),
                'email' => $this->request->getPost('email'),
                'phone' => $this->request->getPost('phone'),
                'role' => $this->request->getPost('role'),
                'warehouse' => $this->request->getPost('warehouse')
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

            // Debug before update
            log_message('error', 'Updating user: ' . $id_user);
            log_message('error', 'Update data: ' . print_r($data, true));

            // Direct database update
            $result = $db->table('users')
                ->where('id_user', $id_user)
                ->update($data);

            if ($result === false) {
                throw new \Exception($db->error()['message']);
            }

            // Verify the update
            $updatedUser = $db->table('users')->where('id_user', $id_user)->get()->getRowArray();
            log_message('error', 'Updated user data: ' . print_r($updatedUser, true));

            return redirect()->to('/users')->with('success', 'User updated successfully.');
        } catch (\Exception $e) {
            log_message('error', 'Update error: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Failed to update user: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function delete($id_user)
    {
        $user = $this->userModel->find($id_user);
        if (!$user) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('User not found');
        }

        $this->userModel->delete($id_user);
        return redirect()->to('/users')->with('success', 'User deleted successfully.');
    }
}
