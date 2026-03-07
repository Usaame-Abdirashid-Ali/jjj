<?php

namespace App\Controllers;

use App\Models\SettingModel;
use App\Models\NotificationModel;

class DashboardController extends BaseController
{
    public function index()
    {
        // role filter already blocks non-admin, but extra safe:
        if (!is_admin()) return redirect()->to('/pos');

        $db = db_connect();

        // KPIs
        $todayStart = date('Y-m-d 00:00:00');
        $todayEnd   = date('Y-m-d 23:59:59');

        $salesToday = (int) $db->table('sales')
            ->where('created_at >=', $todayStart)
            ->where('created_at <=', $todayEnd)
            ->countAllResults();

        $revenueToday = (float) ($db->table('sales')
            ->selectSum('total', 'sum_total')
            ->where('created_at >=', $todayStart)
            ->where('created_at <=', $todayEnd)
            ->get()->getRowArray()['sum_total'] ?? 0);

        $totalOrders = (int) $db->table('sales')->countAllResults();
        $totalProducts = (int) $db->table('products')->where('deleted_at', null)->countAllResults();
        $totalUsers = (int) $db->table('users')->where('deleted_at', null)->countAllResults();

        $settings = (new SettingModel())->getSettingsCached();
        $threshold = (int) ($settings['low_stock_threshold'] ?? 5);

        $lowStockCount = (int) $db->table('products')
            ->where('deleted_at', null)
            ->where('status', 'ACTIVE')
            ->where('stock_qty <', $threshold)
            ->countAllResults();

        // Recent sales table
        $recentSales = $db->table('sales s')
            ->select('s.id, s.total, s.payment_method, s.status, s.created_at, u.name as cashier')
            ->join('users u', 'u.id = s.user_id', 'left')
            ->orderBy('s.created_at', 'DESC')
            ->limit(10)
            ->get()->getResultArray();

        // Notifications
        $notifModel = new NotificationModel();
        $unreadCount = $notifModel->unreadCountForUser(user_id());
        $latestNotifs = $notifModel->latestForUser(user_id(), 5);

        return view('admin/dashboard', [
            'settings'     => $settings,
            'unreadCount'  => $unreadCount,
            'latestNotifs' => $latestNotifs,
            'kpi' => [
                'salesToday'    => $salesToday,
                'revenueToday'  => $revenueToday,
                'totalOrders'   => $totalOrders,
                'totalProducts' => $totalProducts,
                'totalUsers'    => $totalUsers,
                'lowStockCount' => $lowStockCount,
            ],
            'recentSales' => $recentSales
        ]);
    }
}
