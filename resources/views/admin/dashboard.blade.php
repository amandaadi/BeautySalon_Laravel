@extends('layouts.app')
@section('title', 'Dashboard Admin - BeautySalon')

@section('content')
<div class="page-title-row">
    <h1>Dashboard Admin</h1>
    <a href="{{ route('admin.bookings') }}" class="btn-pink">Kelola Booking</a>
</div>

<div class="owner-stats-grid">
    <div class="pink-outline-card" style="text-align:center;">
        <div style="font-size:2rem; font-weight:800; color:var(--pink-main);">{{ $total }}</div>
        <div style="font-weight:700; margin-top:0.3rem;">Total Booking</div>
    </div>
    <div class="pink-outline-card" style="text-align:center;">
        <div style="font-size:2rem; font-weight:800; color:var(--pink-main);">{{ $customers }}</div>
        <div style="font-weight:700; margin-top:0.3rem;">Total Pelanggan</div>
    </div>
    <div class="pink-outline-card" style="text-align:center;">
        <div style="font-size:2rem; font-weight:800; color:var(--pink-main);">{{ $services }}</div>
        <div style="font-weight:700; margin-top:0.3rem;">Total Layanan</div>
    </div>
</div>
@endsection
