<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BeautySalon')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="app-shell">
    <!-- SIDEBAR PINK SESUAI DESAIN -->
    <aside class="sidebar">
        <a href="{{ route('home') }}" class="sidebar-logo">
            <svg viewBox="0 0 100 68" fill="none" stroke="#FFFFFF" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M50 10 C38 26, 38 44, 50 56 C62 44, 62 26, 50 10 Z"/>
                <path d="M50 56 C33 50, 24 34, 30 18 C40 24, 46 38, 50 56 Z"/>
                <path d="M50 56 C67 50, 76 34, 70 18 C60 24, 54 38, 50 56 Z"/>
                <path d="M50 56 C28 58, 14 48, 14 34 C26 34, 38 42, 50 56 Z"/>
                <path d="M50 56 C72 58, 86 48, 86 34 C74 34, 62 42, 50 56 Z"/>
            </svg>
            <div class="sidebar-logo-text"><strong>Beauty</strong><span>Salon</span></div>
        </a>

        <nav class="sidebar-nav">
            @if(auth()->check() && in_array(auth()->user()->role, ['admin', 'pemilik']))
                @php
                    $dashRoute = auth()->user()->role === 'admin' ? route('admin.dashboard') : route('owner.dashboard');
                @endphp
                <a href="{{ $dashRoute }}" class="sidebar-link {{ request()->routeIs('admin.dashboard', 'owner.dashboard') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 10.5L12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1v-9.5z"/></svg>
                    <span>Dashboard</span>
                </a>

                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.services.index') }}" class="sidebar-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="6" cy="6" r="3"/><circle cx="6" cy="18" r="3"/><line x1="20" y1="4" x2="8.12" y2="15.88"/><line x1="14.47" y1="14.48" x2="20" y2="20"/></svg>
                        <span>Data Layanan</span>
                    </a>
                    <a href="{{ route('admin.stylists.index') }}" class="sidebar-link {{ request()->routeIs('admin.stylists.*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        <span>Data Stylist</span>
                    </a>
                    <a href="{{ route('admin.customers') }}" class="sidebar-link {{ request()->routeIs('admin.customers') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        <span>Data Pelanggan</span>
                    </a>
                    <a href="{{ route('admin.bookings') }}" class="sidebar-link {{ request()->routeIs('admin.bookings') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        <span>Data Booking</span>
                    </a>
                    <a href="{{ route('admin.schedules.index') }}" class="sidebar-link {{ request()->routeIs('admin.schedules.*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                        <span>Jadwal Operasional</span>
                    </a>
                @endif

                <a href="{{ route('owner.report') }}" class="sidebar-link {{ request()->routeIs('owner.report') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    <span>Laporan</span>
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="sidebar-link">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                        <span>Logout</span>
                    </button>
                </form>
            @else
                <!-- SIDEBAR PENGUNJUNG & PELANGGAN -->
                <a href="{{ route('home') }}" class="sidebar-link {{ request()->routeIs('home') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 10.5L12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1v-9.5z"/></svg>
                    <span>Beranda</span>
                </a>
                <a href="{{ route('services') }}" class="sidebar-link {{ request()->routeIs('services') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="16" rx="2"/><line x1="9" y1="4" x2="9" y2="20"/></svg>
                    <span>Layanan</span>
                </a>
                <a href="{{ route('home') }}#tentang-kami" class="sidebar-link">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="3" width="16" height="18" rx="2"/><line x1="4" y1="9" x2="20" y2="9"/></svg>
                    <span>Tentang Kami</span>
                </a>

                @auth
                    <a href="{{ route('customer.booking.create') }}" class="sidebar-link {{ request()->routeIs('customer.booking.create') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 3 3 21 21 21"/><polyline points="7 14 12 9 16 13 21 7"/></svg>
                        <span>Booking</span>
                    </a>
                    <a href="{{ route('customer.booking.history') }}" class="sidebar-link {{ request()->routeIs('customer.booking.history') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        <span>Riwayat Booking</span>
                    </a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="sidebar-link">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                            <span>Logout</span>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="sidebar-link">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 3 3 21 21 21"/><polyline points="7 14 12 9 16 13 21 7"/></svg>
                        <span>Booking</span>
                    </a>
                    <a href="{{ route('login') }}" class="sidebar-link">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        <span>Login</span>
                    </a>
                @endauth
            @endif
        </nav>
    </aside>

    <!-- KONTEN UTAMA -->
    <main class="main-area">
        <div class="topbar-icons">
            <a href="{{ route('services') }}" class="topbar-icon-btn" title="Cari Layanan">
                <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </a>
            <a href="{{ auth()->check() && auth()->user()->role === 'pelanggan' ? route('customer.booking.history') : '#' }}" class="topbar-icon-btn" title="Notifikasi">
                <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
            </a>
            <a href="{{ auth()->check() ? (auth()->user()->role === 'pelanggan' ? route('customer.profile.edit') : '#') : route('login') }}" class="topbar-icon-btn" title="{{ auth()->user()->nama ?? 'Profil / Login' }}">
                <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul style="margin-left: 1.2rem;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</div>
</body>
</html>
