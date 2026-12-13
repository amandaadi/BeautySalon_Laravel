@extends('layouts.app')
@section('title', 'Profil Saya - BeautySalon')

@section('content')
<div class="soft-panel" style="max-width:520px; margin:1rem auto;">
    <h2 style="font-weight:800; margin-bottom:1.2rem;">Profil Pelanggan</h2>
    <form method="POST" action="{{ route('customer.profile.update') }}">
        @csrf @method('PUT')
        <div style="margin-bottom:1rem;">
            <label class="field-label-bold">Nama Lengkap</label>
            <input class="input-pill-box" name="nama" value="{{ old('nama', $user->nama) }}" required>
        </div>
        <div style="margin-bottom:1rem;">
            <label class="field-label-bold">Email</label>
            <input class="input-pill-box" value="{{ $user->email }}" disabled style="background:#f5f5f5;">
        </div>
        <div style="margin-bottom:1.3rem;">
            <label class="field-label-bold">Nomor WhatsApp</label>
            <input class="input-pill-box" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}">
        </div>
        <button type="submit" class="btn-pink" style="width:100%;">Simpan Perubahan</button>
    </form>
</div>
@endsection
