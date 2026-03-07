<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\SettingModel;
use App\Models\NotificationModel;
use App\Models\AuditLogModel;

class ProfileController extends BaseController
{
    public function index()
    {
        $settings = (new SettingModel())->getSettingsCached();
        $notif = new NotificationModel();
        $unreadCount = $notif->unreadCountForUser(user_id());
        $latestNotifs = $notif->latestForUser(user_id(), 5);

        $user = (new UserModel())->where('id', user_id())->where('deleted_at', null)->first();
        if (!$user) return redirect()->to('/login')->with('error', 'User not found.');

        return view('profile/index', [
            'title' => 'Profile',
            'settings' => $settings,
            'unreadCount' => $unreadCount,
            'latestNotifs' => $latestNotifs,
            'userRow' => $user,
        ]);
    }

    public function update()
    {
        $rules = [
            'name'    => 'required|min_length[2]|max_length[120]',
            'email'   => 'required|valid_email|max_length[120]',
            'phone'   => 'permit_empty|max_length[40]',
            'address' => 'permit_empty|max_length[150]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', 'Please fix errors.')->withInput();
        }

        $model = new UserModel();

        $email = strtolower(trim((string)$this->request->getPost('email')));
        $exists = $model->where('email', $email)
            ->where('id !=', user_id())
            ->where('deleted_at', null)
            ->first();

        if ($exists) return redirect()->back()->with('error', 'Email already used.')->withInput();

        $data = [
            'name' => trim((string)$this->request->getPost('name')),
            'email' => $email,
            'phone' => trim((string)$this->request->getPost('phone')) ?: null,
            'address' => trim((string)$this->request->getPost('address')) ?: null,
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $model->update(user_id(), $data);

        // update session display name/email
        $u = session()->get('user');
        if ($u) {
            $u['name'] = $data['name'];
            $u['email'] = $data['email'];
            session()->set('user', $u);
        }

        (new AuditLogModel())->log(user_id(), 'UPDATE', 'PROFILE', user_id());

        return redirect()->to('/profile')->with('success', 'Profile updated.');
    }

    public function changePassword()
    {
        $current = (string)$this->request->getPost('current_password');
        $newPass = (string)$this->request->getPost('new_password');

        if (strlen($newPass) < 3) {
            return redirect()->back()->with('error', 'New password must be at least 3 characters.');
        }

        $model = new UserModel();
        $user = $model->where('id', user_id())->where('deleted_at', null)->first();
        if (!$user) return redirect()->back()->with('error', 'User not found.');

        // plain password check (as requested)
        if ($current !== (string)$user['password']) {
            return redirect()->back()->with('error', 'Current password is incorrect.');
        }

        $model->update(user_id(), [
            'password' => $newPass, // plain
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        (new AuditLogModel())->log(user_id(), 'UPDATE', 'PASSWORD_CHANGE', user_id());

        return redirect()->to('/profile')->with('success', 'Password changed successfully.');
    }
}
