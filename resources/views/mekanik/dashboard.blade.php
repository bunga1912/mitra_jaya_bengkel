@extends('layouts.mekanik')
@section('title','Dashboard Mekanik')
@section('page-title','Dashboard')
@section('page-sub','Tugas servis hari ini')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#dbeafe"><i class="bi bi-clipboard-list" style="color:#1e40af"></i></div>
            <p style="font-size:24px;font-weight:700;margin:0">{{ $data['tugas_hari_ini'] }}</p>
            <p style="font-size:12px;color:#6c757d;margin:0">Tugas Hari Ini</p>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#d1fae5"><i class="bi bi-check-circle-fill" style="color:#065f46"></i></div>
            <p style="font-size:24px;font-weight:700;margin:0">{{ $data['selesai'] }}</p>
            <p style="font-size:12px;color:#6c757d;margin:0">Selesai</p>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fef3c7"><i class="bi bi-gear-fill" style="color:#92400e"></i></div>
            <p style="font-size:24px;font-weight:700;margin:0">{{ $data['dikerjakan'] }}</p>
            <p style="font-size:12px;color:#6c757d;margin:0">Dikerjakan</p>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#dbeafe"><i class="bi bi-hourglass-split" style="color:#1e40af"></i></div>
            <p style="font-size:24px;font-weight:700;margin:0">{{ $data['menunggu'] }}</p>
            <p style="font-size:12px;color:#6c757d;margin:0">Menunggu</p>
        </div>
    </div>
</div>

<div class="card-custom">
    <div class="card-header-custom">
        <h6><i class="bi bi-clipboard2-pulse me-2"></i>Daftar Tugas Servis</h6>
        <a href="{{ route('mekanik.scan-qr') }}" class="btn btn-sm btn-primary" style="font-size:12px">
            <i class="bi bi-qr-code-scan me-1"></i>Scan QR
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0" style="font-size:13px">
            <thead style="background:#f8f9fa">
                <tr>
                    <th class="ps-3">ID Order</th>
                    <th>Pelanggan</th>
                    <th>Kendaraan</th>
                    <th>Keluhan</th>
                    <th>Waktu</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data['orders'] as $o)
                <tr>
                    <td class="ps-3 text-muted">{{ $o['id'] }}</td>
                    <td class="fw-500">{{ $o['nama'] }}</td>
                    <td class="text-muted">{{ $o['kendaraan'] }}<br><small>{{ $o['plat'] }}</small></td>
                    <td class="text-muted">{{ $o['keluhan'] }}</td>
                    <td class="text-muted">{{ $o['waktu'] }}</td>
                    <td>
                        @if($o['status']==='Selesai') <span class="badge-selesai">Selesai</span>
                        @elseif($o['status']==='Dikerjakan') <span class="badge-dikerjakan">Dikerjakan</span>
                        @else <span class="badge-antri">Antri</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('mekanik.update-status') }}" class="btn btn-sm btn-outline-primary" style="font-size:11px;padding:2px 8px">
                            <i class="bi bi-pencil"></i> Update
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection