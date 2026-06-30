<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'nama' => session('user.nama', 'Pelanggan'),
            'kendaraan' => [
                ['plat' => 'L 1234 AB', 'merk' => 'Honda Beat', 'tahun' => '2020', 'status' => 'Sedang Diservis'],
                ['plat' => 'B 5678 CD', 'merk' => 'Toyota Avanza', 'tahun' => '2019', 'status' => 'Normal'],
            ],
            'antrian' => ['no' => 3, 'status' => 'Antri', 'estimasi' => '±45 menit'],
            'riwayat' => [
                ['tanggal' => '15 Jun 2025', 'layanan' => 'Ganti Oli', 'total' => 'Rp 150.000', 'status' => 'Selesai'],
                ['tanggal' => '02 Mei 2025', 'layanan' => 'Servis Berkala', 'total' => 'Rp 320.000', 'status' => 'Selesai'],
            ],
        ];

        return view('pelanggan.dashboard', compact('data'));
    }
}