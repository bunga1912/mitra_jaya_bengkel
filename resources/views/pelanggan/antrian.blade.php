@extends('layouts.pelanggan')
@section('title','Antrian Live')
@section('page-title','Antrian Live')
@section('page-sub','Pantau posisi antrian servis kendaraan Anda secara real-time')

@section('content')
<div class="row g-4">
    <div class="col-md-8">
        <div class="card-custom">
            <div class="card-header-custom">
                <h6><i class="bi bi-list-ol me-2"></i>Daftar Antrian</h6>
                <span style="font-size:10px;background:#d1fae5;color:#065f46;padding:2px 8px;border-radius:20px;display:flex;align-items:center;gap:4px">
                    <span class="sse-dot"></span> Live SSE
                </span>
            </div>
            <div class="p-3">
                @foreach($antrian as $a)
                <div style="padding:14px;border-radius:10px;margin-bottom:8px;border-left:4px solid transparent;
                    {{ $a['nama']==='Anda' ? 'background:#faf5ff;border-color:#6a0572;' : ($a['status']==='Selesai' ? 'background:#f0fdf4;border-color:#22c55e;' : ($a['status']==='Dikerjakan' ? 'background:#fffbeb;border-color:#f59e0b;' : 'background:#f8fafc;border-color:#cbd5e1;')) }}">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center gap-3">
                            <div style="width:36px;height:36px;border-radius:50%;background:{{ $a['nama']==='Anda' ? '#6a0572' : '#e9ecef' }};color:{{ $a['nama']==='Anda' ? '#fff' : '#495057' }};display:flex;align-items:center;justify-content:center;font-weight:700;font-size:14px">
                                {{ $a['no'] }}
                            </div>
                            <div>
                                <p style="font-size:13px;font-weight:{{ $a['nama']==='Anda' ? '700' : '500' }};margin:0;color:{{ $a['nama']==='Anda' ? '#6a0572' : 'inherit' }}">
                                    {{ $a['nama'] }} @if($a['nama']==='Anda') <span style="font-size:10px;background:#6a0572;color:#fff;padding:1px 6px;border-radius:4px;margin-left:4px">ANDA</span> @endif
                                </p>
                                <p style="font-size:11px;color:#6c757d;margin:0">{{ $a['kendaraan'] }} · {{ $a['keluhan'] }}</p>
                            </div>
                        </div>
                        <div class="text-end">
                            @if($a['status']==='Selesai') <span class="badge-selesai">Selesai</span>
                            @elseif($a['status']==='Dikerjakan') <span class="badge-dikerjakan">Dikerjakan</span>
                            @else <span class="badge-antri">Antri</span>
                            @endif
                            <p style="font-size:11px;color:#6c757d;margin:4px 0 0">{{ $a['estimasi'] }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card-custom p-4 text-center">
            <p style="font-size:12px;color:#6c757d;margin:0">Nomor Antrian Anda</p>
            <div style="font-size:64px;font-weight:800;color:#6a0572;line-height:1">3</div>
            <p style="font-size:13px;color:#6c757d">dari 4 antrian</p>
            <div style="background:#faf5ff;border-radius:10px;padding:12px;margin-top:8px">
                <p style="font-size:12px;color:#6a0572;margin:0;font-weight:600">Estimasi Waktu</p>
                <p style="font-size:22px;font-weight:700;color:#6a0572;margin:0" id="timer">45:00</p>
                <p style="font-size:11px;color:#9ca3af;margin:0">menit tersisa</p>
            </div>
            <div style="background:#f0fdf4;border-radius:10px;padding:10px;margin-top:8px">
                <p style="font-size:11px;color:#065f46;margin:0">
                    <i class="bi bi-wifi me-1"></i>
                    Terhubung via SSE · Update otomatis
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Simulasi countdown timer
let sisa = 45 * 60;
const timer = document.getElementById('timer');
setInterval(() => {
    if(sisa > 0) {
        sisa--;
        const m = Math.floor(sisa/60).toString().padStart(2,'0');
        const s = (sisa%60).toString().padStart(2,'0');
        timer.textContent = m + ':' + s;
    }
}, 1000);
</script>
@endpush