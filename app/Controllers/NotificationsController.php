<?php

namespace App\Controllers;

use App\Models\NotificationModel;
use App\Models\SettingModel;
use App\Models\AuditLogModel;

class NotificationsController extends BaseController
{
    public function index()
    {
        $settings = (new SettingModel())->getSettingsCached();
        $notifModel = new NotificationModel();

        $unreadCount = $notifModel->unreadCountForUser(user_id());
        $latestNotifs = $notifModel->latestForUser(user_id(), 5);

        $page = (int) ($this->request->getGet('page') ?? 1);
        $perPage = 12;

        $db = db_connect();

        $builder = $db->table('notifications')
            ->groupStart()
                ->where('user_id', user_id())
                ->orWhere('user_id', null)
            ->groupEnd()
            ->orderBy('created_at', 'DESC');

        $total = (clone $builder)->countAllResults(false);

        $rows = $builder
            ->limit($perPage, ($page - 1) * $perPage)
            ->get()
            ->getResultArray();

        $pager = service('pager');
        $pager->setPath('notifications');
        $links = $pager->makeLinks($page, $perPage, $total);

        return view('notifications/index', [
            'title'        => 'Notifications',
            'settings'     => $settings,
            'unreadCount'  => $unreadCount,
            'latestNotifs' => $latestNotifs,
            'rows'         => $rows,
            'links'        => $links,
        ]);
    }

    public function markRead($id)
    {
        $id = (int) $id;

        $db = db_connect();

        $row = $db->table('notifications')
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if (!$row) {
            return redirect()->back()->with('error', 'Notification not found.');
        }

        $uid = $row['user_id'];

        if (!($uid === null || (int) $uid === (int) user_id())) {
            return redirect()->back()->with('error', 'Not allowed.');
        }

        $db->table('notifications')
            ->where('id', $id)
            ->update(['is_read' => 1]);

        (new AuditLogModel())->log(user_id(), 'UPDATE', 'NOTIFICATION_READ', $id);

        return redirect()->back()->with('success', 'Marked as read.');
    }

    public function markAllRead()
    {
        $db = db_connect();

        $db->table('notifications')
            ->groupStart()
                ->where('user_id', user_id())
                ->orWhere('user_id', null)
            ->groupEnd()
            ->update(['is_read' => 1]);

        (new AuditLogModel())->log(user_id(), 'UPDATE', 'NOTIFICATION_READ_ALL', null);

        return redirect()->back()->with('success', 'All notifications marked as read.');
    }

    public function delete($id)
    {
        $id = (int) $id;

        $db = db_connect();

        $row = $db->table('notifications')
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if (!$row) {
            return redirect()->back()->with('error', 'Notification not found.');
        }

        $uid = $row['user_id'];

        if (!($uid === null || (int) $uid === (int) user_id())) {
            return redirect()->back()->with('error', 'Not allowed.');
        }

        $db->table('notifications')
            ->where('id', $id)
            ->delete();

        (new AuditLogModel())->log(user_id(), 'DELETE', 'NOTIFICATION', $id);

        return redirect()->back()->with('success', 'Notification deleted.');
    }
}