<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class HomeController extends BaseController
{
    public function index()
    {
        $data = [
            'title'     => 'Laundry Hijau - Cuci Kiloan, Express, Dry Clean',
            'page'      => 'home',
            'stats'     => [
                ['icon' => '🧺', 'value' => '3-6 Jam', 'label' => 'Express (Area Terpilih)'],
                ['icon' => '🧼', 'value' => '99%', 'label' => 'Bersih & Wangi Tahan Lama'],
                ['icon' => '🧴', 'value' => 'Ramah', 'label' => 'Pakai Detergen Pilihan'],
                ['icon' => '🚚', 'value' => 'Gratis', 'label' => 'Antar-Jemput (Promo)'],
            ],
            'features'  => [
                ['icon' => '⚖️', 'title' => 'Cuci Kiloan', 'desc' => 'Solusi hemat untuk kebutuhan harian—rapi, bersih, dan terjaga aromanya.'],
                ['icon' => '🧷', 'title' => 'Setrika & Finishing', 'desc' => 'Setrika rapi dan finishing untuk tampilan lebih profesional.'],
                ['icon' => '⚡', 'title' => 'Express', 'desc' => 'Proses lebih cepat untuk pakaian yang butuh segera dipakai.'],
                ['icon' => '🌫️', 'title' => 'Dry Clean', 'desc' => 'Perawatan khusus untuk bahan premium agar tetap awet dan tidak rusak.'],
            ],
        ];

        return view('home/index', $data);
    }

    public function about()
    {
        $data = [
            'title' => 'Tentang Laundry Hijau',
            'page'  => 'about',
            'team'  => [
                ['name' => 'Raka Wibawa',    'role' => 'QC & Kualitas',   'initial' => 'R', 'color' => '#2d6a4f'],
                ['name' => 'Sari Dewi',      'role' => 'Layanan Pelanggan','initial' => 'S', 'color' => '#40916c'],
                ['name' => 'Bagas Pratama',  'role' => 'Proses & Finishing','initial' => 'B', 'color' => '#52b788'],
                ['name' => 'Nindi Cahyani',  'role' => 'Dry Clean Specialist','initial' => 'N', 'color' => '#74c69d'],
            ],
        ];

        return view('about/index', $data);
    }

    public function programs()
    {
        $data = [
            'title'    => 'Layanan Laundry Hijau',
            'page'     => 'programs',
            'programs' => [
                [
                    'id'       => 1,
                    'title'    => 'Cuci Kiloan',
                    'category' => 'Cuci Kiloan',
                    'date'     => 'Setiap Hari',
                    'quota'    => 25,
                    'filled'   => 18,
                    'desc'     => 'Cuci kiloan dengan proses rapi: cuci, bilas, pengeringan, dan wangi tahan lama.',
                    'badge'    => 'Mulai Hari Ini',
                ],
                [
                    'id'       => 2,
                    'title'    => 'Setrika & Finishing',
                    'category' => 'Finishing',
                    'date'     => 'Express Opsional',
                    'quota'    => 30,
                    'filled'   => 22,
                    'desc'     => 'Setrika rapi, lipatan presisi, dan finishing untuk tampilan maksimal.',
                    'badge'    => 'Rapi Siap Pakai',
                ],
                [
                    'id'       => 3,
                    'title'    => 'Express',
                    'category' => 'Express',
                    'date'     => '3-6 Jam (Area Terpilih)',
                    'quota'    => 15,
                    'filled'   => 12,
                    'desc'     => 'Layanan cepat untuk pakaian yang butuh dipakai segera.',
                    'badge'    => 'Prioritas Proses',
                ],
                [
                    'id'       => 4,
                    'title'    => 'Dry Clean',
                    'category' => 'Dry Clean',
                    'date'     => 'Perawatan Khusus',
                    'quota'    => 20,
                    'filled'   => 8,
                    'desc'     => 'Perawatan khusus untuk bahan premium agar tetap awet dan tidak rusak.',
                    'badge'    => 'Aman untuk Bahan',
                ],
            ],
        ];

        return view('programs/index', $data);
    }

    public function blog()
    {
        $data = [
            'title'    => 'Artikel Laundry Hijau',
            'page'     => 'blog',
            'articles' => [
                [
                    'id'       => 1,
                    'title'    => 'Panduan Cuci Kiloan: Supaya Pakaian Tetap Wangi',
                    'excerpt'  => 'Pelajari tips memilah pakaian, mengatur tingkat noda, dan menjaga aroma tetap tahan lama.',
                    'author'   => 'Tim Laundry Hijau',
                    'date'     => '15 Januari 2025',
                    'category' => 'Tips',
                    'read'     => '6 menit',
                ],
                [
                    'id'       => 2,
                    'title'    => 'Setrika yang Rapi: Finishing yang Membuat Bedanya',
                    'excerpt'  => 'Kenali proses finishing agar tampilan baju lebih rapi dan nyaman dipakai.',
                    'author'   => 'Tim Laundry Hijau',
                    'date'     => '10 Januari 2025',
                    'category' => 'Finishing',
                    'read'     => '5 menit',
                ],
                [
                    'id'       => 3,
                    'title'    => 'Dry Clean Aman untuk Bahan Premium',
                    'excerpt'  => 'Bagaimana perawatan dry clean membantu menjaga tekstur kain agar lebih awet.',
                    'author'   => 'Tim Laundry Hijau',
                    'date'     => '5 Januari 2025',
                    'category' => 'Perawatan',
                    'read'     => '7 menit',
                ],
                [
                    'id'       => 4,
                    'title'    => 'Express Laundry: Pilih yang Tepat untuk Kebutuhan Cepat',
                    'excerpt'  => 'Kapan sebaiknya memilih express dan bagaimana cara menyiapkan pakaian agar hasil maksimal.',
                    'author'   => 'Tim Laundry Hijau',
                    'date'     => '1 Januari 2025',
                    'category' => 'Express',
                    'read'     => '6 menit',
                ],
            ],
        ];

        return view('blog/index', $data);
    }

    public function blogDetail($id)
    {
        $data = [
            'title' => 'Artikel - Langkah Hijau',
            'page'  => 'blog',
            'id'    => $id,
        ];
        return view('blog/detail', $data);
    }
}
