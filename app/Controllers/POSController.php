<?php

namespace App\Controllers;

use App\Models\SettingModel;
use App\Models\NotificationModel;

class POSController extends BaseController
{
    public function index()
    {
        $settings = (new SettingModel())->getSettingsCached();

        $notifModel = new NotificationModel();
        $unreadCount = $notifModel->unreadCountForUser(user_id());
        $latestNotifs = $notifModel->latestForUser(user_id(), 5);

        $cart = session()->get('cart') ?? [];
        [$subtotal, $totalQty] = $this->cartTotals($cart);

        return view('pos/index', [
            'settings'      => $settings,
            'cart'          => $cart,
            'subtotal'      => $subtotal,
            'totalQty'      => $totalQty,
            'unreadCount'   => $unreadCount,
            'latestNotifs'  => $latestNotifs,
        ]);
    }

    public function search()
    {
        $q = trim((string) $this->request->getGet('q'));

        if ($q === '') {
            return $this->response->setJSON([]);
        }

        $db = db_connect();

        $rows = $db->table('products p')
            ->select('p.id, p.sku, p.barcode, p.name, p.price, p.stock_qty, c.name as category')
            ->join('categories c', 'c.id = p.category_id', 'left')
            ->where('p.deleted_at', null)
            ->where('p.status', 'ACTIVE')
            ->groupStart()
                ->like('p.name', $q)
                ->orLike('p.sku', $q)
                ->orLike('p.barcode', $q)
            ->groupEnd()
            ->orderBy('p.name', 'ASC')
            ->limit(20)
            ->get()
            ->getResultArray();

        return $this->response->setJSON($rows);
    }

    public function addToCart()
    {
        $pid = (int) $this->request->getPost('product_id');
        $qty = (int) $this->request->getPost('qty');

        if ($pid <= 0) {
            return $this->jsonFail('Invalid product.');
        }

        if ($qty <= 0) {
            $qty = 1;
        }

        $db = db_connect();

        $p = $db->table('products')
            ->select('id, sku, name, price, stock_qty, status, deleted_at')
            ->where('id', $pid)
            ->get()
            ->getRowArray();

        if (!$p || $p['deleted_at'] !== null || $p['status'] !== 'ACTIVE') {
            return $this->jsonFail('Product not available.');
        }

        $cart = session()->get('cart') ?? [];

        $currentQty = (int) ($cart[$pid]['qty'] ?? 0);
        $newQty = $currentQty + $qty;

        if ($newQty > (int) $p['stock_qty']) {
            return $this->jsonFail('Not enough stock. Available: ' . (int) $p['stock_qty']);
        }

        $cart[$pid] = [
            'product_id' => (int) $p['id'],
            'sku'        => (string) $p['sku'],
            'name'       => (string) $p['name'],
            'price'      => (float) $p['price'],
            'qty'        => (int) $newQty,
        ];

        session()->set('cart', $cart);

        return $this->jsonCartOk($cart, 'Added to cart.');
    }

    public function updateCart()
    {
        $pid = (int) $this->request->getPost('product_id');
        $qty = (int) $this->request->getPost('qty');

        if ($pid <= 0) {
            return $this->jsonFail('Invalid product.');
        }

        if ($qty < 0) {
            $qty = 0;
        }

        $cart = session()->get('cart') ?? [];

        if (!isset($cart[$pid])) {
            return $this->jsonFail('Item not found in cart.');
        }

        if ($qty === 0) {
            unset($cart[$pid]);
            session()->set('cart', $cart);
            return $this->jsonCartOk($cart, 'Item removed.');
        }

        $db = db_connect();

        $p = $db->table('products')
            ->select('id, stock_qty, status, deleted_at')
            ->where('id', $pid)
            ->get()
            ->getRowArray();

        if (!$p || $p['deleted_at'] !== null || $p['status'] !== 'ACTIVE') {
            unset($cart[$pid]);
            session()->set('cart', $cart);
            return $this->jsonCartOk($cart, 'Item removed (product not available).');
        }

        if ($qty > (int) $p['stock_qty']) {
            return $this->jsonFail('Not enough stock. Available: ' . (int) $p['stock_qty']);
        }

        $cart[$pid]['qty'] = (int) $qty;
        session()->set('cart', $cart);

        return $this->jsonCartOk($cart, 'Quantity updated.');
    }

    public function removeFromCart()
    {
        $pid = (int) $this->request->getPost('product_id');

        if ($pid <= 0) {
            return $this->jsonFail('Invalid product.');
        }

        $cart = session()->get('cart') ?? [];

        if (isset($cart[$pid])) {
            unset($cart[$pid]);
            session()->set('cart', $cart);
        }

        return $this->jsonCartOk($cart, 'Item removed.');
    }

