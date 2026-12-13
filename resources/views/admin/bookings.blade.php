@extends('layouts.app')
@section('title', 'Kelola Booking - BeautySalon')

@section('content')
<div class="page-title-row">
    <h1>Kelola Booking</h1>
    <a href="{{ route('admin.services.create') }}" class="btn-pink">+ Tambah Layanan</a>
</div>

<div class="filter-bar-row">
    <div class="search-input-wrap">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="text" id="searchBooking" placeholder="cari nama pelanggan..." onkeyup="filterTable()">
    </div>
    <select id="statusFilter" class="input-pill-box" style="width:auto; min-width:180px;" onchange="filterTable()">
        <option value="">Semua Status</option>
        <option value="dikonfirmasi">Dikonfirmasi</option>
        <option value="menunggu">Menunggu</option>
        <option value="selesai">Selesai</option>
        <option value="dibatalkan">Dibatalkan</option>
    </select>
</div>

<div class="table-card-pink">
    <table id="bookingTable">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Layanan</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bookings as $idx => $booking)
                @php
                    $pillClass = match($booking->status) {
                        'dikonfirmasi' => 'pill-confirmed',
                        'selesai' => 'pill-completed',
                        'ditolak', 'dibatalkan' => 'pill-cancelled',
                        default => 'pill-pending'
                    };
                @endphp
                <tr>
                    <td>{{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $booking->pengguna->nama ?? 'Pelanggan' }}</td>
                    <td>{{ $booking->layanan->nama ?? '-' }}</td>
                    <td>{{ $booking->tanggal->format('d M') }}</td>
                    <td><span class="status-pill {{ $pillClass }}">{{ ucfirst($booking->status) }}</span></td>
                    <td>
                        <form action="{{ route('admin.booking.status', $booking) }}" method="POST" style="display:inline-flex; gap:6px; align-items:center;">
                            @csrf @method('PATCH')
                            <select name="status" class="input-pill-box" style="padding:0.35rem 0.6rem; font-size:0.85rem;">
                                <option value="dikonfirmasi" {{ $booking->status == 'dikonfirmasi' ? 'selected' : '' }}>Dikonfirmasi</option>
                                <option value="selesai" {{ $booking->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                <option value="ditolak" {{ $booking->status == 'ditolak' ? 'selected' : '' }}>Dibatalkan</option>
                            </select>
                            <button type="submit" class="action-icon-btn" title="Simpan Status">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">Belum ada data booking.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pagination-pink">
    <span class="page-box">&lt;</span>
    <span class="page-box active">1</span>
    <span class="page-box">2</span>
    <span class="page-box">&gt;</span>
</div>

<script>
function filterTable() {
    const q = document.getElementById('searchBooking').value.toLowerCase();
    const st = document.getElementById('statusFilter').value.toLowerCase();
    document.querySelectorAll('#bookingTable tbody tr').forEach(tr => {
        const txt = tr.innerText.toLowerCase();
        tr.style.display = (txt.includes(q) && txt.includes(st)) ? '' : 'none';
    });
}
</script>
@endsection
