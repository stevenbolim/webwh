<?php

namespace App\Helpers;

class UserDebugHelper
{

    public static function logUserUpdate($userId, $updateData, $result)
    {
        log_message('debug', '==== User Update Debug ====');
        log_message('debug', 'User ID: ' . $userId);
        log_message('debug', 'Update Data: ' . print_r($updateData, true));
        log_message('debug', 'SQL Query: ' . \Config\Database::connect()->getLastQuery());
        log_message('debug', 'Update Result: ' . ($result ? 'Success' : 'Failed'));
        log_message('debug', 'Updated User: ' . print_r(model('UserModel')->find($userId), true));
        log_message('debug', '========================');
    }
}