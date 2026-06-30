@extends('layouts.app')

@section('content')

<!-- Navbar -->
<nav class="navbar navbar-expand-lg fixed-top" style="background:rgba(26,26,46,0.95);backdrop-filter:blur(10px)">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('landing') }}">
            <div style="width:32px;height:32px;background:#e63946;border-radius:8px;display:flex;align-items:center;justify-content:center">
                <i class="bi bi-tools text-white" style="font-size:15px"></i>
            </div>
            <span style="color:#fff;font-weight:700;font-size:16px">Mitra Jaya Bengkel</span>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <i class="bi bi-list text-white fs-4"></i>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto align-items-center gap-1">
                <li class="nav-item"><a class="nav-link text-white-50" href="#layanan">Layanan</a></li>
                <li class="nav-item"><a class="nav-link text-white-50" href="#tentang">Tentang</a></li>
                <li class="nav-item"><a class="nav-link text-white-50" href="#testimoni">Testimoni</a></li>
                <li class="nav-item"><a class="nav-link text-white-50" href="#kontak">Kontak</a></li>
                <li class="nav-item ms-2">
                    <a href="{{ route('login') }}" class="btn btn-danger btn-sm px-4" style="border-radius:20px;font-weight:600">
                        <i class="bi bi-person-circle me-1"></i> Login
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero -->
<section style="min-height:100vh;background:linear-gradient(135deg,#1a1a2e 0%,#16213e 60%,#0f3460 100%);display:flex;align-items:center;padding-top:80px">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <span style="background:rgba(230,57,70,0.15);color:#e63946;font-size:12px;font-weight:600;padding:6px 14px;border-radius:20px;border:1px solid rgba(230,57,70,0.3)">
                    🔧 Bengkel Terpercaya Sejak 2005
                </span>
                <h1 style="color:#fff;font-size:48px;font-weight:800;line-height:1.2;margin-top:20px">
                    Servis Kendaraan <span style="color:#e63946">Cepat</span> & <span style="color:#e63946">Terpercaya</span>
                </h1>
                <p style="color:rgba(255,255,255,0.6);font-size:16px;margin:20px 0 32px;line-height:1.7">
                    Mitra Jaya Bengkel hadir dengan sistem manajemen modern berbasis digital. Pantau antrian, cek status servis, dan bayar secara cashless — semua dari genggaman tangan Anda.
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="{{ route('login') }}" class="btn btn-danger px-4 py-2" style="border-radius:8px;font-weight:600">
                        <i class="bi bi-calendar-check me-2"></i>Booking Sekarang
                    </a>
                    <a href="#layanan" class="btn btn-outline-light px-4 py-2" style="border-radius:8px;font-weight:600">
                        Lihat Layanan
                    </a>
                </div>
                <!-- Stats -->
                <div class="d-flex gap-4 mt-4">
                    <div>
                        <p style="color:#fff;font-size:24px;font-weight:700;margin:0">2.500+</p>
                        <p style="color:rgba(255,255,255,0.5);font-size:12px;margin:0">Pelanggan Puas</p>
                    </div>
                    <div style="border-left:1px solid rgba(255,255,255,0.1);padding-left:20px">
                        <p style="color:#fff;font-size:24px;font-weight:700;margin:0">20+</p>
                        <p style="color:rgba(255,255,255,0.5);font-size:12px;margin:0">Mekanik Berpengalaman</p>
                    </div>
                    <div style="border-left:1px solid rgba(255,255,255,0.1);padding-left:20px">
                        <p style="color:#fff;font-size:24px;font-weight:700;margin:0">18 thn</p>
                        <p style="color:rgba(255,255,255,0.5);font-size:12px;margin:0">Pengalaman</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 text-center mt-5 mt-lg-0">
                <div style="background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.1);border-radius:20px;padding:32px;display:inline-block">
                    <i class="bi bi-gear-wide-connected" style="font-size:120px;color:#e63946;opacity:0.8"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Layanan -->
