<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table      = 'users';
    protected $primaryKey = 'id_user';
    protected $allowedFields = [
        'username',
        'email',
        'password',
        'phone',
        'role',
        'warehouse',
        'photo',
        'reset_token',
        'is_approved'
    ];
    protected $returnType     = 'array';
    protected $useTimestamps  = false;

    public function findByUsername(string $username)
    {
        return $this->where('username', $username)->first();
    }

    public function findByEmail(string $email)
    {
        return $this->where('email', $email)->first();
    }

    public function updateUser($id_user, $data)
    {
        // Convert warehouse value if needed
        if (isset($data['warehouse'])) {
            if ($data['warehouse'] === 'RC') {
                $data['warehouse'] = 'AREA';
            }
        }

        try {
            $result = $this->update($id_user, $data);
            if ($result) {
                return $this->find($id_user);
            }
        } catch (\Exception $e) {
            log_message('error', 'Update failed: ' . $e->getMessage());
        }

        return false;
    }

    // Add method to handle warehouse conversion
    public function beforeInsert(array $data)
    {
        if (isset($data['data']['warehouse']) && $data['data']['warehouse'] === 'RC') {
            $data['data']['warehouse'] = 'AREA';
        }
        return $data;
    }
}
