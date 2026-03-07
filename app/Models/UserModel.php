<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields = [
        'role_id', 'name', 'email', 'phone', 'address', 'password',
        'status', 'deleted_at', 'created_at', 'updated_at'
    ];

    protected $useTimestamps = false;

    /**
     * Get active user by email with role name joined (Admin/Sales)
     */
    public function getActiveByEmail(string $email): ?array
    {
        return $this->select('users.*, roles.name AS role')
            ->join('roles', 'roles.id = users.role_id', 'left')
            ->where('users.email', $email)
            ->where('users.status', 'ACTIVE')
            ->where('users.deleted_at', null)
            ->first();
    }
}
