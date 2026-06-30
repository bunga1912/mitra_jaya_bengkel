<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = [
            ['id' => 'INV-001', 'nama' => 'Budi S.', 'layanan' => 'Ganti Oli', 'total' => 'Rp 150.000', 'tanggal' => '21 Jun 2025', 'metode' => 'QRIS'],
            ['id' => 'INV-002', 'nama' => 'Siti R.', 'layanan' => 'Servis Berkala', 'total' => 'Rp 350.000', 'tanggal' => '21 Jun 2025', 'metode' => 'Transfer'],
        ];

        return view('kasir.invoice', compact('invoices'));
    }
}