    public function cancel()
    {
        session()->remove('cart');

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'ok'       => true,
                'message'  => 'Sale cancelled.',
                'cart'     => [],
                'subtotal' => 0,
                'totalQty' => 0,
                'csrfHash' => csrf_hash(),
            ]);
        }

        return redirect()->to('/pos')->with('success', 'Sale cancelled.');
    }

    public function checkout()
    {
        $payment = strtoupper(trim((string) $this->request->getPost('payment_method')));
        $allowed = ['CASH', 'CARD', 'MOBILE_MONEY', 'OTHER'];

        if (!in_array($payment, $allowed, true)) {
            return redirect()->to('/pos')->with('error', 'Invalid payment method.');
        }

        $cart = session()->get('cart') ?? [];

        if (empty($cart)) {
            return redirect()->to('/pos')->with('error', 'Cart is empty.');
        }

        $settings = (new SettingModel())->getSettingsCached();
        $threshold = (int) ($settings['low_stock_threshold'] ?? 5);

        $db = db_connect();
        $db->transBegin();

        try {
            $total = 0.0;

            foreach ($cart as $item) {
                $total += ((float) $item['price'] * (int) $item['qty']);
            }

            $db->table('sales')->insert([
                'user_id'        => user_id(),
                'total'          => $total,
                'payment_method' => $payment,
                'status'         => 'PENDING',
                'created_at'     => date('Y-m-d H:i:s'),
            ]);

            $saleId = (int) $db->insertID();

            if ($saleId <= 0) {
                throw new \Exception('Failed to create sale.');
            }

            $lowStockProducts = [];

            foreach ($cart as $pid => $item) {
                $pid = (int) $pid;
                $qty = (int) $item['qty'];

                if ($qty <= 0) {
                    throw new \Exception('Invalid quantity.');
                }

                $row = $db->query(
                    "SELECT id, name, stock_qty, status, deleted_at, price
                     FROM products
                     WHERE id = ? FOR UPDATE",
                    [$pid]
                )->getRowArray();

                if (!$row || $row['deleted_at'] !== null || $row['status'] !== 'ACTIVE') {
                    throw new \Exception('Product not available: ' . ($item['name'] ?? $pid));
                }

                $stock = (int) $row['stock_qty'];

                if ($qty > $stock) {
                    throw new \Exception('Not enough stock for: ' . $row['name'] . ' (Available: ' . $stock . ')');
                }

                $unitPrice = (float) $row['price'];
                $lineTotal = $unitPrice * $qty;

                $db->table('sale_items')->insert([
                    'sale_id'    => $saleId,
                    'product_id' => $pid,
                    'qty'        => $qty,
                    'unit_price' => $unitPrice,
                    'line_total' => $lineTotal,
                ]);

                $newStock = $stock - $qty;

                $db->table('products')
                    ->where('id', $pid)
                    ->update([
                        'stock_qty'  => $newStock,
                        'updated_at' => date('Y-m-d H:i:s'),
                    ]);

                $db->table('inventory_movements')->insert([
                    'product_id' => $pid,
                    'type'       => 'SALE',
                    'qty_change' => -$qty,
                    'ref_id'     => $saleId,
                    'created_at' => date('Y-m-d H:i:s'),
                ]);

                if ($newStock < $threshold) {
                    $lowStockProducts[] = $row['name'] . " (Remaining: {$newStock})";
                }
            }

            $db->table('sales')
                ->where('id', $saleId)
                ->update([
                    'status' => 'DELIVERED',
                ]);

            $db->table('notifications')->insert([
                'user_id'    => user_id(),
                'title'      => 'Sale Completed',
                'message'    => 'Sale #' . $saleId . ' completed successfully. Total: ' . ($settings['currency'] ?? 'USD') . ' ' . number_format($total, 2),
                'type'       => 'SALE_DONE',
                'is_read'    => 0,
                'created_at' => date('Y-m-d H:i:s'),
            ]);

            if (!empty($lowStockProducts)) {
                $db->table('notifications')->insert([
                    'user_id'    => null,
                    'title'      => 'Low Stock Alert',
                    'message'    => 'Low stock items: ' . implode(', ', $lowStockProducts),
                    'type'       => 'LOW_STOCK',
                    'is_read'    => 0,
                    'created_at' => date('Y-m-d H:i:s'),
                ]);
            }

            $req = service('request');

            $db->table('audit_logs')->insert([
                'user_id'    => user_id(),
                'action'     => 'CREATE',
                'entity'     => 'SALE',
                'entity_id'  => $saleId,
                'ip'         => $req->getIPAddress(),
                'user_agent' => substr((string) $req->getUserAgent(), 0, 255),
                'created_at' => date('Y-m-d H:i:s'),
            ]);

            if ($db->transStatus() === false) {
                throw new \Exception('Transaction failed.');
            }

            $db->transCommit();

            session()->remove('cart');

            return redirect()->to('/pos')->with('success', 'Sale completed successfully. Sale #' . $saleId);
        } catch (\Throwable $e) {
            $db->transRollback();
            return redirect()->to('/pos')->with('error', 'Checkout failed: ' . $e->getMessage());
        }
    }

    private function cartTotals(array $cart): array
    {
        $subtotal = 0.0;
        $qty = 0;

        foreach ($cart as $item) {
            $subtotal += ((float) $item['price'] * (int) $item['qty']);
            $qty += (int) $item['qty'];
        }

        return [$subtotal, $qty];
    }

    private function jsonFail(string $message)
    {
        return $this->response->setJSON([
            'ok'       => false,
            'message'  => $message,
            'csrfHash' => csrf_hash(),
        ])->setStatusCode(400);
    }

    private function jsonCartOk(array $cart, string $message)
    {
        [$subtotal, $totalQty] = $this->cartTotals($cart);

        return $this->response->setJSON([
            'ok'       => true,
            'message'  => $message,
            'cart'     => array_values($cart),
            'subtotal' => $subtotal,
            'totalQty' => $totalQty,
            'csrfHash' => csrf_hash(),
        ]);
    }
}