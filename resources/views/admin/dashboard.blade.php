@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')
@section('page-sub', 'Ringkasan operasional bengkel hari ini')

@section('content')

<!-- Stat cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#dbeafe">
                <i class="bi bi-people-fill" style="color:#1e40af"></i>
            </div>
            <p class="stat-value">{{ $data['antrian_hari_ini'] }}</p>
            <p class="stat-label">Antrian Hari Ini</p>
            <p class="stat-change text-success"><i class="bi bi-arrow-up"></i> +3 dari kemarin</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#d1fae5">
                <i class="bi bi-check-circle-fill" style="color:#065f46"></i>
            </div>
            <p class="stat-value">{{ $data['servis_selesai'] }}</p>
            <p class="stat-label">Servis Selesai</p>
            <p class="stat-change text-success"><i class="bi bi-arrow-up"></i> 66% dari antrian</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fef3c7">
                <i class="bi bi-cash-stack" style="color:#92400e"></i>
            </div>
            <p class="stat-value" style="font-size:20px">{{ $data['pendapatan'] }}</p>
            <p class="stat-label">Pendapatan Hari Ini</p>
            <p class="stat-change text-success"><i class="bi bi-arrow-up"></i> +12% minggu ini</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fee2e2">
                <i class="bi bi-exclamation-triangle-fill" style="color:#991b1b"></i>
            </div>
            <p class="stat-value" style="color:#dc2626">{{ $data['stok_menipis'] }}</p>
            <p class="stat-label">Stok Menipis</p>
            <p class="stat-change text-danger"><i class="bi bi-arrow-down"></i> Perlu restock</p>
        </div>
    </div>
</div>

<!-- Table + Antrian -->
<div class="row g-3">
    <!-- Order terbaru -->
    <div class="col-md-8">
        <div class="card-custom">
            <div class="card-header-custom">
                <h6><i class="bi bi-clipboard-list me-2"></i>Order Servis Terbaru</h6>
                <a href="#" class="btn btn-sm btn-outline-danger">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0" style="font-size:13px">
                    <thead style="background:#f8f9fa">
                        <tr>
                            <th class="ps-3">Pelanggan</th>
                            <th>Kendaraan</th>
                            <th>Keluhan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data['orders'] as $order)
                        <tr>
                            <td class="ps-3 fw-500">{{ $order['nama'] }}</td>
                            <td class="text-muted">{{ $order['kendaraan'] }}</td>
                            <td class="text-muted">{{ $order['keluhan'] }}</td>
                            <td>
                                @if($order['status'] === 'Selesai')
                                    <span class="badge-status badge-selesai">Selesai</span>
                                @elseif($order['status'] === 'Dikerjakan')
                                    <span class="badge-status badge-dikerjakan">Dikerjakan</span>
                                @else
                                    <span class="badge-status badge-antri">Antri</span>
                                @endif
                            </td>
                            <td>
                                <button class="btn btn-sm btn-outline-secondary" style="font-size:11px;padding:2px 8px">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Antrian live -->
    <div class="col-md-4">
        <div class="card-custom h-100">
            <div class="card-header-custom">
                <h6><i class="bi bi-list-ol me-2"></i>Antrian Live</h6>
                <span class="sse-badge">
                    <span class="sse-dot"></span> SSE
                </span>
            </div>
            <div class="p-3">
                @foreach($data['antrian'] as $item)
                    <div class="antrian-item
                        @if($item['status'] === 'Selesai') antrian-selesai
                        @elseif($item['status'] === 'Dikerjakan') antrian-dikerjakan
                        @else antrian-antri @endif">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <span class="fw-600" style="font-size:13px">No. {{ $item['no'] }} — {{ $item['nama'] }}</span>
                                <div style="font-size:11px;color:#6c757d;margin-top:2px">{{ $item['kendaraan'] }}</div>
                            </div>
                            <span style="font-size:11px;color:#6c757d">{{ $item['status'] }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

@endsection