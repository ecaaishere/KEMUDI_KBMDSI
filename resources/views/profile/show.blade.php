
@extends('layouts.app')

@section('title', 'Halaman Profil')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/profil.css') }}">
@endpush

@section('content')
<div class="pf-body">

    <div>
        <h1>Halaman Profil</h1>
        <p class="pf-sub">Identitas akun dan peran Anda di kepengurusan KBMDSI.</p>
    </div>

    @if(session('success_profile'))
        <div class="pf-ok">✓ {{ session('success_profile') }}</div>
    @endif

    {{-- Header profil + Ubah Foto --}}
    <section class="pf-head">
        @include('profile.avatar', ['user' => $user, 'size' => 84])

        <div class="pf-id">
            <div>
                <strong>{{ $user->name }}</strong>
                <span class="pf-badge">Aktif</span>
                <span class="pf-badge">
                    {{ $user->role === 'pengurus' ? 'Pengurus' : 'Staff' }}
                </span>
            </div>

            <p>{{ $user->jabatan ?: 'Anggota Departemen' }} · KBMDSI</p>
        </div>

        <form method="POST" action="{{ route('profile.photo') }}" enctype="multipart/form-data">
            @csrf

            <input
                type="file"
                name="foto"
                id="foto"
                accept="image/png,image/jpeg"
                hidden
                onchange="this.form.submit()"
            >

            <label for="foto" class="pf-btn2">Ubah Foto</label>
            <small>JPG atau PNG, maks. 2 MB</small>

            @error('foto', 'foto')
                <p class="pf-err">{{ $message }}</p>
            @enderror
        </form>
    </section>

    {{-- Data pribadi --}}
    <form method="POST" action="{{ route('profile.update') }}" class="pf-card">
        @csrf
        @method('PUT')

        <h2>Data Pribadi</h2>

        <div class="pf-grid">
            <div>
                <label for="name">NAMA LENGKAP</label>
                <input
                    id="name"
                    name="name"
                    value="{{ old('name', $user->name) }}"
                    required
                >
                @error('name')
                    <p class="pf-err">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label>NOMOR INDUK MAHASISWA (NIM)</label>
                <input value="{{ $user->nim }}" class="ro" disabled>
            </div>

            <div>
                <label for="email">EMAIL</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email', $user->email) }}"
                    required
                >
                @error('email')
                    <p class="pf-err">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="phone">NOMOR WHATSAPP AKTIF</label>
                <input
                    id="phone"
                    name="phone"
                    value="{{ old('phone', $user->phone) }}"
                >
                @error('phone')
                    <p class="pf-err">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label>MASUK SEBAGAI</label>
                <input value="{{ $user->jenis_akun }}" class="ro" disabled>
            </div>

            <div>
                <label>JABATAN</label>
                <input value="{{ $user->jabatan ?: '-' }}" class="ro" disabled>
            </div>
        </div>

        <div class="pf-act">
            <button class="pf-btn" type="submit">Simpan Perubahan</button>
        </div>
    </form>

    {{-- Ganti kata sandi --}}
    <form method="POST" action="{{ route('profile.password') }}" class="pf-card">
        @csrf
        @method('PUT')

        <h2>Ganti Kata Sandi</h2>
        <p class="pf-sub">Gunakan minimal 8 karakter.</p>

        @if(session('success_password'))
            <div class="pf-ok" style="margin-top:12px">
                ✓ {{ session('success_password') }}
            </div>
        @endif

        <div class="pf-grid3">
            <div>
                <label for="current_password">KATA SANDI LAMA</label>
                <input
                    id="current_password"
                    name="current_password"
                    type="password"
                    autocomplete="current-password"
                >
                @error('current_password', 'updatePassword')
                    <p class="pf-err">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password">KATA SANDI BARU</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    autocomplete="new-password"
                >
                @error('password', 'updatePassword')
                    <p class="pf-err">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation">KONFIRMASI KATA SANDI BARU</label>
                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    autocomplete="new-password"
                >
            </div>
        </div>

        <div class="pf-act">
            <button class="pf-btn" type="submit">Ganti Kata Sandi</button>
        </div>
    </form>

</div>
@endsection
