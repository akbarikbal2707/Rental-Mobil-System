<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // kalau belum login, biarkan AuthFilter yang urus
        if (!session()->get('logged_in')) {
            return;
        }

        // kalau tidak ada parameter role
        if (empty($arguments)) {
            return;
        }

        $userRole = session()->get('role');

        // kalau role belum ada di session
        if (!$userRole) {
            return redirect()->to('/login');
        }

        // kalau role cocok
        if (in_array($userRole, $arguments)) {
            return;
        }

        // kalau tidak cocok → redirect sesuai role
        if ($userRole === 'admin') {
            return redirect()->to('/mobil');
        }

        if ($userRole === 'customer') {
            return redirect()->to('/transaksi');
        }

        return redirect()->to('/login');
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}