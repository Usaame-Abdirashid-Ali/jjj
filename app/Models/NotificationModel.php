<?php

namespace App\Models;

use CodeIgniter\Model;

class NotificationModel extends Model
{
    protected $table      = 'notifications';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['user_id','title','message','type','is_read','created_at'];

    public function unreadCountForUser(int $userId): int
    {
        return (int) $this->groupStart()
                ->where('user_id', $userId)
                ->orWhere('user_id', null)   // broadcast
            ->groupEnd()
            ->where('is_read', 0)
            ->countAllResults();
    }

    public function latestForUser(int $userId, int $limit = 5): array
    {
        return $this->groupStart()
                ->where('user_id', $userId)
                ->orWhere('user_id', null)
            ->groupEnd()
            ->orderBy('created_at', 'DESC')
            ->findAll($limit);
    }
}
