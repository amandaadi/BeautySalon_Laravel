@extends('layouts.app')
@section('title', 'Daftar Layanan - BeautySalon')

@section('content')
@php
    $serviceImages = [
        'https://images.unsplash.com/photo-1560066984-138dadb4c035?auto=format&fit=crop&w=400&q=80',
        'https://images.unsplash.com/photo-1519823551278-64ac92734fb1?auto=format&fit=crop&w=400&q=80',
        'https://images.unsplash.com/photo-1570172619644-dfd03ed5d881?auto=format&fit=crop&w=400&q=80',
        'https://images.unsplash.com/photo-1562322140-8baeececf3df?auto=format&fit=crop&w=400&q=80',
        'https://images.unsplash.com/photo-1604654894610-df63bc536371?auto=format&fit=crop&w=400&q=80',
        'https://images.unsplash.com/photo-1519014816548-bf5fe059798b?auto=format&fit=crop&w=400&q=80',
    ];
@endphp

<h1 class="section-title-center">Daftar Layanan</h1>
<p class="section-subtitle-center">Pilih layanan perawatan yang anda inginkan</p>

<div class="grid-3-services">
    @forelse($services as $idx => $service)
        @php
            $bookingUrl = auth()->check() && auth()->user()->role === 'pelanggan'
                ? route('customer.booking.create', ['id_layanan' => $service->id_layanan])
                : route('login');
        @endphp
        <a href="{{ $bookingUrl }}" class="service-card-ui">
            <img src="{{ $serviceImages[$idx % count($serviceImages)] }}" alt="{{ $service->nama }}" class="service-thumb">
            <div>
                <h3>{{ $service->nama }}</h3>
                <div class="service-price-pink">Rp {{ number_format($service->harga, 0, ',', '.') }}</div>
            </div>
        </a>
    @empty
        <p style="grid-column:1/-1; text-align:center;">Belum ada layanan tersedia.</p>
    @endforelse
</div>
@endsection
