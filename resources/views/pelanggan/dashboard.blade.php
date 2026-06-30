@extends('layouts.pelanggan')
@section('title','Dashboard Pelanggan')
@section('page-title','Beranda')
@section('page-sub','Selamat datang di portal pelanggan Mitra Jaya Bengkel')

@section('content')
<!-- Greeting -->
<div style="background:linear-gradient(135deg,#3c1053,#6a0572);border-radius:16px;padding:24px;margin-bottom:20px;color:#fff">
    <h5 class="fw-700 mb-1">Halo, {{ $data['nama'] }} 👋</h5>
    <p style="color:rgba(255,255,255,0.7);font-size:13px;margin:0">Pantau status kendaraan dan antrian servis Anda di sini</p>
</div>

<!-- Status antrian aktif -->
@if($data['antrian'])
<div style="background:#fffbeb;border:1px solid #fde68a;border-radius:12px;padding:16px;margin-bottom:20px">
    <div class="d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-3">
            <div style="width:48px;height:48px;background:#fde68a;border-radius:12px;display:flex;align-items:center;justify-content:center">
                <span style="font-size:20px;font-weight:700;color:#92400e">{{ $data['antrian']['no'] }}</span>
            </div>
            <div>
                <p style="font-size:12px;color:#92400e;margin:0;font-weight:600">NOMOR ANTRIAN ANDA</p>
                <p style="font-size:13px;margin:0;color:#78350f">Status: {{ $data['antrian']['status'] }} · Estimasi {{ $data['antrian']['estimasi'] }}</p>
            </div>
        </div>
        <a href="{{ route('pelanggan.antrian') }}" class="btn btn-warning btn-sm" style="border-radius:8px;font-size:12px;font-weight:600">
            <i class="bi bi-list-ol me-1"></i>Pantau Live
        </a>
    </div>
</div>
@endif

<!-- Kendaraan -->
<div class="card-custom mb-3">
    <div class="card-header-custom">
        <h6><i class="bi bi-car-front me-2"></i>Kendaraan Terdaftar</h6>
    </div>
    <div class="p-3">
        <div class="row g-3">
            @foreach($data['kendaraan'] as $k)
            <div class="col-md-6">
                <div style="border:1px solid #e9ecef;border-radius:10px;padding:14px">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="d-flex gap-3 align-items-center">
                            <div style="width:40px;height:40px;background:#ede9fe;border-radius:10px;display:flex;align-items:center;justify-content:center">
                                <i class="bi bi-scooter" style="color:#6a0572;font-size:18px"></i>
                            </div>
                            <div>
                                <p style="font-size:14px;font-weight:600;margin:0">{{ $k['merk'] }} {{ $k['tahun'] }}</p>
                                <p style="font-size:12px;color:#6c757d;margin:0">{{ $k['plat'] }}</p>
                            </div>
                        </div>
                        @if($k['status']==='Sedang Diservis')
                        <span style="font-size:10px;background:#fef3c7;color:#92400e;padding:2px 8px;border-radius:4px">Diservis</span>
                        @else
                        <span style="font-size:10px;background:#d1fae5;color:#065f46;padding:2px 8px;border-radius:4px">Normal</span>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Riwayat singkat -->
<div class="card-custom">
    <div class="card-header-custom">
        <h6><i class="bi bi-clock-history me-2"></i>Riwayat Servis Terakhir</h6>
        <a href="{{ route('pelanggan.riwayat') }}" class="btn btn-sm btn-outline-secondary" style="font-size:12px">Lihat Semua</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0" style="font-size:13px">
            <thead style="background:#f8f9fa">
                <tr>
                    <th class="ps-3">Tanggal</th>
                    <th>Layanan</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data['riwayat'] as $r)
                <tr>
                    <td class="ps-3 text-muted">{{ $r['tanggal'] }}</td>
                    <td>{{ $r['layanan'] }}</td>
                    <td class="fw-500">{{ $r['total'] }}</td>
                    <td><span class="badge-selesai">{{ $r['status'] }}</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection