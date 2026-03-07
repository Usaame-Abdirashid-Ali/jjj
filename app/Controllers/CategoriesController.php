<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\SettingModel;
use App\Models\NotificationModel;
use App\Models\AuditLogModel;

class CategoriesController extends BaseController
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
        $builder = $db->table('categories')
            ->where('deleted_at', null);

        if ($q !== '') {
            $builder->like('name', $q);
        }

        $total = (clone $builder)->countAllResults(false);

        $rows = $builder->orderBy('id', 'DESC')
            ->limit($perPage, ($page - 1) * $perPage)
            ->get()->getResultArray();

        $pager = service('pager');
        $pager->setPath('admin/categories');
        $links = $pager->makeLinks($page, $perPage, $total);

        return view('admin/categories/index', [
            'title' => 'Categories',
            'settings' => $settings,
            'unreadCount' => $unreadCount,
            'latestNotifs' => $latestNotifs,
            'rows' => $rows,
            'q' => $q,
            'links' => $links,
        ]);
    }

    public function store()
    {
        if (!is_admin()) return redirect()->to('/pos');

        $name = trim((string)$this->request->getPost('name'));
        $status = (string)$this->request->getPost('status');

        if ($name === '' || !in_array($status, ['ACTIVE','INACTIVE'], true)) {
            return redirect()->back()->with('error', 'Invalid category input.');
        }

        $model = new CategoryModel();
        $exists = $model->where('name', $name)->where('deleted_at', null)->first();
        if ($exists) return redirect()->back()->with('error', 'Category already exists.');

        $model->insert([
            'name' => $name,
            'status' => $status,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        (new AuditLogModel())->log(user_id(), 'CREATE', 'CATEGORY', (int)$model->getInsertID());

        return redirect()->to('/admin/categories')->with('success', 'Category created.');
    }

    public function update($id)
    {
        if (!is_admin()) return redirect()->to('/pos');

        $id = (int)$id;
        $name = trim((string)$this->request->getPost('name'));
        $status = (string)$this->request->getPost('status');

        if ($name === '' || !in_array($status, ['ACTIVE','INACTIVE'], true)) {
            return redirect()->back()->with('error', 'Invalid category input.');
        }

        $model = new CategoryModel();
        $row = $model->where('id', $id)->where('deleted_at', null)->first();
        if (!$row) return redirect()->to('/admin/categories')->with('error', 'Category not found.');

        $exists = $model->where('name', $name)->where('id !=', $id)->where('deleted_at', null)->first();
        if ($exists) return redirect()->back()->with('error', 'Category name already used.');

        $model->update($id, [
            'name' => $name,
            'status' => $status,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        (new AuditLogModel())->log(user_id(), 'UPDATE', 'CATEGORY', $id);

        return redirect()->to('/admin/categories')->with('success', 'Category updated.');
    }

    public function delete($id)
    {
        if (!is_admin()) return redirect()->to('/pos');

        $id = (int)$id;
        $model = new CategoryModel();
        $row = $model->where('id', $id)->where('deleted_at', null)->first();
        if (!$row) return redirect()->to('/admin/categories')->with('error', 'Category not found.');

        $model->update($id, ['deleted_at' => date('Y-m-d H:i:s')]);
        (new AuditLogModel())->log(user_id(), 'DELETE', 'CATEGORY', $id);

        return redirect()->to('/admin/categories')->with('success', 'Category deleted (soft).');
    }
}
