<?php

namespace App\Controllers;

use App\Models\SettingModel;
use App\Models\NotificationModel;

class ReportsController extends BaseController
{
    public function sales()
    {
        if (!is_admin()) return redirect()->to('/pos');

        $settings = (new SettingModel())->getSettingsCached();
        $notif = new NotificationModel();
        $unreadCount = $notif->unreadCountForUser(user_id());
        $latestNotifs = $notif->latestForUser(user_id(), 5);

        // date range defaults (last 7 days)
        $from = (string)($this->request->getGet('from') ?? date('Y-m-d', strtotime('-6 days')));
        $to   = (string)($this->request->getGet('to')   ?? date('Y-m-d'));

        // make safe boundaries
        $fromDT = $from . ' 00:00:00';
        $toDT   = $to   . ' 23:59:59';

        $db = db_connect();

        $rows = $db->table('sales s')
            ->select('s.id, s.total, s.payment_method, s.status, s.created_at, u.name as cashier')
            ->join('users u', 'u.id = s.user_id', 'left')
            ->where('s.created_at >=', $fromDT)
            ->where('s.created_at <=', $toDT)
            ->orderBy('s.created_at', 'DESC')
            ->get()->getResultArray();

        $summary = $db->table('sales')
            ->selectCount('id', 'orders')
            ->selectSum('total', 'revenue')
            ->where('created_at >=', $fromDT)
            ->where('created_at <=', $toDT)
            ->get()->getRowArray();

        $orders = (int)($summary['orders'] ?? 0);
        $revenue = (float)($summary['revenue'] ?? 0);

        return view('admin/reports/sales', [
            'title' => 'Sales Report',
            'settings' => $settings,
            'unreadCount' => $unreadCount,
            'latestNotifs' => $latestNotifs,
            'from' => $from,
            'to' => $to,
            'rows' => $rows,
            'orders' => $orders,
            'revenue' => $revenue,
        ]);
    }

    public function lowStock()
    {
        if (!is_admin()) return redirect()->to('/pos');

        $settings = (new SettingModel())->getSettingsCached();
        $threshold = (int)($settings['low_stock_threshold'] ?? 5);

        $notif = new NotificationModel();
        $unreadCount = $notif->unreadCountForUser(user_id());
        $latestNotifs = $notif->latestForUser(user_id(), 5);

        $db = db_connect();

        $rows = $db->table('products p')
            ->select('p.id, p.name, p.sku, p.stock_qty, p.price, c.name as category_name')
            ->join('categories c', 'c.id = p.category_id', 'left')
            ->where('p.deleted_at', null)
            ->where('p.status', 'ACTIVE')
            ->where('p.stock_qty <', $threshold)
            ->orderBy('p.stock_qty', 'ASC')
            ->get()->getResultArray();

        return view('admin/reports/low_stock', [
            'title' => 'Low Stock Report',
            'settings' => $settings,
            'unreadCount' => $unreadCount,
            'latestNotifs' => $latestNotifs,
            'threshold' => $threshold,
            'rows' => $rows,
        ]);
    }
}
