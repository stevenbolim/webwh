<?php

namespace App\Controllers;

use App\Models\UserModel;

class Profile extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $userId = session()->get('user_id');

        // Get complete user data from database using UserModel
        $userData = $this->userModel->where('username', session()->get('username'))->first();

        if (!$userData) {
            return redirect()->to('/login')->with('error', 'User profile not found');
        }

        $data = [
            'title' => 'My Profile',
            'user' => $userData  // Pass complete user data to view
        ];

        return view('profile/index', $data);
    }

    public function updatePassword()
    {
        $userId = session()->get('user_id');
        if (!$userId) {
            return redirect()->to('/login');
        }

        $rules = [
            'current_password' => 'required',
            'new_password' => 'required|min_length[6]',
            'confirm_password' => 'required|matches[new_password]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', 'Validation failed: ' . implode(', ', $this->validator->getErrors()));
        }

        $user = $this->userModel->find($userId);
        $currentPassword = $this->request->getPost('current_password');

        if (!password_verify($currentPassword, $user['password'])) {
            return redirect()->back()->with('error', 'Current password is incorrect.');
        }

        $newPassword = $this->request->getPost('new_password');
        
        $db = \Config\Database::connect();
        $db->table('users')->where('id_user', $userId)->update([
            'password' => password_hash($newPassword, PASSWORD_DEFAULT)
        ]);

        return redirect()->back()->with('success', 'Password updated successfully!');
    }

    public function updatePhoto()
    {
        $userId = session()->get('user_id');
        if (!$userId) {
            return redirect()->to('/login');
        }

        $photo = $this->request->getFile('photo');

        if (!$photo || !$photo->isValid() || $photo->hasMoved()) {
            return redirect()->back()->with('error', 'No valid photo uploaded.');
        }

        // Validate image type & size (max 2MB)
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!in_array($photo->getMimeType(), $allowedTypes)) {
            return redirect()->back()->with('error', 'Only JPG, PNG, GIF, WEBP images are allowed.');
        }
        if ($photo->getSize() > 2 * 1024 * 1024) {
            return redirect()->back()->with('error', 'Photo size must be under 2MB.');
        }

        // Move to uploads folder
        $uploadPath = FCPATH . 'uploads';
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        $newName = 'user_' . $userId . '_' . time() . '.' . $photo->getExtension();
        $photo->move($uploadPath, $newName);

        // Delete old photo if exists
        $user = $this->userModel->find($userId);
        if (!empty($user['photo'])) {
            $oldPath = $uploadPath . '/' . $user['photo'];
            if (file_exists($oldPath)) {
                unlink($oldPath);
            }
        }

        // Update DB
        $this->userModel->update($userId, ['photo' => $newName]);

        // Refresh session photo
        session()->set('photo', $newName);

        return redirect()->back()->with('success', 'Profile photo updated successfully!');
    }

    public function printIdCard()
    {
        $userId = session()->get('user_id');
        $userData = $this->userModel->find($userId);

        if (!$userData) {
            return redirect()->to('/login')->with('error', 'User profile not found');
        }

        return view('profile/print_id_card', ['user' => $userData]);
    }
}
