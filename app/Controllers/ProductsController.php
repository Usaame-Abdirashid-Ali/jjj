<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\CategoryModel;
use App\Models\SettingModel;
use App\Models\NotificationModel;
use App\Models\AuditLogModel;

class ProductsController extends BaseController
{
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
        $builder = $db->table('products p')
            ->select('p.*, c.name as category_name')
            ->join('categories c', 'c.id = p.category_id', 'left')
            ->where('p.deleted_at', null);

        if ($q !== '') {
            $builder->groupStart()
                ->like('p.name', $q)
                ->orLike('p.sku', $q)
                ->orLike('p.barcode', $q)
                ->orLike('c.name', $q)
            ->groupEnd();
        }

        $total = (clone $builder)->countAllResults(false);

        $rows = $builder
            ->orderBy('p.id', 'DESC')
            ->limit($perPage, ($page - 1) * $perPage)
            ->get()->getResultArray();

        $pager = service('pager');
        $pager->setPath('admin/products');
        $links = $pager->makeLinks($page, $perPage, $total);

        return view('admin/products/index', [
            'title' => 'Products',
            'settings' => $settings,
            'unreadCount' => $unreadCount,
            'latestNotifs' => $latestNotifs,
            'rows' => $rows,
            'q' => $q,
            'links' => $links,
        ]);
    }

    public function create()
    {
        if (!is_admin()) return redirect()->to('/pos');

        $settings = (new SettingModel())->getSettingsCached();
        $notif = new NotificationModel();
        $unreadCount = $notif->unreadCountForUser(user_id());
        $latestNotifs = $notif->latestForUser(user_id(), 5);

        $cats = (new CategoryModel())
            ->where('deleted_at', null)
            ->where('status', 'ACTIVE')
            ->orderBy('name', 'ASC')
            ->findAll();

        return view('admin/products/create', [
            'title' => 'Add Product',
            'settings' => $settings,
            'unreadCount' => $unreadCount,
            'latestNotifs' => $latestNotifs,
            'cats' => $cats
        ]);
    }

    public function store()
    {
        if (!is_admin()) return redirect()->to('/pos');

        $rules = [
            'category_id' => 'required|is_natural_no_zero',
            'sku'         => 'required|min_length[2]|max_length[80]',
            'name'        => 'required|min_length[2]|max_length[150]',
            'price'       => 'required|decimal',
            'stock_qty'   => 'required|integer',
            'status'      => 'required|in_list[ACTIVE,INACTIVE]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('/admin/products/create')
                ->with('error', 'Please fix the form errors.')
                ->withInput();
        }

        $data = [
            'category_id' => (int)$this->request->getPost('category_id'),
            'sku'         => trim((string)$this->request->getPost('sku')),
            'barcode'     => trim((string)$this->request->getPost('barcode')) ?: null,
            'name'        => trim((string)$this->request->getPost('name')),
            'price'       => (float)$this->request->getPost('price'),
            'stock_qty'   => (int)$this->request->getPost('stock_qty'),
            'status'      => (string)$this->request->getPost('status'),
            'created_at'  => date('Y-m-d H:i:s'),
        ];

        // image upload (optional)
        $file = $this->request->getFile('image');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $mime = $file->getMimeType();
            $allowed = ['image/jpeg','image/png','image/webp'];
            if (!in_array($mime, $allowed, true)) {
                return redirect()->back()->with('error', 'Image type not allowed. Use JPG/PNG/WEBP.')->withInput();
            }
            if ($file->getSizeByUnit('mb') > 2) {
                return redirect()->back()->with('error', 'Image too large. Max 2MB.')->withInput();
            }

            $newName = $file->getRandomName();
            $file->move(FCPATH . 'assets/uploads/products', $newName);
            $data['image'] = 'assets/uploads/products/' . $newName;
        }

        $model = new ProductModel();

        // Unique SKU check
        $exists = $model->where('sku', $data['sku'])->where('deleted_at', null)->first();
        if ($exists) {
            return redirect()->back()->with('error', 'SKU already exists.')->withInput();
        }

        $model->insert($data);
        $id = (int)$model->getInsertID();

        (new AuditLogModel())->log(user_id(), 'CREATE', 'PRODUCT', $id);

        // notification for admin (broadcast)
        db_connect()->table('notifications')->insert([
            'user_id' => null,
            'title' => 'New Product Added',
            'message' => 'Product added: ' . $data['name'],
            'type' => 'SYSTEM',
            'is_read' => 0,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/admin/products')->with('success', 'Product created successfully.');
    }

    public function edit($id)
    {
        if (!is_admin()) return redirect()->to('/pos');

        $id = (int)$id;
        $model = new ProductModel();
        $row = $model->where('id', $id)->where('deleted_at', null)->first();
        if (!$row) return redirect()->to('/admin/products')->with('error', 'Product not found.');

        $settings = (new SettingModel())->getSettingsCached();
        $notif = new NotificationModel();
        $unreadCount = $notif->unreadCountForUser(user_id());
        $latestNotifs = $notif->latestForUser(user_id(), 5);

        $cats = (new CategoryModel())
            ->where('deleted_at', null)
            ->orderBy('name', 'ASC')
            ->findAll();

        return view('admin/products/edit', [
            'title' => 'Edit Product',
            'settings' => $settings,
            'unreadCount' => $unreadCount,
            'latestNotifs' => $latestNotifs,
            'row' => $row,
            'cats' => $cats,
        ]);
    }

    public function update($id)
    {
        if (!is_admin()) return redirect()->to('/pos');

        $id = (int)$id;
        $model = new ProductModel();
        $row = $model->where('id', $id)->where('deleted_at', null)->first();
        if (!$row) return redirect()->to('/admin/products')->with('error', 'Product not found.');

        $rules = [
            'category_id' => 'required|is_natural_no_zero',
            'sku'         => 'required|min_length[2]|max_length[80]',
            'name'        => 'required|min_length[2]|max_length[150]',
            'price'       => 'required|decimal',
            'stock_qty'   => 'required|integer',
            'status'      => 'required|in_list[ACTIVE,INACTIVE]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', 'Please fix the form errors.')->withInput();
        }

        $data = [
            'category_id' => (int)$this->request->getPost('category_id'),
            'sku'         => trim((string)$this->request->getPost('sku')),
            'barcode'     => trim((string)$this->request->getPost('barcode')) ?: null,
            'name'        => trim((string)$this->request->getPost('name')),
            'price'       => (float)$this->request->getPost('price'),
            'stock_qty'   => (int)$this->request->getPost('stock_qty'),
            'status'      => (string)$this->request->getPost('status'),
            'updated_at'  => date('Y-m-d H:i:s'),
        ];

        // unique SKU (excluding current)
        $exists = $model->where('sku', $data['sku'])->where('id !=', $id)->where('deleted_at', null)->first();
        if ($exists) {
            return redirect()->back()->with('error', 'SKU already exists.')->withInput();
        }

        // image upload optional
        $file = $this->request->getFile('image');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $mime = $file->getMimeType();
            $allowed = ['image/jpeg','image/png','image/webp'];
            if (!in_array($mime, $allowed, true)) {
                return redirect()->back()->with('error', 'Image type not allowed. Use JPG/PNG/WEBP.')->withInput();
            }
            if ($file->getSizeByUnit('mb') > 2) {
                return redirect()->back()->with('error', 'Image too large. Max 2MB.')->withInput();
            }

            $newName = $file->getRandomName();
            $file->move(FCPATH . 'assets/uploads/products', $newName);
            $data['image'] = 'assets/uploads/products/' . $newName;

            // delete old image file (best effort)
            if (!empty($row['image']) && is_file(FCPATH . $row['image'])) {
                @unlink(FCPATH . $row['image']);
            }
        }

        $model->update($id, $data);
        (new AuditLogModel())->log(user_id(), 'UPDATE', 'PRODUCT', $id);

        return redirect()->to('/admin/products')->with('success', 'Product updated successfully.');
    }

    public function delete($id)
    {
        if (!is_admin()) return redirect()->to('/pos');

        $id = (int)$id;
        $model = new ProductModel();
        $row = $model->where('id', $id)->where('deleted_at', null)->first();
        if (!$row) return redirect()->to('/admin/products')->with('error', 'Product not found.');

        $model->update($id, [
            'deleted_at' => date('Y-m-d H:i:s')
        ]);

        (new AuditLogModel())->log(user_id(), 'DELETE', 'PRODUCT', $id);

        return redirect()->to('/admin/products')->with('success', 'Product deleted (soft).');
    }
}
