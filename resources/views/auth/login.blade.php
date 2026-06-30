@extends('layouts.app')

@section('content')
<div style="min-height:100vh;background:linear-gradient(135deg,#1a1a2e 0%,#16213e 50%,#0f3460 100%)" class="d-flex align-items-center justify-content-center">
    <div style="width:100%;max-width:420px;padding:16px">

        <!-- Logo -->
        <div class="text-center mb-4">
            <div style="width:60px;height:60px;background:#e63946;border-radius:16px;display:flex;align-items:center;justify-content:center;margin:0 auto 14px">
                <i class="bi bi-tools text-white" style="font-size:28px"></i>
            </div>
            <h4 style="color:#fff;font-weight:700;margin:0">Mitra Jaya Bengkel</h4>
            <p style="color:rgba(255,255,255,0.5);font-size:13px;margin-top:4px">Masuk ke sistem manajemen bengkel</p>
        </div>

        <!-- Card -->
        <div style="background:#fff;border-radius:16px;padding:32px">

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" style="font-size:13px">
                    <i class="bi bi-exclamation-circle me-1"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <h5 style="font-weight:700;margin-bottom:6px">Selamat datang 👋</h5>
            <p style="color:#6c757d;font-size:13px;margin-bottom:24px">Masuk menggunakan akun yang terdaftar</p>

            <!-- Form login -->
            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label style="font-size:13px;font-weight:500;margin-bottom:6px;display:block">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                        class="form-control @error('email') is-invalid @enderror"
                        placeholder="email@mitrajaya.com"
                        style="font-size:13px;padding:10px 14px;border-radius:8px">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-4">
                    <label style="font-size:13px;font-weight:500;margin-bottom:6px;display:block">Password</label>
                    <input type="password" name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="••••••••"
                        style="font-size:13px;padding:10px 14px;border-radius:8px">
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-danger w-100" style="padding:10px;font-weight:600;border-radius:8px">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                </button>
            </form>

            <!-- Divider -->
            <div class="d-flex align-items-center gap-2 my-3">
                <hr style="flex:1;margin:0">
                <span style="font-size:12px;color:#adb5bd">atau</span>
                <hr style="flex:1;margin:0">
            </div>

            <!-- Google login -->
            <a href="#" class="btn btn-outline-secondary w-100 d-flex align-items-center justify-content-center gap-2" style="padding:10px;font-size:13px;border-radius:8px">
                <svg width="16" height="16" viewBox="0 0 24 24">
                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                </svg>
                Masuk dengan Google
            </a>

            <!-- Hint dummy -->
            <div style="margin-top:20px;background:#f8f9fa;border-radius:8px;padding:12px">
                <p style="font-size:11px;color:#6c757d;margin:0 0 6px;font-weight:600">Akun Demo:</p>
                <p style="font-size:11px;color:#6c757d;margin:0">admin@mitrajaya.com / admin123</p>
                <p style="font-size:11px;color:#6c757d;margin:0">mekanik@mitrajaya.com / mekanik123</p>
                <p style="font-size:11px;color:#6c757d;margin:0">kasir@mitrajaya.com / kasir123</p>
                <p style="font-size:11px;color:#6c757d;margin:0">pelanggan@mitrajaya.com / pelanggan123</p>
            </div>
        </div>

        <p class="text-center mt-3" style="color:rgba(255,255,255,0.3);font-size:12px">
            © 2025 Mitra Jaya Bengkel. All rights reserved.
        </p>
    </div>
</div>
@endsection