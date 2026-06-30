<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'transaksi_hari_ini' => 8,
            'pending_bayar' => 3,
            'total_pendapatan' => 'Rp 2.400.000',
            'absensi' => [
                ['nama' => 'Budi Mekanik', 'waktu' => '07.55', 'status' => 'Hadir'],
                ['nama' => 'Siti Kasir', 'waktu' => '08.02', 'status' => 'Hadir'],
                ['nama' => 'Riko Mekanik', 'waktu' => '-', 'status' => 'Belum Absen'],
            ],
            'transaksi' => [
                ['id' => 'TRX-001', 'nama' => 'Budi S.', 'layanan' => 'Ganti Oli', 'total' => 'Rp 150.000', 'metode' => 'QRIS', 'status' => 'Lunas'],
                ['id' => 'TRX-002', 'nama' => 'Siti R.', 'layanan' => 'Servis Berkala', 'total' => 'Rp 350.000', 'metode' => 'Transfer', 'status' => 'Lunas'],
                ['id' => 'TRX-003', 'nama' => 'Agus W.', 'layanan' => 'Rem Blong', 'total' => 'Rp 280.000', 'metode' => '-', 'status' => 'Pending'],
                ['id' => 'TRX-004', 'nama' => 'Dewi A.', 'layanan' => 'Ganti Aki', 'total' => 'Rp 450.000', 'metode' => '-', 'status' => 'Pending'],
            ],
        ];

        return view('kasir.dashboard', compact('data'));
    }
}