<section id="layanan" style="padding:80px 0;background:#f8f9fa">
    <div class="container">
        <div class="text-center mb-5">
            <span style="color:#e63946;font-size:13px;font-weight:600;text-transform:uppercase;letter-spacing:1px">Layanan Kami</span>
            <h2 style="font-weight:800;margin-top:8px">Apa yang Kami Tawarkan</h2>
            <p class="text-muted" style="max-width:500px;margin:0 auto">Kami menyediakan berbagai layanan perawatan dan perbaikan kendaraan bermotor dengan teknisi berpengalaman</p>
        </div>
        <div class="row g-4">
            @foreach([
                ['icon'=>'bi-droplet-fill','color'=>'#dbeafe','icolor'=>'#1e40af','title'=>'Ganti Oli','desc'=>'Penggantian oli mesin, oli gardan, dan oli transmisi dengan produk terbaik'],
                ['icon'=>'bi-wrench-adjustable','color'=>'#fef3c7','icolor'=>'#92400e','title'=>'Servis Berkala','desc'=>'Perawatan rutin kendaraan sesuai jadwal untuk menjaga performa optimal'],
                ['icon'=>'bi-battery-charging','color'=>'#d1fae5','icolor'=>'#065f46','title'=>'Aki & Kelistrikan','desc'=>'Pengecekan dan penggantian aki, sistem kelistrikan, dan komponen elektrikal'],
                ['icon'=>'bi-disc','color'=>'#fee2e2','icolor'=>'#991b1b','title'=>'Rem & Ban','desc'=>'Perbaikan sistem pengereman, balancing, spooring, dan penggantian ban'],
                ['icon'=>'bi-thermometer-sun','color'=>'#fce7f3','icolor'=>'#9d174d','title'=>'AC Kendaraan','desc'=>'Servis AC, pengisian freon, dan perbaikan sistem pendingin kendaraan'],
                ['icon'=>'bi-car-front-fill','color'=>'#ede9fe','icolor'=>'#5b21b6','title'=>'Body & Cat','desc'=>'Perbaikan body kendaraan, poles, dan pengecatan dengan hasil rapi'],
            ] as $s)
            <div class="col-md-4">
                <div style="background:#fff;border-radius:12px;padding:24px;height:100%;border:1px solid #e9ecef;transition:box-shadow .2s" onmouseover="this.style.boxShadow='0 8px 30px rgba(0,0,0,0.08)'" onmouseout="this.style.boxShadow='none'">
                    <div style="width:48px;height:48px;background:{{$s['color']}};border-radius:12px;display:flex;align-items:center;justify-content:center;margin-bottom:16px">
                        <i class="bi {{$s['icon']}}" style="font-size:22px;color:{{$s['icolor']}}"></i>
                    </div>
                    <h6 style="font-weight:700;margin-bottom:8px">{{$s['title']}}</h6>
                    <p class="text-muted mb-0" style="font-size:13px;line-height:1.6">{{$s['desc']}}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Tentang -->
<section id="tentang" style="padding:80px 0;background:#fff">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div style="background:linear-gradient(135deg,#1a1a2e,#0f3460);border-radius:20px;padding:48px;text-align:center">
                    <i class="bi bi-award-fill" style="font-size:80px;color:#e63946"></i>
                    <p style="color:#fff;font-weight:700;font-size:20px;margin-top:16px">Bengkel Terbaik 2024</p>
                    <p style="color:rgba(255,255,255,0.5);font-size:13px">Penghargaan dari Asosiasi Bengkel Indonesia</p>
                </div>
            </div>
            <div class="col-lg-6">
                <span style="color:#e63946;font-size:13px;font-weight:600;text-transform:uppercase;letter-spacing:1px">Tentang Kami</span>
                <h2 style="font-weight:800;margin-top:8px;margin-bottom:16px">Bengkel Terpercaya dengan Teknologi Modern</h2>
                <p class="text-muted" style="line-height:1.8">Mitra Jaya Bengkel berdiri sejak tahun 2005 dan telah melayani ribuan pelanggan di Surabaya dan sekitarnya. Kami berkomitmen memberikan layanan terbaik dengan teknisi bersertifikat dan peralatan modern.</p>
                <p class="text-muted" style="line-height:1.8">Sistem manajemen digital kami memungkinkan pelanggan memantau antrian secara real-time, melakukan pembayaran cashless, dan mendapatkan notifikasi status servis langsung di smartphone.</p>
                <div class="row g-3 mt-2">
                    @foreach(['Teknisi Bersertifikat','Spare Part Original','Garansi Servis 30 Hari','Pembayaran Digital'] as $f)
                    <div class="col-6">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-danger"></i>
                            <span style="font-size:13px;font-weight:500">{{$f}}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimoni -->
