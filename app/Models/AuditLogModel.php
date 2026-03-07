<?php

namespace App\Models;

use CodeIgniter\Model;

class AuditLogModel extends Model
{
    protected $table      = 'audit_logs';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'user_id','action','entity','entity_id','ip','user_agent','created_at'
    ];

    public function log(int $userId, string $action, string $entity, ?int $entityId = null): void
    {
        $req = service('request');

        $this->insert([
            'user_id'    => $userId,
            'action'     => $action,
            'entity'     => $entity,
            'entity_id'  => $entityId,
            'ip'         => $req->getIPAddress(),
            'user_agent' => substr((string)$req->getUserAgent(), 0, 255),
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
