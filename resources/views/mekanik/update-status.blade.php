@extends('layouts.mekanik')
@section('title','Update Status')
@section('page-title','Update Status Pengerjaan')
@section('page-sub','Perbarui status servis kendaraan yang sedang dikerjakan')

@section('content')
<div class="row g-3">
    @foreach($orders as $o)
    <div class="col-md-6">
        <div class="card-custom p-4">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <p style="font-size:11px;color:#6c757d;margin:0">{{ $o['id'] }}</p>
                    <h6 class="fw-600 mb-0">{{ $o['nama'] }}</h6>
                    <p style="font-size:12px;color:#6c757d;margin:0">{{ $o['kendaraan'] }} · {{ $o['plat'] }}</p>
                </div>
                @if($o['status']==='Selesai') <span class="badge-selesai">Selesai</span>
                @elseif($o['status']==='Dikerjakan') <span class="badge-dikerjakan">Dikerjakan</span>
                @else <span class="badge-antri">Antri</span>
                @endif
            </div>
            <div style="background:#f8f9fa;border-radius:8px;padding:10px 12px;margin-bottom:12px">
                <p style="font-size:11px;color:#6c757d;margin:0">Keluhan</p>
                <p style="font-size:13px;margin:0">{{ $o['keluhan'] }}</p>
            </div>
            @if(!empty($o['sparepart']))
            <div class="mb-3">
                <p style="font-size:11px;color:#6c757d;margin:0 0 4px">Sparepart</p>
                @foreach($o['sparepart'] as $s)
                <span style="font-size:11px;background:#dbeafe;color:#1e40af;padding:2px 8px;border-radius:4px;margin-right:4px;margin-bottom:4px;display:inline-block">{{ $s }}</span>
                @endforeach
            </div>
            @endif
            <div class="mb-3">
                <label style="font-size:12px;font-weight:500;margin-bottom:4px;display:block">Catatan</label>
                <textarea class="form-control" rows="2" style="font-size:12px;border-radius:8px" placeholder="Tambahkan catatan pengerjaan...">{{ $o['catatan'] }}</textarea>
            </div>
            <div class="d-flex gap-2">
                @if($o['status']==='Antri')
                <button class="btn btn-warning btn-sm flex-1" style="border-radius:8px;font-size:12px;flex:1" onclick="updateStatus(this,'Dikerjakan')">
                    <i class="bi bi-gear me-1"></i>Kerjakan
                </button>
                @endif
                @if($o['status']==='Dikerjakan')
                <button class="btn btn-success btn-sm flex-1" style="border-radius:8px;font-size:12px;flex:1" onclick="updateStatus(this,'Selesai')">
                    <i class="bi bi-check-circle me-1"></i>Selesai
                </button>
                @endif
                @if($o['status']==='Selesai')
                <button class="btn btn-outline-secondary btn-sm flex-1" style="border-radius:8px;font-size:12px;flex:1" disabled>
                    <i class="bi bi-check-all me-1"></i>Sudah Selesai
                </button>
                @endif
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection

@push('scripts')
<script>
function updateStatus(btn, status) {
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Menyimpan...';
    setTimeout(() => {
        alert('Status berhasil diperbarui menjadi: ' + status + '\n(Notifikasi SSE dikirim ke pelanggan)');
        location.reload();
    }, 1000);
}
</script>
@endpush