<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class AdminController extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Dashboard Admin - Laundry Hijau',
            'page'  => 'dashboard',
            'stats' => [
                ['label' => 'Total Order',     'value' => '253', 'icon' => '🧾', 'color' => '#2d6a4f'],
                ['label' => 'Layanan Aktif',  'value' => '4',   'icon' => '🧺', 'color' => '#40916c'],
                ['label' => 'Artikel Tips',   'value' => '28',  'icon' => '📝', 'color' => '#52b788'],
                ['label' => 'Pelanggan',      'value' => '15K', 'icon' => '👤', 'color' => '#74c69d'],
            ],
            'recent_members' => [
                ['name' => 'Andi Saputra',   'joined' => '2 jam lalu',  'initial' => 'A'],
                ['name' => 'Rina Pertiwi',   'joined' => '5 jam lalu',  'initial' => 'R'],
                ['name' => 'Dimas Santoso',  'joined' => '1 hari lalu', 'initial' => 'D'],
                ['name' => 'Laila Ananda',   'joined' => '2 hari lalu',  'initial' => 'L'],
                ['name' => 'Farhan Maulana', 'joined' => '3 hari lalu',  'initial' => 'F'],
            ],
        ];

        return view('admin/dashboard', $data);
    }

    public function members()
    {
        $data = [
            'title'   => 'Kelola Anggota - Admin',
            'page'    => 'members',
            'members' => [
                ['id' => 1, 'name' => 'Raka Wibawa',    'email' => 'raka@example.com',   'role' => 'Ketua', 'joined' => '2022-01-15', 'status' => 'Aktif'],
                ['id' => 2, 'name' => 'Sari Dewi',      'email' => 'sari@example.com',   'role' => 'Pengurus', 'joined' => '2022-03-20', 'status' => 'Aktif'],
                ['id' => 3, 'name' => 'Bagas Pratama',  'email' => 'bagas@example.com',  'role' => 'Pengurus', 'joined' => '2022-05-10', 'status' => 'Aktif'],
                ['id' => 4, 'name' => 'Nindi Cahyani',  'email' => 'nindi@example.com',  'role' => 'Anggota', 'joined' => '2023-02-14', 'status' => 'Aktif'],
                ['id' => 5, 'name' => 'Andi Saputra',   'email' => 'andi@example.com',   'role' => 'Anggota', 'joined' => '2024-11-01', 'status' => 'Aktif'],
                ['id' => 6, 'name' => 'Rina Pertiwi',   'email' => 'rina@example.com',   'role' => 'Anggota', 'joined' => '2024-12-10', 'status' => 'Aktif'],
                ['id' => 7, 'name' => 'Dimas Santoso',  'email' => 'dimas@example.com',  'role' => 'Anggota', 'joined' => '2025-01-05', 'status' => 'Non-aktif'],
            ],
        ];

        return view('admin/members', $data);
    }

    public function activities()
    {
        $data = [
            'title' => 'Log Aktivitas - Admin',
            'page'  => 'activities',
            'logs'  => [
                ['time' => '10:23', 'user' => 'admin',      'action' => 'Login ke sistem'],
                ['time' => '09:45', 'user' => 'superadmin', 'action' => 'Menambah program baru: Tanam 1000 Mangrove'],
                ['time' => '09:12', 'user' => 'admin',      'action' => 'Mempublikasikan artikel blog'],
                ['time' => '08:30', 'user' => 'superadmin', 'action' => 'Mengupdate data anggota'],
                ['time' => 'Kemarin', 'user' => 'admin',    'action' => 'Logout dari sistem'],
            ],
        ];

        return view('admin/activities', $data);
    }

    public function settings()
    {
        $data = [
            'title' => 'Pengaturan - Admin',
            'page'  => 'settings',
        ];

        return view('admin/settings', $data);
    }
}
