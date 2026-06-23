<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class AuthController extends BaseController
{
    /**
     * Data user statis (tanpa database)
     * Username dan password disimpan langsung di file PHP
     */
    private array $users = [
        [
            'username' => 'admin',
            'password' => 'admin123',      // plaintext untuk demo
            'name'     => 'Administrator',
            'role'     => 'admin',
            'avatar'   => 'A',
        ],
        [
            'username' => 'superadmin',
            'password' => 'super2024',
            'name'     => 'Super Admin',
            'role'     => 'admin',
            'avatar'   => 'S',
        ],
    ];

    /**
     * Tampilkan halaman login
     * Hanya untuk guest (belum login) — diatur via GuestFilter
     */
    public function index()
    {
        return view('auth/login', [
            'title' => 'Login Admin - Langkah Hijau',
        ]);
    }

    /**
     * Proses login
     */
    public function doLogin()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // Validasi input
        if (empty($username) || empty($password)) {
            return redirect()->to('/login')
                ->with('error', 'Username dan password wajib diisi.');
        }

        // Cari user berdasarkan username & password (data statis)
        $foundUser = null;
        foreach ($this->users as $user) {
            if ($user['username'] === $username && $user['password'] === $password) {
                $foundUser = $user;
                break;
            }
        }

        if ($foundUser === null) {
            return redirect()->to('/login')
                ->with('error', 'Username atau password salah.')
                ->withInput();
        }

        // Set session login
        session()->set([
            'isLoggedIn' => true,
            'username'   => $foundUser['username'],
            'name'       => $foundUser['name'],
            'role'       => $foundUser['role'],
            'avatar'     => $foundUser['avatar'],
        ]);

        // Redirect ke URL tujuan atau dashboard
        $redirectUrl = session()->get('redirect_url') ?? '/admin/dashboard';
        session()->remove('redirect_url');

        return redirect()->to($redirectUrl)
            ->with('success', 'Selamat datang, ' . $foundUser['name'] . '!');
    }

    /**
     * Logout
     */
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')
            ->with('success', 'Anda telah berhasil logout.');
    }
}
