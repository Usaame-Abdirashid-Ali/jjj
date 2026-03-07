<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingModel extends Model
{
    protected $table      = 'settings';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'company_name',
        'currency',
        'low_stock_threshold',
        'receipt_footer',
        'logo',
        'updated_at'
    ];

    protected $useTimestamps = false;

    /**
     * Get settings with caching (5 minutes)
     */
    public function getSettingsCached(): array
    {
        $cacheKey = 'msms_settings';
        $cache = cache();

        $data = $cache->get($cacheKey);
        if ($data) {
            return $data;
        }

        $row = $this->where('id', 1)->first();

        if (!$row) {
            $row = [
                'id' => 1,
                'company_name' => 'Mobile Store POS',
                'currency' => 'USD',
                'low_stock_threshold' => 5,
                'receipt_footer' => '',
                'logo' => null,
            ];
        }

        $cache->save($cacheKey, $row, 300); // Cache for 5 minutes

        return $row;
    }

    /**
     * Clear settings cache
     */
    public function clearCache(): void
    {
        cache()->delete('msms_settings');
    }
}
