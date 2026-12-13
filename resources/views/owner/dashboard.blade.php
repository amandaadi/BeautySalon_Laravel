@extends('layouts.app')
@section('title', 'Dashboard Pemilik - BeautySalon')

@section('content')
<div class="page-title-row">
    <h1>Dashboard Pemilik</h1>
</div>

<!-- 3 KARTU STATISTIK -->
<div class="owner-stats-grid">
    <div class="pink-outline-card" style="text-align:center;">
        <svg width="46" height="46" viewBox="0 0 24 24" fill="none" stroke="#F464A6" stroke-width="1.8" style="margin-bottom:0.6rem;">
            <rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
        </svg>
        <div style="font-size:1.65rem; font-weight:800;">{{ $total ?? 180 }}</div>
        <div style="font-weight:700; font-size:0.95rem; margin-top:0.2rem;">Total Booking</div>
    </div>

    <div class="pink-outline-card" style="text-align:center;">
        <svg width="46" height="46" viewBox="0 0 24 24" fill="none" stroke="#F464A6" stroke-width="1.8" style="margin-bottom:0.6rem;">
            <path d="M20 7H4a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2z"/><path d="M16 7V5a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v2"/><circle cx="17" cy="14" r="1.5"/>
        </svg>
        <div style="font-size:1.55rem; font-weight:800;">Rp {{ number_format(($month ?? 25) * 1000000, 0, ',', '.') }}</div>
        <div style="font-weight:700; font-size:0.95rem; margin-top:0.2rem;">Total Pendapatan</div>
    </div>

    <div class="pink-outline-card" style="text-align:center;">
        <svg width="46" height="46" viewBox="0 0 24 24" fill="none" stroke="#F464A6" stroke-width="1.8" style="margin-bottom:0.6rem;">
            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
        </svg>
        <div style="font-size:1.65rem; font-weight:800;">{{ $today ?? 52 }}</div>
        <div style="font-weight:700; font-size:0.95rem; margin-top:0.2rem;">Booking Hari Ini</div>
    </div>
</div>

<!-- GRAFIK PENDAPATAN BULANAN & BOOKING TERBARU -->
<div class="owner-bottom-grid">
    <div class="pink-outline-card">
        <h3 style="font-weight:800; font-size:1.1rem;">Pendapatan Bulanan</h3>
        <div class="chart-bars-wrap">
            @foreach([['Jan', 55], ['Feb', 75], ['Mar', 105], ['Apr', 135], ['Mei', 165], ['Jun', 190]] as $bar)
                <div class="chart-bar-col">
                    <div class="chart-bar-fill" style="height:{{ $bar[1] }}px;"></div>
                    <span style="font-weight:800; font-size:0.88rem; margin-top:0.45rem;">{{ $bar[0] }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <div class="pink-outline-card">
        <h3 style="font-weight:800; font-size:1.1rem; text-align:center; margin-bottom:1rem;">Booking Terbaru</h3>
        <div class="recent-booking-pill"><span>01</span> <span>Sarah Aulia</span></div>
        <div class="recent-booking-pill"><span>02</span> <span>Dinda P.</span></div>
        <div class="recent-booking-pill"><span>03</span> <span>Nayla Putri</span></div>
        <a href="{{ route('owner.report') }}" class="btn-pink" style="width:100%; margin-top:0.5rem;">Lihat Semua &gt;</a>
    </div>
</div>
@endsection
