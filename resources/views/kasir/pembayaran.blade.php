@extends('layouts.kasir')
@section('title','Pembayaran')
@section('page-title','Proses Pembayaran')
@section('page-sub','Pilih order dan proses pembayaran pelanggan')

@section('content')
<div class="row g-4">
    @foreach($orders as $o)
    <div class="col-md-6">
        <div class="card-custom p-4">
            <div class="d-flex justify-content-between mb-3">
                <div>
                    <p style="font-size:11px;color:#6c757d;margin:0">{{ $o['id'] }}</p>
                    <h6 class="fw-600 mb-0">{{ $o['nama'] }}</h6>
                    <p style="font-size:12px;color:#6c757d;margin:0">{{ $o['kendaraan'] }}</p>
                </div>
                <span class="badge-pending">Pending</span>
            </div>
            <div style="background:#f8f9fa;border-radius:8px;padding:12px;margin-bottom:12px">
                <p style="font-size:12px;font-weight:600;margin:0 0 6px">Rincian Tagihan</p>
                <p style="font-size:12px;margin:0 0 2px">Jasa: {{ $o['jasa'] }}</p>
                @foreach($o['sparepart'] as $s)
                <p style="font-size:12px;margin:0 0 2px;color:#6c757d">• {{ $s }}</p>
                @endforeach
                <hr style="margin:8px 0">
                <p style="font-size:14px;font-weight:700;margin:0">Total: {{ $o['total'] }}</p>
            </div>
            <div class="mb-3">
                <label style="font-size:12px;font-weight:500;margin-bottom:6px;display:block">Metode Pembayaran</label>
                <div class="row g-2">
                    @foreach(['QRIS','Transfer Bank','E-Wallet','Tunai'] as $m)
                    <div class="col-6">
                        <label style="border:1px solid #dee2e6;border-radius:8px;padding:8px 10px;cursor:pointer;display:flex;align-items:center;gap:8px;font-size:12px;width:100%">
                            <input type="radio" name="metode_{{ $o['id'] }}" value="{{ $m }}"> {{ $m }}
                        </label>
                    </div>
                    @endforeach
                </div>
            </div>
            <button class="btn btn-success w-100" style="border-radius:8px;font-weight:600" onclick="prosesBayar(this,'{{ $o['total'] }}')">
                <i class="bi bi-credit-card me-2"></i>Proses Pembayaran {{ $o['total'] }}
            </button>
        </div>
    </div>
    @endforeach
</div>
@endsection

@push('scripts')
<script>
function prosesBayar(btn, total) {
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';
    setTimeout(() => {
        alert('Pembayaran ' + total + ' berhasil!\nInvoice PDF sedang digenerate...');
        btn.innerHTML = '<i class="bi bi-check-circle me-2"></i>Pembayaran Berhasil';
        btn.className = 'btn btn-outline-success w-100';
    }, 2000);
}
</script>
@endpush