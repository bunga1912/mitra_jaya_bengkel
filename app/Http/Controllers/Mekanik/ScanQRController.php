<?php

namespace App\Http\Controllers\Mekanik;

use App\Http\Controllers\Controller;

class ScanQRController extends Controller
{
    public function index()
    {
        return view('mekanik.scan-qr');
    }
}