<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;

class PembayaranController extends Controller
{
    public function index()
    {
        $orders = [
            ['id' => 'ORD-003', 'nama' => 'Agus W.', 'kendaraan' => 'Suzuki GSX 2021', 'layanan' => 'Perbaikan Rem Depan', 'sparepart' => ['Kampas Rem Depan (Rp 120.000)', 'Minyak Rem (Rp 35.000)'], 'jasa' => 'Rp 125.000', 'total' => 'Rp 280.000'],
            ['id' => 'ORD-004', 'nama' => 'Dewi A.', 'kendaraan' => 'Honda Vario 2019', 'layanan' => 'Ganti Aki', 'sparepart' => ['Aki GS Astra 5Ah (Rp 380.000)'], 'jasa' => 'Rp 70.000', 'total' => 'Rp 450.000'],
        ];

        return view('kasir.pembayaran', compact('orders'));
    }
}