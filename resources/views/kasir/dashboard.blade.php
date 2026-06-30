@extends('layouts.kasir')
@section('title','Dashboard Kasir')
@section('page-title','Dashboard')
@section('page-sub','Ringkasan transaksi dan absensi hari ini')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:#d1fae5"><i class="bi bi-receipt" style="color:#065f46"></i></div>
            <p style="font-size:24px;font-weight:700;margin:0">{{ $data['transaksi_hari_ini'] }}</p>
            <p style="font-size:12px;color:#6c757d;margin:0">Transaksi Hari Ini</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fef3c7"><i class="bi bi-hourglass-split" style="color:#92400e"></i></div>
            <p style="font-size:24px;font-weight:700;margin:0;color:#d97706">{{ $data['pending_bayar'] }}</p>
            <p style="font-size:12px;color:#6c757d;margin:0">Pending Pembayaran</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:#d1fae5"><i class="bi bi-cash-stack" style="color:#065f46"></i></div>
            <p style="font-size:20px;font-weight:700;margin:0">{{ $data['total_pendapatan'] }}</p>
            <p style="font-size:12px;color:#6c757d;margin:0">Total Pendapatan</p>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-7">
        <div class="card-custom">
            <div class="card-header-custom">
                <h6><i class="bi bi-receipt me-2"></i>Transaksi Terbaru</h6>
                <a href="{{ route('kasir.pembayaran') }}" class="btn btn-sm btn-outline-success" style="font-size:12px">Proses Bayar</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0" style="font-size:13px">
                    <thead style="background:#f8f9fa">
                        <tr>
                            <th class="ps-3">ID</th>
                            <th>Pelanggan</th>
                            <th>Layanan</th>
                            <th>Total</th>
                            <th>Metode</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data['transaksi'] as $t)
                        <tr>
                            <td class="ps-3 text-muted" style="font-size:11px">{{ $t['id'] }}</td>
                            <td class="fw-500">{{ $t['nama'] }}</td>
                            <td class="text-muted">{{ $t['layanan'] }}</td>
                            <td class="fw-500">{{ $t['total'] }}</td>
                            <td class="text-muted">{{ $t['metode'] }}</td>
                            <td>
                                @if($t['status']==='Lunas') <span class="badge-lunas">Lunas</span>
                                @else <span class="badge-pending">Pending</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card-custom">
            <div class="card-header-custom">
                <h6><i class="bi bi-wifi me-2"></i>Absensi NFC Hari Ini</h6>
                <a href="{{ route('kasir.nfc') }}" class="btn btn-sm btn-outline-primary" style="font-size:12px">Buka Absensi</a>
            </div>
            <div class="p-3">
                @foreach($data['absensi'] as $a)
                <div class="d-flex align-items-center justify-content-between p-2 mb-2" style="background:#f8f9fa;border-radius:8px">
                    <div class="d-flex align-items-center gap-2">
                        <div style="width:32px;height:32px;border-radius:50%;background:#2d6a4f;color:#fff;font-size:11px;font-weight:700;display:flex;align-items:center;justify-content:center">
                            {{ substr($a['nama'],0,1) }}
                        </div>
                        <div>
                            <p style="font-size:13px;font-weight:500;margin:0">{{ $a['nama'] }}</p>
                            <p style="font-size:11px;color:#6c757d;margin:0">{{ $a['waktu'] }}</p>
                        </div>
                    </div>
                    @if($a['status']==='Hadir') <span class="badge-hadir">Hadir</span>
                    @else <span class="badge-belum">Belum Absen</span>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection