<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'antrian_hari_ini' => 5,
            'servis_selesai'   => 3,
            'pendapatan'       => 'Rp 1.250.000',
            'stok_menipis'     => 2,

            'orders' => [
                [
                    'nama'      => 'Budi Santoso',
                    'kendaraan' => 'Honda Beat 2020',
                    'keluhan'   => 'Ganti oli + tune up',
                    'status'    => 'Selesai',
                ],
                [
                    'nama'      => 'Siti Rahayu',
                    'kendaraan' => 'Yamaha Mio 2019',
                    'keluhan'   => 'Rem blong',
                    'status'    => 'Dikerjakan',
                ],
                [
                    'nama'      => 'Andi Wijaya',
                    'kendaraan' => 'Suzuki Satria 2021',
                    'keluhan'   => 'Mesin brebet',
                    'status'    => 'Antri',
                ],
            ],

            'antrian' => [
                ['no' => 1, 'nama' => 'Budi Santoso',  'kendaraan' => 'Honda Beat 2020',   'status' => 'Selesai'],
                ['no' => 2, 'nama' => 'Siti Rahayu',   'kendaraan' => 'Yamaha Mio 2019',   'status' => 'Dikerjakan'],
                ['no' => 3, 'nama' => 'Andi Wijaya',   'kendaraan' => 'Suzuki Satria 2021', 'status' => 'Antri'],
                ['no' => 4, 'nama' => 'Dewi Lestari',  'kendaraan' => 'Honda Vario 2022',  'status' => 'Antri'],
                ['no' => 5, 'nama' => 'Rudi Hartono',  'kendaraan' => 'Yamaha NMAX 2023',  'status' => 'Antri'],
            ],
        ];

        return view('admin.dashboard', compact('data'));
    }
}