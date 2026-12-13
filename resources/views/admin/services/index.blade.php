@extends('layouts.app')
@section('title', 'Kelola Layanan - BeautySalon')

@section('content')
@php
    $serviceImages = [
        'https://images.unsplash.com/photo-1560066984-138dadb4c035?auto=format&fit=crop&w=200&q=80',
        'https://images.unsplash.com/photo-1519823551278-64ac92734fb1?auto=format&fit=crop&w=200&q=80',
        'https://images.unsplash.com/photo-1570172619644-dfd03ed5d881?auto=format&fit=crop&w=200&q=80',
        'https://images.unsplash.com/photo-1562322140-8baeececf3df?auto=format&fit=crop&w=200&q=80',
    ];
@endphp

<div class="page-title-row">
    <h1>Kelola Layanan</h1>
    <a href="{{ route('admin.services.create') }}" class="btn-pink">+ Tambah Layanan</a>
</div>

<div class="filter-bar-row">
    <div class="search-input-wrap">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="text" placeholder="cari nama layanan...">
    </div>
</div>

<div class="table-card-pink">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Nama Layanan</th>
                <th>Harga</th>
                <th>Durasi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $idx => $service)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td>
                        <img src="{{ $serviceImages[$idx % count($serviceImages)] }}" alt="{{ $service->nama }}" style="width:78px; height:52px; border-radius:10px; object-fit:cover;">
                    </td>
                    <td>{{ $service->nama }}</td>
                    <td>Rp {{ number_format($service->harga, 0, ',', '.') }}</td>
                    <td>{{ $service->durasi_menit }} mnt</td>
                    <td>
                        <div style="display:inline-flex; gap:8px;">
                            <a href="{{ route('admin.services.edit', $service) }}" class="action-icon-btn" title="Edit">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                            </a>
                            <form action="{{ route('admin.services.destroy', $service) }}" method="POST" onsubmit="return confirm('Hapus layanan ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="action-icon-btn" title="Hapus">
                                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">Belum ada data layanan.</td></tr>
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
@endsection
