<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $user = session()->get('user');
        if (!$user) return redirect()->to('/login');

        $role = $user['role'] ?? null; // 'Admin' or 'Sales'

        // Example: ['Admin']
        if (!empty($arguments) && !in_array($role, $arguments, true)) {
            return redirect()->to('/pos'); // block sales from admin pages
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // nothing
    }
}
