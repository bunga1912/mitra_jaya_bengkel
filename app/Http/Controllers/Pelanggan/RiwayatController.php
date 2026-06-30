<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;

class RiwayatController extends Controller
{
    public function index()
    {
        $riwayat = [
            ['id' => 'ORD-010', 'tanggal' => '15 Jun 2025', 'kendaraan' => 'Honda Beat 2020', 'layanan' => 'Ganti Oli', 'mekanik' => 'Budi Mekanik', 'sparepart' => ['Oli Shell Helix 10W-40', 'Filter Oli'], 'total' => 'Rp 150.000', 'status' => 'Selesai'],
            ['id' => 'ORD-008', 'tanggal' => '02 Mei 2025', 'kendaraan' => 'Honda Beat 2020', 'layanan' => 'Servis Berkala', 'mekanik' => 'Budi Mekanik', 'sparepart' => ['Oli Yamalube', 'Busi NGK', 'Filter Udara'], 'total' => 'Rp 320.000', 'status' => 'Selesai'],
            ['id' => 'ORD-005', 'tanggal' => '10 Mar 2025', 'kendaraan' => 'Honda Beat 2020', 'layanan' => 'Ganti Ban', 'mekanik' => 'Riko Mekanik', 'sparepart' => ['Ban IRC 80/90-14'], 'total' => 'Rp 280.000', 'status' => 'Selesai'],
        ];

        return view('pelanggan.riwayat', compact('riwayat'));
    }
}