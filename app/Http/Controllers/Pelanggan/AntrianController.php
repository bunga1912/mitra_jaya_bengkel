<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;

class AntrianController extends Controller
{
    public function index()
    {
        $antrian = [
            ['no' => 1, 'nama' => 'Budi S.', 'kendaraan' => 'Honda Beat', 'keluhan' => 'Ganti oli', 'status' => 'Selesai', 'estimasi' => '-'],
            ['no' => 2, 'nama' => 'Siti R.', 'kendaraan' => 'Yamaha NMAX', 'keluhan' => 'Servis berkala', 'status' => 'Dikerjakan', 'estimasi' => '±20 menit'],
            ['no' => 3, 'nama' => 'Anda', 'kendaraan' => 'Honda Beat', 'keluhan' => 'Rem blong', 'status' => 'Antri', 'estimasi' => '±45 menit'],
            ['no' => 4, 'nama' => 'Dewi A.', 'kendaraan' => 'Honda Vario', 'keluhan' => 'Aki lemah', 'status' => 'Antri', 'estimasi' => '±60 menit'],
        ];

        return view('pelanggan.antrian', compact('antrian'));
    }
}