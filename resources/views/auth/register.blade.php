@extends('layouts.kemudi')
@section('title', 'Daftar Akun')
@section('content')
<div class="page-shell">
    <main class="auth-frame">
        <section class="welcome-panel" aria-label="Tentang KEMUDI">
            <div class="orb orb-top"></div>
            <div class="orb orb-bottom"></div>

            <div class="brand-row">
                <a class="brand-mark" href="{{ route('login') }}" aria-label="KEMUDI">
                    <img src="{{ asset('images/logo-kemudi.png') }}" alt="Logo Kabinet Imaginera">
                </a>
                <div class="brand-copy">
                    <strong>KEMUDI</strong>
                    <span>Kabinet Imaginera 2026/2027</span>
                </div>
            </div>

            <div class="welcome-copy">
                <span class="official-pill"><i></i>Portal Resmi Pengurus KBMDSI</span>
                <h1>Selamat Datang di KEMUDI</h1>
                <p>Sistem administrasi dan keuangan terpadu Departemen Sistem Informasi FILKOM UB.</p>
            </div>
        </section>

        <section class="form-panel register-panel" aria-label="Form daftar KEMUDI">
            <div class="cabinet-pill">
                <i></i>KBMDSI • KABINET IMAGINERA 2026/2027<i></i>
            </div>

            <div class="form-content">
                <div class="auth-tabs" role="tablist" aria-label="Akses akun">
                    <a href="{{ route('login') }}" role="tab" aria-selected="false">Masuk KEMUDI</a>
                    <a class="active" href="{{ route('register') }}" role="tab" aria-selected="true">Daftar Akun Baru</a>
                </div>

                <form method="POST" action="{{ route('register.store') }}" novalidate>
                    @csrf

                    <div class="field-group">
                        <label for="name">Nama Lengkap</label>
                        <div class="input-wrap">
                            <input
                                id="name"
                                name="name"
                                type="text"
                                value="{{ old('name') }}"
                                placeholder="Masukkan nama lengkap"
                                autocomplete="name"
                                required
                            >
                        </div>
                        @error('name')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field-group">
                        <label for="nim">NIM</label>
                        <div class="input-wrap">
                            <input
                                id="nim"
                                name="nim"
                                type="text"
                                value="{{ old('nim') }}"
                                placeholder="Masukkan NIM"
                                inputmode="numeric"
                                required
                            >
                        </div>
                        @error('nim')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field-group">
                        <label for="email">Email UB</label>
                        <div class="input-wrap">
                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                placeholder="nama@student.ub.ac.id"
                                autocomplete="email"
                                required
                            >
                        </div>
                        @error('email')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field-group">
                        <label for="password">Kata Sandi</label>
                        <div class="input-wrap">
                            <input
                                id="password"
                                name="password"
                                type="password"
                                placeholder="Minimal 8 karakter"
                                autocomplete="new-password"
                                required
                            >
                            <button
                                class="visibility-toggle"
                                type="button"
                                data-password-toggle="password"
                                aria-label="Tampilkan kata sandi"
                            >
                                <svg viewBox="0 0 24 24">
                                    <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field-group">
                        <label for="password_confirmation">Konfirmasi Kata Sandi</label>
                        <div class="input-wrap">
                            <input
                                id="password_confirmation"
                                name="password_confirmation"
                                type="password"
                                placeholder="Ulangi kata sandi"
                                autocomplete="new-password"
                                required
                            >
                            <button
                                class="visibility-toggle"
                                type="button"
                                data-password-toggle="password_confirmation"
                                aria-label="Tampilkan kata sandi"
                            >
                                <svg viewBox="0 0 24 24">
                                    <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button class="submit-button" type="submit">
                        Buat Akun KEMUDI <span aria-hidden="true">→</span>
                    </button>
                </form>
            </div>
        </section>
    </main>
</div>
@endsection