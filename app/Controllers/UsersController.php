<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\SettingModel;
use App\Models\NotificationModel;
use App\Models\AuditLogModel;

class UsersController extends BaseController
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
        $builder = $db->table('users u')
            ->select('u.*, r.name as role')
            ->join('roles r', 'r.id = u.role_id', 'left')
            ->where('u.deleted_at', null);

        if ($q !== '') {
            $builder->groupStart()
                ->like('u.name', $q)
                ->orLike('u.email', $q)
                ->orLike('u.phone', $q)
                ->orLike('r.name', $q)
            ->groupEnd();
        }

        $total = (clone $builder)->countAllResults(false);

        $rows = $builder->orderBy('u.id', 'DESC')
            ->limit($perPage, ($page - 1) * $perPage)
            ->get()->getResultArray();

        $pager = service('pager');
        $pager->setPath('admin/users');
        $links = $pager->makeLinks($page, $perPage, $total);

        return view('admin/users/index', [
            'title' => 'Users',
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

        $roles = db_connect()->table('roles')->orderBy('id','ASC')->get()->getResultArray();

        return view('admin/users/create', [
            'title' => 'Add User',
            'settings' => $settings,
            'unreadCount' => $unreadCount,
            'latestNotifs' => $latestNotifs,
            'roles' => $roles,
        ]);
    }

    public function store()
    {
        if (!is_admin()) return redirect()->to('/pos');

        $rules = [
            'role_id'  => 'required|is_natural_no_zero',
            'name'     => 'required|min_length[2]|max_length[120]',
            'email'    => 'required|valid_email|max_length[120]',
            'password' => 'required|min_length[3]|max_length[255]',
            'status'   => 'required|in_list[ACTIVE,DISABLED]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', 'Please fix the form errors.')->withInput();
        }

        $model = new UserModel();

        $email = strtolower(trim((string)$this->request->getPost('email')));
        $exists = $model->where('email', $email)->where('deleted_at', null)->first();
        if ($exists) return redirect()->back()->with('error', 'Email already exists.')->withInput();

        $model->insert([
            'role_id' => (int)$this->request->getPost('role_id'),
            'name' => trim((string)$this->request->getPost('name')),
            'email' => $email,
            'phone' => trim((string)$this->request->getPost('phone')) ?: null,
            'address' => trim((string)$this->request->getPost('address')) ?: null,
            'password' => (string)$this->request->getPost('password'), // plain
            'status' => (string)$this->request->getPost('status'),
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        $id = (int)$model->getInsertID();
        (new AuditLogModel())->log(user_id(), 'CREATE', 'USER', $id);

        db_connect()->table('notifications')->insert([
            'user_id' => null,
            'title' => 'New User Created',
            'message' => 'A new user was created: ' . trim((string)$this->request->getPost('name')),
            'type' => 'USER_CREATED',
            'is_read' => 0,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/admin/users')->with('success', 'User created successfully.');
    }

    public function edit($id)
    {
        if (!is_admin()) return redirect()->to('/pos');

        $id = (int)$id;
        $model = new UserModel();
        $row = $model->where('id', $id)->where('deleted_at', null)->first();
        if (!$row) return redirect()->to('/admin/users')->with('error', 'User not found.');

        $settings = (new SettingModel())->getSettingsCached();
        $notif = new NotificationModel();
        $unreadCount = $notif->unreadCountForUser(user_id());
        $latestNotifs = $notif->latestForUser(user_id(), 5);

        $roles = db_connect()->table('roles')->orderBy('id','ASC')->get()->getResultArray();

        return view('admin/users/edit', [
            'title' => 'Edit User',
            'settings' => $settings,
            'unreadCount' => $unreadCount,
            'latestNotifs' => $latestNotifs,
            'row' => $row,
            'roles' => $roles,
        ]);
    }

    public function update($id)
    {
        if (!is_admin()) return redirect()->to('/pos');

        $id = (int)$id;
        $model = new UserModel();
        $row = $model->where('id', $id)->where('deleted_at', null)->first();
        if (!$row) return redirect()->to('/admin/users')->with('error', 'User not found.');

        $rules = [
            'role_id'  => 'required|is_natural_no_zero',
            'name'     => 'required|min_length[2]|max_length[120]',
            'email'    => 'required|valid_email|max_length[120]',
            'status'   => 'required|in_list[ACTIVE,DISABLED]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', 'Please fix the form errors.')->withInput();
        }

        $email = strtolower(trim((string)$this->request->getPost('email')));
        $exists = $model->where('email', $email)->where('id !=', $id)->where('deleted_at', null)->first();
        if ($exists) return redirect()->back()->with('error', 'Email already exists.')->withInput();

        $data = [
            'role_id' => (int)$this->request->getPost('role_id'),
            'name' => trim((string)$this->request->getPost('name')),
            'email' => $email,
            'phone' => trim((string)$this->request->getPost('phone')) ?: null,
            'address' => trim((string)$this->request->getPost('address')) ?: null,
            'status' => (string)$this->request->getPost('status'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        // Optional password update
        $newPass = (string)$this->request->getPost('password');
        if ($newPass !== '') {
            $data['password'] = $newPass; // plain
        }

        $model->update($id, $data);
        (new AuditLogModel())->log(user_id(), 'UPDATE', 'USER', $id);

        return redirect()->to('/admin/users')->with('success', 'User updated successfully.');
    }

    public function delete($id)
    {
        if (!is_admin()) return redirect()->to('/pos');

        $id = (int)$id;
        $model = new UserModel();
        $row = $model->where('id', $id)->where('deleted_at', null)->first();
        if (!$row) return redirect()->to('/admin/users')->with('error', 'User not found.');

        // prevent deleting self
        if ($id === user_id()) {
            return redirect()->to('/admin/users')->with('error', 'You cannot delete your own account.');
        }

        $model->update($id, ['deleted_at' => date('Y-m-d H:i:s')]);
        (new AuditLogModel())->log(user_id(), 'DELETE', 'USER', $id);

        return redirect()->to('/admin/users')->with('success', 'User deleted (soft).');
    }
}
