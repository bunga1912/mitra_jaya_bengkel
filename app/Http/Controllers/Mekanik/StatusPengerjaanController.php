<?php

namespace App\Http\Controllers\Mekanik;

use App\Http\Controllers\Controller;

class StatusPengerjaanController extends Controller
{
    public function index()
    {
        $orders = [
            ['id' => 'ORD-001', 'nama' => 'Budi S.', 'kendaraan' => 'Honda Beat 2020', 'plat' => 'L 1234 AB', 'keluhan' => 'Ganti oli mesin', 'status' => 'Selesai', 'catatan' => 'Oli diganti Shell Helix 10W-40', 'sparepart' => ['Oli Shell Helix 10W-40 (1L)', 'Filter Oli']],
            ['id' => 'ORD-002', 'nama' => 'Siti R.', 'kendaraan' => 'Yamaha NMAX 2022', 'plat' => 'L 5678 CD', 'keluhan' => 'Servis berkala 10.000 km', 'status' => 'Dikerjakan', 'catatan' => '', 'sparepart' => ['Oli Yamalube 10W-40', 'Busi NGK', 'Filter Udara']],
            ['id' => 'ORD-003', 'nama' => 'Agus W.', 'kendaraan' => 'Suzuki GSX 2021', 'plat' => 'L 9012 EF', 'keluhan' => 'Rem blong bagian depan', 'status' => 'Antri', 'catatan' => '', 'sparepart' => []],
            ['id' => 'ORD-004', 'nama' => 'Dewi A.', 'kendaraan' => 'Honda Vario 2019', 'plat' => 'L 3456 GH', 'keluhan' => 'Aki lemah, sering mati', 'status' => 'Antri', 'catatan' => '', 'sparepart' => []],
        ];

        return view('mekanik.update-status', compact('orders'));
    }
}