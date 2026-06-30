@extends('layouts.pelanggan')
@section('title','Kirim Lokasi')
@section('page-title','Kirim Lokasi')
@section('page-sub','Kirim lokasi Anda untuk layanan jemput-antar kendaraan')

@section('content')
<div class="row g-4">
    <div class="col-md-5">
        <div class="card-custom p-4">
            <h6 class="fw-600 mb-3">Lokasi Saya</h6>
            <div id="lokasi-info" style="background:#f8f9fa;border-radius:10px;padding:16px;margin-bottom:16px;text-align:center">
                <i class="bi bi-geo-alt" style="font-size:36px;color:#dee2e6"></i>
                <p class="text-muted mt-2 mb-0" style="font-size:13px">Belum mendapatkan lokasi</p>
            </div>
            <button id="btn-lokasi" class="btn btn-primary w-100 mb-3" style="border-radius:8px;font-weight:600" onclick="dapatkanLokasi()">
                <i class="bi bi-crosshair me-2"></i>Dapatkan Lokasi Saya
            </button>
            <div class="mb-3">
                <label style="font-size:12px;font-weight:500;margin-bottom:4px;display:block">Atau input alamat manual</label>
                <textarea class="form-control" rows="3" id="alamat-manual" placeholder="Masukkan alamat lengkap..." style="font-size:13px;border-radius:8px"></textarea>
            </div>
            <div class="mb-3">
                <label style="font-size:12px;font-weight:500;margin-bottom:4px;display:block">Catatan tambahan</label>
                <input type="text" class="form-control" placeholder="Patokan lokasi, dll..." style="font-size:13px;border-radius:8px">
            </div>
            <button class="btn btn-success w-100" style="border-radius:8px;font-weight:600" onclick="kirimLokasi()">
                <i class="bi bi-send me-2"></i>Kirim Permintaan Jemput
            </button>
        </div>
    </div>
    <div class="col-md-7">
        <div class="card-custom" style="height:100%;min-height:400px">
            <div class="card-header-custom">
                <h6><i class="bi bi-map me-2"></i>Peta Lokasi</h6>
            </div>
            <div id="peta" style="height:350px;background:#e9ecef;display:flex;align-items:center;justify-content:center;flex-direction:column;gap:8px">
                <i class="bi bi-map" style="font-size:48px;color:#adb5bd"></i>
                <p class="text-muted" style="font-size:13px;margin:0">Aktifkan lokasi untuk melihat peta</p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function dapatkanLokasi() {
    const btn = document.getElementById('btn-lokasi');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Mendapatkan lokasi...';

    if(navigator.geolocation) {
        navigator.geolocation.getCurrentPosition((pos) => {
            const lat = pos.coords.latitude.toFixed(6);
            const lng = pos.coords.longitude.toFixed(6);
            document.getElementById('lokasi-info').innerHTML = `
                <i class="bi bi-geo-alt-fill" style="font-size:36px;color:#22c55e"></i>
                <p class="mt-2 mb-0 fw-600" style="font-size:14px;color:#065f46">Lokasi Berhasil Didapat</p>
                <p class="mb-0 text-muted" style="font-size:12px">Lat: ${lat}</p>
                <p class="mb-0 text-muted" style="font-size:12px">Long: ${lng}</p>
            `;
            document.getElementById('peta').innerHTML = `
                <iframe width="100%" height="350"
                    src="https://maps.google.com/maps?q=${lat},${lng}&z=15&output=embed"
                    style="border:0" allowfullscreen loading="lazy"></iframe>
            `;
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-crosshair me-2"></i>Perbarui Lokasi';
        }, () => {
            // Fallback jika GPS ditolak — pakai koordinat Surabaya
            document.getElementById('lokasi-info').innerHTML = `
                <i class="bi bi-exclamation-circle" style="font-size:36px;color:#f59e0b"></i>
                <p class="mt-2 mb-0" style="font-size:13px;color:#92400e">Izin lokasi ditolak.<br>Gunakan input alamat manual.</p>
            `;
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-crosshair me-2"></i>Coba Lagi';
        });
    }
}

function kirimLokasi() {
    const alamat = document.getElementById('alamat-manual').value;
    alert('Permintaan jemput berhasil dikirim!\nAdmin akan segera menghubungi Anda.');
}
</script>
@endpush