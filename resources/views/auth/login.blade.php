@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
<style>
    body { background: #f0f3f8; }

    .login-wrapper {
        min-height: 85vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .login-card {
        display: flex;
        width: 100%;
        max-width: 900px;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 15px 40px rgba(26, 60, 94, 0.18);
        background: #fff;
    }

    /* Panel kiri — branding */
    .login-brand {
        flex: 1;
        background: linear-gradient(135deg, #1a3c5e 0%, #2d6a9f 60%, #ff7a00 180%);
        color: #fff;
        padding: 48px 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        position: relative;
    }

    .login-brand::before {
        content: '';
        position: absolute;
        top: -50px; right: -50px;
        width: 200px; height: 200px;
        background: rgba(255,255,255,0.07);
        border-radius: 50%;
    }

    .login-brand::after {
        content: '';
        position: absolute;
        bottom: -70px; left: -40px;
        width: 220px; height: 220px;
        background: rgba(255,122,0,0.15);
        border-radius: 50%;
    }

    .login-brand .brand-icon {
        font-size: 3rem;
        margin-bottom: 14px;
    }

    .login-brand h1 {
        font-size: 1.7rem;
        font-weight: 800;
        letter-spacing: 0.5px;
        margin-bottom: 6px;
    }

    .login-brand .company {
        font-size: 0.95rem;
        opacity: 0.85;
        margin-bottom: 24px;
    }

    .login-brand ul {
        list-style: none;
        padding: 0;
        margin: 0;
        font-size: 0.9rem;
    }

    .login-brand ul li {
        margin-bottom: 10px;
        opacity: 0.9;
    }

    .login-brand ul li i {
        color: #ffb066;
        margin-right: 8px;
    }

    /* Panel kanan — form */
    .login-form-panel {
        flex: 1;
        padding: 48px 44px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .login-form-panel h2 {
        font-size: 1.4rem;
        font-weight: 700;
        color: #1a3c5e;
        margin-bottom: 4px;
    }

    .login-form-panel .subtitle {
        color: #8a94a6;
        font-size: 0.9rem;
        margin-bottom: 28px;
    }

    .form-label-custom {
        font-weight: 600;
        font-size: 0.85rem;
        color: #344256;
        margin-bottom: 6px;
    }

    .input-group-custom {
        position: relative;
        margin-bottom: 18px;
    }

    .input-group-custom .form-control {
        padding: 11px 14px 11px 42px;
        border-radius: 10px;
        border: 1.5px solid #dde3ec;
        font-size: 0.93rem;
        transition: all 0.2s;
    }

    .input-group-custom .form-control:focus {
        border-color: #2d6a9f;
        box-shadow: 0 0 0 3px rgba(45, 106, 159, 0.12);
    }

    .input-group-custom i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #8a94a6;
        font-size: 1rem;
        z-index: 5;
    }

    .btn-login {
        background: linear-gradient(135deg, #1a3c5e, #2d6a9f);
        color: #fff;
        border: none;
        padding: 12px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.95rem;
        width: 100%;
        letter-spacing: 0.3px;
        transition: all 0.25s;
    }

    .btn-login:hover {
        background: linear-gradient(135deg, #16334f, #25588a);
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(26, 60, 94, 0.3);
    }

    .login-footer-text {
        text-align: center;
        font-size: 0.82rem;
        color: #8a94a6;
        margin-top: 22px;
    }

    .login-footer-text a {
        color: #2d6a9f;
        font-weight: 600;
        text-decoration: none;
    }

    .login-footer-text a:hover { text-decoration: underline; }

    /* Responsive */
    @media (max-width: 768px) {
        .login-brand { display: none; }
        .login-form-panel { padding: 36px 28px; }
    }
</style>

<div class="login-wrapper">
    <div class="login-card">

        {{-- Panel Kiri — Branding --}}
        <div class="login-brand">
            <div class="brand-icon"><i class="bi bi-buildings"></i></div>
            <h1>SIMPRO Mobile</h1>
            <div class="company">PT. Martarindo Berkah Gemilang</div>
            <ul>
                <li><i class="bi bi-check-circle-fill"></i> Manajemen proyek terintegrasi</li>
                <li><i class="bi bi-check-circle-fill"></i> Laporan lapangan real-time</li>
                <li><i class="bi bi-check-circle-fill"></i> Multilevel approval workflow</li>
                <li><i class="bi bi-check-circle-fill"></i> Notifikasi WhatsApp otomatis</li>
            </ul>
        </div>

        {{-- Panel Kanan — Form Login --}}
        <div class="login-form-panel">
            <h2>Selamat Datang 👋</h2>
            <div class="subtitle">Silakan login untuk melanjutkan ke sistem</div>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Username --}}
                <label for="username" class="form-label-custom">Username</label>
                <div class="input-group-custom">
                    <i class="bi bi-person"></i>
                    <input id="username" type="text"
                           class="form-control @error('username') is-invalid @enderror"
                           name="username" value="{{ old('username') }}"
                           placeholder="Masukkan username"
                           required autocomplete="username" autofocus>
                    @error('username')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                {{-- Password --}}
                <label for="password" class="form-label-custom">Password</label>
                <div class="input-group-custom">
                    <i class="bi bi-lock"></i>
                    <input id="password" type="password"
                           class="form-control @error('password') is-invalid @enderror"
                           name="password"
                           placeholder="Masukkan password"
                           required autocomplete="current-password">
                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                {{-- Remember & Forgot --}}
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember"
                               {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label" for="remember" style="font-size:0.85rem;color:#344256">
                            Ingat saya
                        </label>
                    </div>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                           style="font-size:0.85rem;color:#2d6a9f;text-decoration:none;font-weight:600">
                            Lupa password?
                        </a>
                    @endif
                </div>

                {{-- Tombol Login --}}
                <button type="submit" class="btn-login">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Login
                </button>
            </form>

            @if (Route::has('register'))
            <div class="login-footer-text">
                Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
            </div>
            @endif
        </div>

    </div>
</div>
@endsection