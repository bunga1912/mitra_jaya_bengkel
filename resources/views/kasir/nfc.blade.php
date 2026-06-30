@extends('layouts.kasir')
@section('title','Absensi NFC')
@section('page-title','Absensi NFC')
@section('page-sub','Tap kartu NFC untuk mencatat kehadiran pegawai')

@section('content')
<div class="row g-4">
    <div class="col-md-5">
        <div class="card-custom p-4 text-center">
            <div id="nfc-area" style="border:3px dashed #dee2e6;border-radius:16px;padding:40px 20px;cursor:pointer;transition:.2s" onclick="simulasiNFC()">
                <i class="bi bi-wifi" style="font-size:60px;color:#dee2e6" id="nfc-icon"></i>
                <h5 class="mt-3 fw-600" id="nfc-text">Tap Kartu NFC</h5>
                <p class="text-muted" style="font-size:13px" id="nfc-sub">Dekatkan kartu NFC pegawai ke perangkat</p>
            </div>
            <p class="text-muted mt-3" style="font-size:11px">* Klik area di atas untuk simulasi tap NFC</p>
            <hr>
            <p style="font-size:12px;color:#6c757d">Simulasi kartu NFC:</p>
            <div class="d-flex flex-column gap-2">
                <button class="btn btn-outline-secondary btn-sm" onclick="simulasiNFCManual('NFC-001','Budi Mekanik','Mekanik')">Tap: Budi Mekanik</button>
                <button class="btn btn-outline-secondary btn-sm" onclick="simulasiNFCManual('NFC-002','Siti Kasir','Kasir')">Tap: Siti Kasir</button>
                <button class="btn btn-outline-secondary btn-sm" onclick="simulasiNFCManual('NFC-003','Riko Mekanik','Mekanik')">Tap: Riko Mekanik</button>
            </div>
        </div>
    </div>
    <div class="col-md-7">
        <div class="card-custom">
            <div class="card-header-custom">
                <h6><i class="bi bi-people me-2"></i>Rekap Absensi Hari Ini</h6>
                <span style="font-size:12px;color:#6c757d">{{ now()->format('d M Y') }}</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0" style="font-size:13px">
                    <thead style="background:#f8f9fa">
                        <tr>
                            <th class="ps-3">Pegawai</th>
                            <th>Role</th>
                            <th>Waktu Masuk</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="tabel-absensi">
                        @foreach($absensi as $a)
                        <tr>
                            <td class="ps-3 fw-500">{{ $a['nama'] }}</td>
                            <td class="text-muted">{{ $a['role'] }}</td>
                            <td class="text-muted">{{ $a['waktu'] }}</td>
                            <td>
                                @if($a['status']==='Hadir') <span class="badge-hadir">Hadir</span>
                                @else <span class="badge-belum">Belum Absen</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const nfcData = {
    'NFC-001': { nama:'Budi Mekanik', role:'Mekanik' },
    'NFC-002': { nama:'Siti Kasir', role:'Kasir' },
    'NFC-003': { nama:'Riko Mekanik', role:'Mekanik' },
};

let nfcIndex = 0;
const nfcKeys = Object.keys(nfcData);

function simulasiNFC() {
    const key = nfcKeys[nfcIndex % nfcKeys.length];
    nfcIndex++;
    simulasiNFCManual(key, nfcData[key].nama, nfcData[key].role);
}

function simulasiNFCManual(id, nama, role) {
    const area = document.getElementById('nfc-area');
    const icon = document.getElementById('nfc-icon');
    const text = document.getElementById('nfc-text');
    const sub  = document.getElementById('nfc-sub');

    area.style.borderColor = '#22c55e';
    area.style.background = '#f0fdf4';
    icon.style.color = '#22c55e';
    icon.className = 'bi bi-check-circle-fill';
    text.textContent = nama + ' ✓';
    sub.textContent = role + ' — ' + new Date().toLocaleTimeString('id-ID',{hour:'2-digit',minute:'2-digit'});

    setTimeout(() => {
        area.style.borderColor = '#dee2e6';
        area.style.background = '';
        icon.style.color = '#dee2e6';
        icon.className = 'bi bi-wifi';
        text.textContent = 'Tap Kartu NFC';
        sub.textContent = 'Dekatkan kartu NFC pegawai ke perangkat';
    }, 2500);
}
</script>
@endpush