<section id="testimoni" style="padding:80px 0;background:#f8f9fa">
    <div class="container">
        <div class="text-center mb-5">
            <span style="color:#e63946;font-size:13px;font-weight:600;text-transform:uppercase;letter-spacing:1px">Testimoni</span>
            <h2 style="font-weight:800;margin-top:8px">Kata Pelanggan Kami</h2>
        </div>
        <div class="row g-4">
            @foreach([
                ['nama'=>'Budi Santoso','kota'=>'Surabaya','bintang'=>5,'pesan'=>'Pelayanan sangat cepat dan ramah. Sistem antriannya keren, bisa pantau dari HP tanpa harus nunggu di bengkel terus.'],
                ['nama'=>'Siti Rahayu','kota'=>'Sidoarjo','bintang'=>5,'pesan'=>'Bayarnya gampang, bisa pakai QRIS. Mekaniknya juga profesional dan teliti. Pasti balik lagi!'],
                ['nama'=>'Agus Wijaya','kota'=>'Gresik','bintang'=>5,'pesan'=>'Harganya transparan, tidak ada biaya tersembunyi. Dapat notifikasi langsung pas kendaraan selesai diservis.'],
            ] as $t)
            <div class="col-md-4">
                <div style="background:#fff;border-radius:12px;padding:24px;height:100%;border:1px solid #e9ecef">
                    <div class="d-flex mb-3">
                        @for($i=0;$i<$t['bintang'];$i++)
                            <i class="bi bi-star-fill text-warning" style="font-size:14px"></i>
                        @endfor
                    </div>
                    <p style="font-size:14px;line-height:1.7;color:#495057;margin-bottom:20px">"{{ $t['pesan'] }}"</p>
                    <div class="d-flex align-items-center gap-2">
                        <div style="width:36px;height:36px;background:#e63946;border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-size:12px;font-weight:700">
                            {{ substr($t['nama'],0,1) }}
                        </div>
                        <div>
                            <p style="font-size:13px;font-weight:600;margin:0">{{ $t['nama'] }}</p>
                            <p style="font-size:11px;color:#adb5bd;margin:0">{{ $t['kota'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Kontak -->
<section id="kontak" style="padding:80px 0;background:#1a1a2e">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <span style="color:#e63946;font-size:13px;font-weight:600;text-transform:uppercase;letter-spacing:1px">Kontak Kami</span>
                <h2 style="color:#fff;font-weight:800;margin-top:8px">Hubungi Mitra Jaya Bengkel</h2>
                <div class="d-flex flex-column gap-3 mt-4">
                    @foreach([
                        ['icon'=>'bi-geo-alt-fill','text'=>'Jl. Ahmad Yani No. 123, Surabaya, Jawa Timur'],
                        ['icon'=>'bi-telephone-fill','text'=>'+62 821-3456-7890'],
                        ['icon'=>'bi-envelope-fill','text'=>'info@mitrajayabengkel.com'],
                        ['icon'=>'bi-clock-fill','text'=>'Senin - Sabtu: 08.00 - 17.00 WIB'],
                    ] as $k)
                    <div class="d-flex align-items-start gap-3">
                        <div style="width:36px;height:36px;background:rgba(230,57,70,0.15);border-radius:8px;display:flex;align-items:center;justify-content:center;min-width:36px">
                            <i class="bi {{ $k['icon'] }}" style="color:#e63946"></i>
                        </div>
                        <p style="color:rgba(255,255,255,0.7);margin:0;padding-top:6px;font-size:14px">{{ $k['text'] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-6">
                <div style="background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.1);border-radius:16px;padding:32px">
                    <h5 style="color:#fff;margin-bottom:20px;font-weight:700">Kirim Pesan</h5>
                    <div class="mb-3">
                        <input type="text" class="form-control" placeholder="Nama lengkap" style="background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.15);color:#fff;border-radius:8px;padding:10px 14px;font-size:13px">
                    </div>
                    <div class="mb-3">
                        <input type="email" class="form-control" placeholder="Email" style="background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.15);color:#fff;border-radius:8px;padding:10px 14px;font-size:13px">
                    </div>
                    <div class="mb-3">
                        <textarea class="form-control" rows="4" placeholder="Pesan Anda..." style="background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.15);color:#fff;border-radius:8px;padding:10px 14px;font-size:13px"></textarea>
                    </div>
                    <button class="btn btn-danger w-100" style="border-radius:8px;font-weight:600;padding:10px">
                        <i class="bi bi-send me-2"></i>Kirim Pesan
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer style="background:#111;padding:20px 0;text-align:center">
    <p style="color:rgba(255,255,255,0.3);font-size:12px;margin:0">© 2025 Mitra Jaya Bengkel. All rights reserved.</p>
</footer>

@endsection