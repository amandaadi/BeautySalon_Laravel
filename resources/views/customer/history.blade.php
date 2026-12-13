@extends('layouts.app')
@section('title', 'Konfirmasi & Riwayat Booking - BeautySalon')

@section('content')
@if(session('success'))
    <!-- TAMPILAN SUKSES SESUAI 05 - KONFIRMASI BOOKING.PNG -->
    <div style="text-align:center; padding: 1.5rem 1rem 2.5rem; max-width:520px; margin:0 auto;">
        <div style="width:140px; height:140px; border-radius:50%; background:rgba(244,100,166,0.2); display:flex; align-items:center; justify-content:center; margin:0 auto 1.3rem;">
            <div style="width:105px; height:105px; border-radius:50%; background:var(--pink-main); display:flex; align-items:center; justify-content:center; color:#fff;">
                <svg width="56" height="56" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            </div>
        </div>
        <h1 style="font-size:2rem; font-weight:800; margin-bottom:0.6rem;">Booking Berhasil!</h1>
        <p style="font-size:1.05rem; font-weight:600; color:#222; line-height:1.5; margin-bottom:1.6rem;">
            Reservasi Anda telah berhasil dilakukan.<br>
            Silahkan cek detail pemesanan di bawah ini.
        </p>
        <div style="display:flex; flex-direction:column; gap:0.85rem;">
            <a href="#tabel-riwayat" class="btn-pink" style="width:100%; padding:0.95rem;">Lihat Detail Booking</a>
            <a href="{{ route('home') }}" class="btn-outline-pink" style="width:100%; padding:0.95rem;">Kembali ke Beranda</a>
        </div>
    </div>
@endif

<div id="tabel-riwayat" class="page-title-row">
    <h1>Riwayat Booking Saya</h1>
    <a href="{{ route('customer.booking.create') }}" class="btn-pink">+ Buat Booking</a>
</div>

<div class="table-card-pink">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Layanan</th>
                <th>Stylist</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bookings as $idx => $b)
                @php
                    $pillClass = match($b->status) {
                        'dikonfirmasi' => 'pill-confirmed',
                        'selesai' => 'pill-completed',
                        'ditolak', 'dibatalkan' => 'pill-cancelled',
                        default => 'pill-pending'
                    };
                @endphp
                <tr>
                    <td>{{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $b->layanan->nama ?? '-' }}</td>
                    <td>{{ $b->stylist->nama ?? '-' }}</td>
                    <td>{{ $b->tanggal->format('d M Y') }} ({{ substr($b->jam_mulai, 0, 5) }})</td>
                    <td><span class="status-pill {{ $pillClass }}">{{ ucfirst($b->status) }}</span></td>
                    <td>
                        @if($b->status === 'menunggu')
                            <form action="{{ route('customer.booking.cancel', $b) }}" method="POST" onsubmit="return confirm('Batalkan booking ini?')">
                                @csrf @method('PATCH')
                                <button type="submit" class="action-icon-btn" title="Batalkan Booking">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
                                </button>
                            </form>
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">Belum ada riwayat booking.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
