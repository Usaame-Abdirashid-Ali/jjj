<?php

namespace App\Controllers;

use App\Models\SettingModel;
use App\Models\NotificationModel;
use App\Models\AuditLogModel;
use Dompdf\Dompdf;
use Dompdf\Options;

class SalesController extends BaseController
{
    private array $allowedStatuses = ['PENDING','PROCESSING','SHIPPED','DELIVERED','CANCELLED','REFUNDED'];

    public function index()
    {
        if (!is_admin()) return redirect()->to('/pos');

        $settings = (new SettingModel())->getSettingsCached();
        $notif = new NotificationModel();
        $unreadCount = $notif->unreadCountForUser(user_id());
        $latestNotifs = $notif->latestForUser(user_id(), 5);

        $q = trim((string)$this->request->getGet('q'));
        $page = (int)($this->request->getGet('page') ?? 1);
        $perPage = 10;

        $db = db_connect();
        $builder = $db->table('sales s')
            ->select('s.id, s.total, s.payment_method, s.status, s.created_at, u.name as cashier')
            ->join('users u', 'u.id = s.user_id', 'left');

        if ($q !== '') {
            $builder->groupStart()
                ->like('s.id', $q)
                ->orLike('u.name', $q)
                ->orLike('s.status', $q)
                ->orLike('s.payment_method', $q)
            ->groupEnd();
        }

        $total = (clone $builder)->countAllResults(false);

        $rows = $builder->orderBy('s.created_at', 'DESC')
            ->limit($perPage, ($page - 1) * $perPage)
            ->get()->getResultArray();

        $pager = service('pager');
        $pager->setPath('admin/sales');
        $links = $pager->makeLinks($page, $perPage, $total);

        return view('admin/sales/index', [
            'title' => 'Sales',
            'settings' => $settings,
            'unreadCount' => $unreadCount,
            'latestNotifs' => $latestNotifs,
            'rows' => $rows,
            'q' => $q,
            'links' => $links,
        ]);
    }

    public function view($id)
    {
        if (!is_admin()) return redirect()->to('/pos');

        $id = (int)$id;
        $db = db_connect();

        $sale = $db->table('sales s')
            ->select('s.*, u.name as cashier, u.email as cashier_email')
            ->join('users u', 'u.id = s.user_id', 'left')
            ->where('s.id', $id)
            ->get()->getRowArray();

        if (!$sale) return redirect()->to('/admin/sales')->with('error', 'Sale not found.');

        $items = $db->table('sale_items si')
            ->select('si.*, p.name as product_name, p.sku as product_sku')
            ->join('products p', 'p.id = si.product_id', 'left')
            ->where('si.sale_id', $id)
            ->get()->getResultArray();

        $settings = (new SettingModel())->getSettingsCached();
        $notif = new NotificationModel();
        $unreadCount = $notif->unreadCountForUser(user_id());
        $latestNotifs = $notif->latestForUser(user_id(), 5);

        return view('admin/sales/view', [
            'title' => 'Sale #' . $id,
            'settings' => $settings,
            'unreadCount' => $unreadCount,
            'latestNotifs' => $latestNotifs,
            'sale' => $sale,
            'items' => $items,
            'allowedStatuses' => $this->allowedStatuses,
        ]);
    }

    public function updateStatus($id)
    {
        if (!is_admin()) return redirect()->to('/pos');

        $id = (int)$id;
        $status = strtoupper(trim((string)$this->request->getPost('status')));

        if (!in_array($status, $this->allowedStatuses, true)) {
            return redirect()->back()->with('error', 'Invalid status.');
        }

        $db = db_connect();

        $sale = $db->table('sales')->where('id', $id)->get()->getRowArray();
        if (!$sale) return redirect()->to('/admin/sales')->with('error', 'Sale not found.');

        $old = (string)$sale['status'];
        if ($old === $status) {
            return redirect()->back()->with('success', 'No change (same status).');
        }

        $db->table('sales')->where('id', $id)->update([
            'status' => $status
        ]);

        // Notification (broadcast)
        $db->table('notifications')->insert([
            'user_id' => null,
            'title' => 'Order Status Changed',
            'message' => "Sale #{$id} status changed: {$old} → {$status}",
            'type' => 'ORDER_STATUS',
            'is_read' => 0,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        (new AuditLogModel())->log(user_id(), 'UPDATE', 'SALE_STATUS', $id);

        return redirect()->back()->with('success', 'Status updated successfully.');
    }

    public function invoicePdf($id)
    {
        if (!is_admin()) return redirect()->to('/pos');

        $id = (int)$id;
        $db = db_connect();

        $sale = $db->table('sales s')
            ->select('s.*, u.name as cashier, u.email as cashier_email')
            ->join('users u', 'u.id = s.user_id', 'left')
            ->where('s.id', $id)
            ->get()->getRowArray();

        if (!$sale) return redirect()->to('/admin/sales')->with('error', 'Sale not found.');

        $items = $db->table('sale_items si')
            ->select('si.*, p.name as product_name, p.sku as product_sku')
            ->join('products p', 'p.id = si.product_id', 'left')
            ->where('si.sale_id', $id)
            ->get()->getResultArray();

        $settings = (new SettingModel())->getSettingsCached();

        $html = view('exports/invoice_pdf', [
            'settings' => $settings,
            'sale' => $sale,
            'items' => $items,
        ]);

        $options = new Options();
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $filename = "invoice_sale_{$id}.pdf";
        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="'.$filename.'"')
            ->setBody($dompdf->output());
    }
}
