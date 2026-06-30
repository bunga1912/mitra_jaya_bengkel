@extends('layouts.mekanik')
@section('title','Scan QR')
@section('page-title','Scan QR Kartu Servis')
@section('page-sub','Arahkan kamera ke QR code pada kartu servis kendaraan')

@section('content')
<div class="row g-4">
    <div class="col-md-5">
        <div class="card-custom p-4 text-center">
            <h6 class="fw-600 mb-3">Kamera Scanner</h6>
            <div id="reader" style="width:100%;border-radius:12px;overflow:hidden;border:2px dashed #dee2e6"></div>
            <p class="text-muted mt-3" style="font-size:12px">Posisikan QR code di dalam kotak scanner</p>
            <button id="btn-start" class="btn btn-primary w-100 mt-2" style="border-radius:8px">
                <i class="bi bi-camera me-2"></i>Aktifkan Kamera
            </button>
            <button id="btn-stop" class="btn btn-outline-danger w-100 mt-2 d-none" style="border-radius:8px">
                <i class="bi bi-stop-circle me-2"></i>Hentikan Kamera
            </button>
            <hr>
            <p style="font-size:12px;color:#6c757d">Atau input manual:</p>
            <div class="input-group">
                <input type="text" id="manual-input" class="form-control" placeholder="Nomor kartu servis..." style="font-size:13px;border-radius:8px 0 0 8px">
                <button class="btn btn-outline-secondary" onclick="cariManual()" style="border-radius:0 8px 8px 0;font-size:13px">Cari</button>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card-custom p-4" id="result-card" style="display:none">
            <div class="d-flex align-items-center gap-2 mb-3">
                <i class="bi bi-check-circle-fill text-success" style="font-size:20px"></i>
                <h6 class="mb-0 fw-600">Data Kendaraan Ditemukan</h6>
            </div>
            <div class="row g-3">
                <div class="col-6">
                    <p style="font-size:11px;color:#6c757d;margin:0">Nama Pelanggan</p>
                    <p style="font-size:14px;font-weight:600;margin:0" id="res-nama">-</p>
                </div>
                <div class="col-6">
                    <p style="font-size:11px;color:#6c757d;margin:0">No. Plat</p>
                    <p style="font-size:14px;font-weight:600;margin:0" id="res-plat">-</p>
                </div>
                <div class="col-6">
                    <p style="font-size:11px;color:#6c757d;margin:0">Kendaraan</p>
                    <p style="font-size:14px;font-weight:600;margin:0" id="res-kendaraan">-</p>
                </div>
                <div class="col-6">
                    <p style="font-size:11px;color:#6c757d;margin:0">Tahun</p>
                    <p style="font-size:14px;font-weight:600;margin:0" id="res-tahun">-</p>
                </div>
            </div>
            <hr>
            <h6 class="fw-600 mb-2" style="font-size:13px">Riwayat Servis Terakhir</h6>
            <div id="res-riwayat"></div>
            <a href="{{ route('mekanik.update-status') }}" class="btn btn-primary w-100 mt-3" style="border-radius:8px;font-size:13px">
                <i class="bi bi-clipboard-check me-2"></i>Buka Order Servis
            </a>
        </div>

        <div class="card-custom p-4" id="empty-card">
            <div class="text-center py-4">
                <i class="bi bi-qr-code" style="font-size:60px;color:#dee2e6"></i>
                <p class="text-muted mt-3" style="font-size:13px">Belum ada hasil scan.<br>Aktifkan kamera dan scan QR code kartu servis.</p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
// Data dummy kendaraan
const dummyData = {
    'KRD-001': { nama:'Budi Santoso', plat:'L 1234 AB', kendaraan:'Honda Beat', tahun:'2020', riwayat:['15 Jun 2025 — Ganti Oli','02 Mei 2025 — Servis Berkala'] },
    'KRD-002': { nama:'Siti Rahayu', plat:'L 5678 CD', kendaraan:'Yamaha NMAX', tahun:'2022', riwayat:['10 Jun 2025 — Servis Berkala'] },
    'KRD-003': { nama:'Agus Wijaya', plat:'L 9012 EF', kendaraan:'Suzuki GSX', tahun:'2021', riwayat:['01 Apr 2025 — Ganti Ban'] },
};

let html5Qr = null;

document.getElementById('btn-start').addEventListener('click', function() {
    html5Qr = new Html5Qrcode("reader");
    html5Qr.start({ facingMode:"environment" }, { fps:10, qrbox:200 }, (text) => {
        tampilkanHasil(text);
        html5Qr.stop();
        document.getElementById('btn-start').classList.remove('d-none');
        document.getElementById('btn-stop').classList.add('d-none');
    }, () => {});
    this.classList.add('d-none');
    document.getElementById('btn-stop').classList.remove('d-none');
});

document.getElementById('btn-stop').addEventListener('click', function() {
    if(html5Qr) html5Qr.stop();
    this.classList.add('d-none');
    document.getElementById('btn-start').classList.remove('d-none');
});

function cariManual() {
    const kode = document.getElementById('manual-input').value.trim().toUpperCase();
    tampilkanHasil(kode);
}

function tampilkanHasil(kode) {
    const d = dummyData[kode];
    if(d) {
        document.getElementById('res-nama').textContent = d.nama;
        document.getElementById('res-plat').textContent = d.plat;
        document.getElementById('res-kendaraan').textContent = d.kendaraan;
        document.getElementById('res-tahun').textContent = d.tahun;
        document.getElementById('res-riwayat').innerHTML = d.riwayat.map(r => `<div style="font-size:12px;padding:6px 10px;background:#f8f9fa;border-radius:6px;margin-bottom:4px"><i class="bi bi-clock me-1 text-muted"></i>${r}</div>`).join('');
        document.getElementById('result-card').style.display = 'block';
        document.getElementById('empty-card').style.display = 'none';
    } else {
        alert('QR Code atau kode tidak ditemukan. Coba: KRD-001, KRD-002, KRD-003');
    }
}
</script>
@endpush