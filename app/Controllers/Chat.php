<?php

namespace App\Controllers;

use App\Models\ChatModel;
use App\Models\UserModel;

class Chat extends BaseController
{
    protected $chatModel;
    protected $userModel;

    public function __construct()
    {
        $this->chatModel = new ChatModel();
        $this->userModel = new UserModel();
    }

    /**
     * GET /chat
     * Renders the chat page
     */
    public function index()
    {
        $userId = session()->get('user_id');
        if (!$userId) {
            return redirect()->to('/login');
        }

        // Get all users except current
        $users = $this->userModel->select('id_user, username, role, warehouse, photo')
                                 ->where('id_user !=', $userId)
                                 ->findAll();

        $unreadCounts = $this->chatModel->getUnreadGroupedBySender($userId);
        
        $db = \Config\Database::connect();
        
        // Enrich user list with last message and unread counts
        foreach ($users as &$u) {
            $lastMsg = $db->table('chats')
                ->where("((id_sender = $userId AND id_receiver = {$u['id_user']}) OR (id_sender = {$u['id_user']} AND id_receiver = $userId))")
                ->orderBy('created_at', 'DESC')
                ->limit(1)
                ->get()
                ->getRowArray();
                
            $u['last_message'] = $lastMsg ? $lastMsg['message'] : '';
            $u['last_message_time'] = $lastMsg ? $lastMsg['created_at'] : '';
            $u['unread_count'] = isset($unreadCounts[$u['id_user']]) ? $unreadCounts[$u['id_user']] : 0;
            
            // Map warehouse name to friendly name
            if ($u['warehouse'] === 'RC') {
                $u['branch_name'] = 'AREA (RC)';
            } else {
                $u['branch_name'] = $u['warehouse'];
            }
        }

        // Sort by last message time DESC so active chats rise to top
        usort($users, function($a, $b) {
            if (empty($a['last_message_time']) && empty($b['last_message_time'])) return 0;
            if (empty($a['last_message_time'])) return 1;
            if (empty($b['last_message_time'])) return -1;
            return strcmp($b['last_message_time'], $a['last_message_time']);
        });

        return view('chat/index', [
            'users' => $users,
            'title' => 'VISTA Chat'
        ]);
    }

    /**
     * GET /chat/getMessages/(:num)
     * Retrieves chat messages and marks them as read
     */
    public function getMessages($receiverId)
    {
        $userId = session()->get('user_id');
        if (!$userId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized'])->setStatusCode(401);
        }

        // Mark incoming messages from this user as read
        $this->chatModel->markAsRead($receiverId, $userId);

        $messages = $this->chatModel->getChatHistory($userId, $receiverId);

        // Format dates nicely
        foreach ($messages as &$msg) {
            $msg['time'] = date('H:i', strtotime($msg['created_at']));
            $msg['date'] = date('d M Y', strtotime($msg['created_at']));
            $msg['is_self'] = ((int)$msg['id_sender'] === (int)$userId);
        }

        return $this->response->setJSON([
            'success' => true,
            'messages' => $messages
        ]);
    }

    /**
     * POST /chat/sendMessage
     * Sends a chat message
     */
    public function sendMessage()
    {
        $userId = session()->get('user_id');
        if (!$userId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized'])->setStatusCode(401);
        }

        $receiverId = $this->request->getPost('receiver_id');
        $message = trim($this->request->getPost('message') ?? '');

        if (empty($receiverId) || empty($message)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Receiver and message are required'])->setStatusCode(400);
        }

        $data = [
            'id_sender' => $userId,
            'id_receiver' => $receiverId,
            'message' => $message,
            'is_read' => 0
        ];

        $insertedId = $this->chatModel->insert($data);
        if ($insertedId) {
            $inserted = $this->chatModel->find($insertedId);
            $inserted['time'] = date('H:i', strtotime($inserted['created_at']));
            $inserted['is_self'] = true;

            return $this->response->setJSON([
                'success' => true,
                'chat' => $inserted
            ]);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Failed to send message'])->setStatusCode(500);
    }

    /**
     * GET /chat/unreadCount
     * Returns total unread messages count for nav badge
     */
    public function unreadCount()
    {
        $userId = session()->get('user_id');
        if (!$userId) {
            return $this->response->setJSON(['unread_count' => 0]);
        }

        $count = $this->chatModel->getUnreadCount($userId);
        return $this->response->setJSON(['unread_count' => $count]);
    }
}
