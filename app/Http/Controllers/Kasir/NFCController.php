<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;

class NFCController extends Controller
{
    public function index()
    {
        $absensi = [
            ['nama' => 'Budi Mekanik', 'role' => 'Mekanik', 'waktu' => '07.55', 'status' => 'Hadir'],
            ['nama' => 'Siti Kasir', 'role' => 'Kasir', 'waktu' => '08.02', 'status' => 'Hadir'],
            ['nama' => 'Riko Mekanik', 'role' => 'Mekanik', 'waktu' => '-', 'status' => 'Belum Absen'],
        ];

        return view('kasir.nfc', compact('absensi'));
    }
}