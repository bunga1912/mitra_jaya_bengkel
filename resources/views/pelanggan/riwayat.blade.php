@extends('layouts.pelanggan')
@section('title','Riwayat Servis')
@section('page-title','Riwayat Servis')
@section('page-sub','Histori lengkap servis kendaraan Anda di Mitra Jaya Bengkel')

@section('content')
<div class="d-flex flex-column gap-3">
    @foreach($riwayat as $r)
    <div class="card-custom p-4">
        <div class="d-flex justify-content-between align-items-start mb-3">
            <div>
                <p style="font-size:11px;color:#6c757d;margin:0">{{ $r['id'] }} · {{ $r['tanggal'] }}</p>
                <h6 class="fw-600 mb-0">{{ $r['layanan'] }}</h6>
                <p style="font-size:12px;color:#6c757d;margin:0">{{ $r['kendaraan'] }} · Mekanik: {{ $r['mekanik'] }}</p>
            </div>
            <span class="badge-selesai">{{ $r['status'] }}</span>
        </div>
        @if(!empty($r['sparepart']))
        <div class="mb-3">
            <p style="font-size:11px;color:#6c757d;margin:0 0 4px;font-weight:600">Sparepart Digunakan</p>
            <div class="d-flex flex-wrap gap-1">
                @foreach($r['sparepart'] as $s)
                <span style="font-size:11px;background:#f3f4f6;color:#374151;padding:2px 8px;border-radius:4px">{{ $s }}</span>
                @endforeach
            </div>
        </div>
        @endif
        <div class="d-flex justify-content-between align-items-center">
            <p style="font-size:15px;font-weight:700;margin:0;color:#1f2937">{{ $r['total'] }}</p>
            <button class="btn btn-sm btn-outline-danger" style="font-size:12px;border-radius:8px" onclick="unduhInvoice('{{ $r['id'] }}')">
                <i class="bi bi-file-earmark-pdf me-1"></i>Unduh Invoice
            </button>
        </div>
    </div>
    @endforeach
</div>
@endsection

@push('scripts')
<script>
function unduhInvoice(id) {
    alert('Mengunduh invoice ' + id + '...\n(Terhubung ke PDF generator saat implementasi database)');
}
</script>
@endpush