<?php

namespace App\Models;

use CodeIgniter\Model;

class ChatModel extends Model
{
    protected $table            = 'chats';
    protected $primaryKey       = 'id_chat';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['id_sender', 'id_receiver', 'message', 'is_read', 'created_at'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = ''; // No updated_at in chats

    /**
     * Get chat history between two users in chronological order
     */
    public function getChatHistory($user1, $user2)
    {
        return $this->where("(id_sender = $user1 AND id_receiver = $user2) OR (id_sender = $user2 AND id_receiver = $user1)")
                    ->orderBy('created_at', 'ASC')
                    ->findAll();
    }

    /**
     * Mark all unread messages from a specific sender to a receiver as read
     */
    public function markAsRead($id_sender, $id_receiver)
    {
        return $this->where('id_sender', $id_sender)
                    ->where('id_receiver', $id_receiver)
                    ->where('is_read', 0)
                    ->set(['is_read' => 1])
                    ->update();
    }

    /**
     * Get total unread message count for a user
     */
    public function getUnreadCount($id_user)
    {
        return $this->where('id_receiver', $id_user)
                    ->where('is_read', 0)
                    ->countAllResults();
    }

    /**
     * Get unread message counts for a user grouped by sender
     */
    public function getUnreadGroupedBySender($id_user)
    {
        $db = \Config\Database::connect();
        $query = $db->table('chats')
                    ->select('id_sender, COUNT(*) as count')
                    ->where('id_receiver', $id_user)
                    ->where('is_read', 0)
                    ->groupBy('id_sender')
                    ->get()
                    ->getResultArray();

        $counts = [];
        foreach ($query as $row) {
            $counts[(int)$row['id_sender']] = (int)$row['count'];
        }
        return $counts;
    }
}
