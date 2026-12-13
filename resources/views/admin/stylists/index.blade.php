@extends('layouts.app')
@section('title', 'Kelola Stylist - BeautySalon')

@section('content')
@php
    $stylistPhotos = [
        'https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=200&q=80',
        'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=200&q=80',
        'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=200&q=80',
        'https://images.unsplash.com/photo-1531746020798-e6953c6e8e04?auto=format&fit=crop&w=200&q=80',
    ];
@endphp

<div class="page-title-row">
    <h1>Kelola Stylist</h1>
    <a href="{{ route('admin.stylists.create') }}" class="btn-pink">+ Tambah Stylist</a>
</div>

<div class="table-card-pink">
    <table>
        <thead class="pink-solid">
            <tr>
                <th>No</th>
                <th>Foto</th>
                <th>Nama Stylist</th>
                <th>Spesialisasi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $idx => $stylist)
                <tr>
                    <td>{{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}</td>
                    <td>
                        <img src="{{ $stylistPhotos[$idx % count($stylistPhotos)] }}" alt="{{ $stylist->nama }}" style="width:68px; height:68px; border-radius:50%; object-fit:cover; border:2px solid var(--pink-soft);">
                    </td>
                    <td>{{ $stylist->nama }}</td>
                    <td>{{ $stylist->keahlian ?? 'Hair Styling' }}</td>
                    <td>
                        <div style="display:inline-flex; gap:8px;">
                            <a href="{{ route('admin.stylists.edit', $stylist) }}" class="action-icon-btn" title="Edit">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                            </a>
                            <form action="{{ route('admin.stylists.destroy', $stylist) }}" method="POST" onsubmit="return confirm('Hapus stylist ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="action-icon-btn" title="Hapus">
                                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada data stylist.</td></tr>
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
