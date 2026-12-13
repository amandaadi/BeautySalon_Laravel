@extends('layouts.app')
@section('title', 'Buat Booking - BeautySalon')

@section('content')
@php
    $serviceImages = [
        'https://images.unsplash.com/photo-1560066984-138dadb4c035?auto=format&fit=crop&w=400&q=80',
        'https://images.unsplash.com/photo-1519823551278-64ac92734fb1?auto=format&fit=crop&w=400&q=80',
        'https://images.unsplash.com/photo-1570172619644-dfd03ed5d881?auto=format&fit=crop&w=400&q=80',
        'https://images.unsplash.com/photo-1562322140-8baeececf3df?auto=format&fit=crop&w=400&q=80',
    ];
@endphp

<div class="booking-header-box">
    <h1>Buat Booking</h1>
    <p style="font-weight:500; color:#222;">Reservasi layanan salon favoritmu dengan mudah dan cepat</p>
</div>

<div class="stepper-row">
    <div class="step-item"><span class="step-badge">1</span> Pilih Layanan</div>
    <div class="step-item"><span class="step-badge">2</span> Pilih Stylist</div>
    <div class="step-item"><span class="step-badge">3</span> Tanggal &amp; Jam</div>
    <div class="step-item"><span class="step-badge">4</span> Konfirmasi</div>
</div>

<form action="{{ route('customer.booking.store') }}" method="POST">
    @csrf
    <div class="booking-grid-2">
        <!-- PANEL KIRI -->
        <div class="soft-panel">
            <div style="margin-bottom:1.15rem;">
                <label class="field-label-bold">Pilih Layanan</label>
                <select name="id_layanan" id="layananSelect" class="input-pill-box" required onchange="updateRingkasan()">
                    <option value="">Pilih Layanan</option>
                    @foreach($services as $idx => $service)
                        <option value="{{ $service->id_layanan }}"
                            data-nama="{{ $service->nama }}"
                            data-harga="Rp {{ number_format($service->harga, 0, ',', '.') }}"
                            data-img="{{ $serviceImages[$idx % count($serviceImages)] }}"
                            {{ old('id_layanan', request('id_layanan')) == $service->id_layanan ? 'selected' : '' }}>
                            {{ $service->nama }} - Rp {{ number_format($service->harga, 0, ',', '.') }}
                        </option>
                    @endforeach
                </select>
            </div>

            <label class="field-label-bold">Pilih Stylist</label>
            <div class="input-with-icon-row">
                <span class="circle-pink-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                </span>
                <select name="id_stylist" id="stylistSelect" class="input-pill-box" required onchange="updateRingkasan()">
                    <option value="">Nama Stylist</option>
                    @foreach($stylists as $stylist)
                        <option value="{{ $stylist->id_stylist }}"
                            data-nama="{{ $stylist->nama }}"
                            {{ old('id_stylist') == $stylist->id_stylist ? 'selected' : '' }}>
                            {{ $stylist->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <label class="field-label-bold">Tanggal</label>
            <div class="input-with-icon-row" style="margin-bottom:0;">
                <span class="square-icon-box">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#111" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                </span>
                <input type="date" name="tanggal" id="tanggalInput" class="input-pill-box" min="{{ date('Y-m-d') }}" value="{{ old('tanggal') }}" required onchange="updateRingkasan()">
            </div>
        </div>

        <!-- PANEL KANAN -->
        <div style="display:flex; flex-direction:column; gap:1.1rem;">
            <div class="soft-panel">
                <h3 style="font-size:1.15rem; font-weight:800; margin-bottom:0.9rem;">Ringkasan Booking</h3>
                <div style="display:flex; align-items:center; gap:1rem;">
                    <img id="sumImg" src="{{ $serviceImages[0] }}" alt="Preview" style="width:95px; height:95px; border-radius:14px; object-fit:cover;">
                    <div>
                        <div id="sumLayanan" style="font-weight:700; font-size:1.05rem;">Pilih Layanan</div>
                        <div id="sumHarga" style="font-weight:800; font-size:1.05rem; margin-top:0.2rem;">Rp 0</div>
                        <div id="sumDetail" style="font-size:0.85rem; color:var(--text-muted); margin-top:0.35rem;">Stylist: - | Jadwal: -</div>
                    </div>
                </div>
            </div>

            <div class="soft-panel">
                <label class="field-label-bold">Jam</label>
                <div class="input-with-icon-row" style="margin-bottom:0;">
                    <select name="jam_mulai" id="jamSelect" class="input-pill-box" required onchange="updateRingkasan()">
                        <option value="">🕒 Pilih Jam</option>
                        @foreach(['09:00', '10:00', '11:00', '13:00', '14:00', '15:00', '16:00'] as $jam)
                            <option value="{{ $jam }}" {{ old('jam_mulai') == $jam ? 'selected' : '' }}>🕒 {{ $jam }} WIB</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- TOMBOL BAWAH KEMBALI & LANJUTKAN -->
    <div style="display:flex; justify-content:center; gap:1.5rem; margin-top:1.8rem;">
        <a href="{{ route('services') }}" class="btn-outline-pink" style="min-width:190px;">Kembali</a>
        <button type="submit" class="btn-pink" style="min-width:190px;">Lanjutkan &gt;</button>
    </div>
</form>

<script>
function updateRingkasan() {
    const l = document.getElementById('layananSelect');
    const s = document.getElementById('stylistSelect');
    const t = document.getElementById('tanggalInput').value;
    const j = document.getElementById('jamSelect').value;

    const lOpt = l.options[l.selectedIndex];
    const sOpt = s.options[s.selectedIndex];

    if (lOpt && lOpt.value) {
        document.getElementById('sumLayanan').innerText = lOpt.dataset.nama;
        document.getElementById('sumHarga').innerText = lOpt.dataset.harga;
        document.getElementById('sumImg').src = lOpt.dataset.img;
    }
    const stylistName = (sOpt && sOpt.value) ? sOpt.dataset.nama : '-';
    const jadwalText = (t || j) ? `${t} ${j}` : '-';
    document.getElementById('sumDetail').innerText = `Stylist: ${stylistName} | Jadwal: ${jadwalText}`;
}
window.onload = updateRingkasan;
</script>
@endsection
