@extends('layouts.app')
@section('title', 'Beranda - BeautySalon')

@section('content')
@php
    $serviceImages = [
        'https://images.unsplash.com/photo-1560066984-138dadb4c035?auto=format&fit=crop&w=400&q=80',
        'https://images.unsplash.com/photo-1519823551278-64ac92734fb1?auto=format&fit=crop&w=400&q=80',
        'https://images.unsplash.com/photo-1570172619644-dfd03ed5d881?auto=format&fit=crop&w=400&q=80',
        'https://images.unsplash.com/photo-1562322140-8baeececf3df?auto=format&fit=crop&w=400&q=80',
    ];
@endphp

<!-- HERO BANNER SESUAI BERANDA.JPG -->
<div class="hero-banner">
    <div>
        <h1>Tampil Lebih Cantik<br>dengan <span>BeautySalon</span></h1>
        <p>Transformasi Kecantikan,<br>Sentuhan Profesional</p>
        @auth
            @if(auth()->user()->role === 'pelanggan')
                <a href="{{ route('customer.booking.create') }}" class="btn-pink">Booking Sekarang &gt;</a>
            @else
                <a href="{{ route('services') }}" class="btn-pink">Lihat Layanan &gt;</a>
            @endif
        @else
            <a href="{{ route('login') }}" class="btn-pink">Booking Sekarang &gt;</a>
        @endauth
    </div>

    <div class="hero-visual-box">
        <img src="https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&w=600&q=80"
             alt="BeautySalon"
             style="width:100%; height:200px; object-fit:cover; border-radius:14px; margin-bottom:0.6rem;">
        <div style="font-weight:800; color:var(--pink-main); font-size:1.05rem;">✨ BeautySalon Studio</div>
    </div>
</div>

<!-- LAYANAN UNGGULAN -->
<h2 class="section-title-center" style="margin-bottom:1.4rem;">Layanan Unggulan</h2>

<div class="grid-4-services">
    @forelse($services ?? [] as $idx => $service)
        @php
            $bookingUrl = auth()->check() && auth()->user()->role === 'pelanggan'
                ? route('customer.booking.create', ['id_layanan' => $service->id_layanan])
                : route('login');
        @endphp
        <a href="{{ $bookingUrl }}" class="service-card-ui">
            <img src="{{ $serviceImages[$idx % count($serviceImages)] }}" alt="{{ $service->nama }}" class="service-thumb">
            <h3>{{ $service->nama }}</h3>
        </a>
    @empty
        <p style="grid-column:1/-1; text-align:center;">Belum ada data layanan.</p>
    @endforelse
</div>

<div class="dots-indicator">
    <span class="active"></span>
    <span></span>
    <span></span>
    <span></span>
</div>

<!-- TENTANG KAMI & KONTAK -->
<div id="tentang-kami" style="margin-top:2.5rem; background:var(--pink-soft); border-radius:18px; padding:1.6rem 2rem; display:flex; justify-content:space-between; flex-wrap:wrap; gap:1rem;">
    <div>
        <h3 style="font-weight:800; color:var(--pink-dark); margin-bottom:0.35rem;">Tentang BeautySalon</h3>
        <p style="font-size:0.95rem; color:#333; max-width:540px;">Kami menghadirkan layanan perawatan rambut, wajah, dan kuku oleh stylist berpengalaman dengan reservasi online yang cepat dan nyaman.</p>
    </div>
    <div id="kontak">
        <h3 style="font-weight:800; color:var(--pink-dark); margin-bottom:0.35rem;">Jam Operasional & Kontak</h3>
        <p style="font-size:0.95rem; color:#333;">Senin – Sabtu: 09.00 – 18.00 WIB<br>WhatsApp: 0812-3456-7890</p>
    </div>
</div>
@endsection
