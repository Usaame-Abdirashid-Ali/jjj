<?php

namespace App\Controllers;

use App\Models\SettingModel;
use App\Models\NotificationModel;
use App\Models\AuditLogModel;

class SettingsController extends BaseController
{
    public function index()
    {
        if (!is_admin()) return redirect()->to('/pos');

        $model = new SettingModel();
        $settings = $model->getSettingsCached();

        $notif = new NotificationModel();
        $unreadCount = $notif->unreadCountForUser(user_id());
        $latestNotifs = $notif->latestForUser(user_id(), 5);

        return view('admin/settings/index', [
            'title' => 'Settings',
            'settings' => $settings,
            'unreadCount' => $unreadCount,
            'latestNotifs' => $latestNotifs,
        ]);
    }

    public function update()
    {
        if (!is_admin()) return redirect()->to('/pos');

        $rules = [
            'company_name' => 'required|min_length[2]|max_length[120]',
            'currency' => 'required|min_length[1]|max_length[10]',
            'low_stock_threshold' => 'required|is_natural',
            'receipt_footer' => 'permit_empty|max_length[300]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', 'Please fix the settings form.')->withInput();
        }

        $model = new SettingModel();
        $row = $model->where('id', 1)->first();

        $data = [
            'company_name' => trim((string)$this->request->getPost('company_name')),
            'currency' => strtoupper(trim((string)$this->request->getPost('currency'))),
            'low_stock_threshold' => (int)$this->request->getPost('low_stock_threshold'),
            'receipt_footer' => trim((string)$this->request->getPost('receipt_footer')),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        // logo upload (optional)
        $file = $this->request->getFile('logo');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $mime = $file->getMimeType();
            $allowed = ['image/jpeg','image/png','image/webp'];
            if (!in_array($mime, $allowed, true)) {
                return redirect()->back()->with('error', 'Logo type not allowed. Use JPG/PNG/WEBP.')->withInput();
            }
            if ($file->getSizeByUnit('mb') > 2) {
                return redirect()->back()->with('error', 'Logo too large. Max 2MB.')->withInput();
            }

            $newName = $file->getRandomName();
            $file->move(FCPATH . 'assets/uploads/logo', $newName);
            $data['logo'] = 'assets/uploads/logo/' . $newName;

            // delete old logo (best effort)
            if ($row && !empty($row['logo']) && is_file(FCPATH . $row['logo'])) {
                @unlink(FCPATH . $row['logo']);
            }
        }

        if ($row) {
            $model->update(1, $data);
        } else {
            $data['id'] = 1;
            $model->insert($data);
        }

        // refresh cache
        $model->clearCache();

        (new AuditLogModel())->log(user_id(), 'UPDATE', 'SETTINGS', 1);

        return redirect()->to('/admin/settings')->with('success', 'Settings updated successfully.');
    }
}
