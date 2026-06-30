<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;

class GeolocationController extends Controller
{
    public function index()
    {
        return view('pelanggan.geolocation');
    }
}