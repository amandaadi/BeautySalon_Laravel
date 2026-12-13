<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - BeautySalon</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<header class="auth-topbar">
    <a href="{{ route('home') }}" style="display:flex; align-items:center; gap:0.6rem;">
        <svg width="42" height="30" viewBox="0 0 100 68" fill="none" stroke="#F464A6" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M50 10 C38 26, 38 44, 50 56 C62 44, 62 26, 50 10 Z"/>
            <path d="M50 56 C33 50, 24 34, 30 18 C40 24, 46 38, 50 56 Z"/>
            <path d="M50 56 C67 50, 76 34, 70 18 C60 24, 54 38, 50 56 Z"/>
            <path d="M50 56 C28 58, 14 48, 14 34 C26 34, 38 42, 50 56 Z"/>
            <path d="M50 56 C72 58, 86 48, 86 34 C74 34, 62 42, 50 56 Z"/>
        </svg>
        <span style="font-size:1.3rem;"><strong>Beauty</strong><span style="color:#F464A6;">Salon</span></span>
    </a>

    <nav class="auth-nav-menu">
        <a href="{{ route('home') }}">Beranda</a>
        <a href="{{ route('services') }}">Layanan</a>
        <a href="{{ route('home') }}#tentang-kami">Tentang</a>
        <a href="{{ route('home') }}#kontak">Kontak</a>
        <a href="{{ route('login') }}" class="btn-pink" style="padding:0.45rem 1.2rem; border-radius:999px;">Login</a>
    </nav>
</header>

<div class="auth-split-wrap">
    <div class="auth-left-panel">
        <div style="width:170px; height:170px; border-radius:50%; background:rgba(255,255,255,0.65); display:flex; align-items:center; justify-content:center; margin-bottom:1.2rem; box-shadow:0 8px 20px rgba(244,100,166,0.18);">
            <svg width="95" height="95" viewBox="0 0 24 24" fill="none" stroke="#E04B90" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="6" cy="6" r="3"/><circle cx="6" cy="18" r="3"/>
                <line x1="20" y1="4" x2="8.12" y2="15.88"/>
                <line x1="14.47" y1="14.48" x2="20" y2="20"/>
                <line x1="8.12" y1="8.12" x2="12" y2="12"/>
            </svg>
        </div>
        <h2 style="font-size:2.2rem; font-weight:800;">Beauty<span style="color:#F464A6; font-weight:400;">Salon</span></h2>
        <p style="font-style:italic; font-weight:700; font-size:1.15rem; margin-top:0.35rem;">Beauty in Every You</p>
    </div>

    <div class="auth-right-panel">
        <div class="auth-tabs-box">
            <a href="{{ route('login') }}" class="auth-tab-btn">Login</a>
            <a href="{{ route('register') }}" class="auth-tab-btn active">Daftar</a>
        </div>

        <h1 style="font-size:1.95rem; font-weight:800; margin-bottom:0.3rem;">Daftar Akun</h1>
        <p style="color:#333; font-weight:500; margin-bottom:1.5rem;">Isi daftar diri untuk melanjutkan</p>

        @if($errors->any())
            <div class="alert alert-danger" style="width:100%; max-width:440px;">
                <ul style="margin-left:1rem;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST" style="width:100%; max-width:440px;">
            @csrf
            <div class="auth-input-group">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                <input type="text" name="nama" placeholder="Nama Lengkap" value="{{ old('nama') }}" required>
            </div>

            <div class="auth-input-group">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
            </div>

            <div class="auth-input-group">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>
                <input type="password" name="password" placeholder="Password" required>
            </div>

            <div class="auth-input-group">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>
                <input type="password" name="password_confirmation" placeholder="Konfirmasi Password" required>
            </div>

            <button type="submit" class="btn-pink" style="width:100%; padding:0.95rem; font-size:1.15rem; margin-top:0.4rem;">Daftar</button>
        </form>

        <p style="margin-top:1.3rem; font-weight:600; font-size:0.98rem;">
            Sudah punya akun? <a href="{{ route('login') }}" style="color:#F464A6; font-weight:800;">Login</a>
        </p>
    </div>
</div>
</body>
</html>
