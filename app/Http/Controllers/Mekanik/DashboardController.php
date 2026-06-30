<?php

namespace App\Http\Controllers\Mekanik;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'nama_mekanik' => session('user.nama', 'Mekanik'),
            'tugas_hari_ini' => 4,
            'selesai' => 2,
            'dikerjakan' => 1,
            'menunggu' => 1,
            'orders' => [
                ['id' => 'ORD-001', 'nama' => 'Budi S.', 'kendaraan' => 'Honda Beat 2020', 'plat' => 'L 1234 AB', 'keluhan' => 'Ganti oli mesin', 'status' => 'Selesai', 'waktu' => '08.30'],
                ['id' => 'ORD-002', 'nama' => 'Siti R.', 'kendaraan' => 'Yamaha NMAX 2022', 'plat' => 'L 5678 CD', 'keluhan' => 'Servis berkala 10.000 km', 'status' => 'Dikerjakan', 'waktu' => '09.15'],
                ['id' => 'ORD-003', 'nama' => 'Agus W.', 'kendaraan' => 'Suzuki GSX 2021', 'plat' => 'L 9012 EF', 'keluhan' => 'Rem blong bagian depan', 'status' => 'Antri', 'waktu' => '10.00'],
                ['id' => 'ORD-004', 'nama' => 'Dewi A.', 'kendaraan' => 'Honda Vario 2019', 'plat' => 'L 3456 GH', 'keluhan' => 'Aki lemah, sering mati', 'status' => 'Antri', 'waktu' => '10.30'],
            ],
        ];

        return view('mekanik.dashboard', compact('data'));
    }
}