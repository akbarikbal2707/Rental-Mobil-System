<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    /* =====================
        REGISTER
    ====================== */
    public function register()
    {
        return view('auth/register');
    }

    public function processRegister()
    {
        $userModel = new UserModel();

        $userModel->save([
            'username' => $this->request->getPost('username'),
            'password' => password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            ),
            'role' => 'customer'
        ]);

        // setelah register -> login
        return redirect()->to('/login')
            ->with('success', 'Registrasi berhasil, silakan login');
    }

    /* =====================
        LOGIN
    ====================== */
    public function login()
    {
    // Kalau sudah login, langsung redirect sesuai role
    if (session()->get('logged_in')) {

        if (session()->get('role') === 'admin') {
            return redirect()->to('/mobil');
        }

        return redirect()->to('/transaksi');
        }

    return view('auth/login');
    }

    public function processLogin()
    {
        $userModel = new UserModel();

        $user = $userModel
            ->where('username', $this->request->getPost('username'))
            ->first();

        if ($user && password_verify(
            $this->request->getPost('password'),
            $user['password']
        )) {

            //  SESSION FIX & KONSISTEN
            session()->set([
                'user_id'   => $user['id'],
                'username'  => $user['username'],
                'role'      => $user['role'],
                'logged_in' => true
            ]);

            //  REDIRECT BERDASARKAN ROLE
            if ($user['role'] === 'admin') {
                return redirect()->to('/mobil');
            }

            return redirect()->to('/transaksi');
        }

        return redirect()->back()
            ->with('error', 'Username atau password salah');
    }

    /* =====================
        LOGOUT
    ====================== */
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }

    /* =====================
        ADMIN
    ====================== */
    public function createAdmin()
    {
        return view('admin/create');
    }

    public function storeAdmin()
    {
        $userModel = new UserModel();

        $userModel->save([
            'username' => $this->request->getPost('username'),
            'password' => password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            ),
            'role' => 'admin'
        ]);

        return redirect()->to('/mobil')
            ->with('success', 'Admin baru berhasil ditambahkan!');
    }
}