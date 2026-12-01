
@extends('layouts.kemudi')
@section('title', 'Masuk')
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

        <section class="form-panel" aria-label="Form masuk KEMUDI">
            <div class="cabinet-pill">
                <i></i>KBMDSI • KABINET IMAGINERA 2026/2027<i></i>
            </div>

            <div class="form-content">
                <div class="auth-tabs" role="tablist" aria-label="Akses akun">
                    <a class="active" href="{{ route('login') }}" role="tab" aria-selected="true">Masuk KEMUDI</a>
                    <a href="{{ route('register') }}" role="tab" aria-selected="false">Daftar Akun Baru</a>
                </div>

                <form method="POST" action="{{ route('login.store') }}" novalidate>
                    @csrf

                    <div class="field-group">
                        <label class="section-label">Masuk Sebagai (Akses Dashboard)</label>

                        <input
                            type="hidden"
                            name="role"
                            id="selected-role"
                            value="{{ old('role', '') }}"
                        >

                        <div class="role-grid">
                            <button
                                type="button"
                                class="role-card {{ old('role') === 'staff' ? 'selected' : '' }}"
                                data-role-card="staff"
                                aria-pressed="{{ old('role') === 'staff' ? 'true' : 'false' }}"
                            >
                                <svg viewBox="0 0 24 24">
                                    <rect x="5" y="4" width="14" height="16" rx="2"/>
                                    <path d="M9 4V2h6v2M9 10h6M9 14h2m2 0h2"/>
                                </svg>
                                <strong>Staff</strong>
                                <span>Anggota Dept.</span>
                            </button>

                            <button
                                type="button"
                                class="role-card {{ old('role') === 'pengurus' ? 'selected' : '' }}"
                                data-role-card="pengurus"
                                aria-pressed="{{ old('role') === 'pengurus' ? 'true' : 'false' }}"
                            >
                                <svg viewBox="0 0 24 24">
                                    <circle cx="9" cy="8" r="2.5"/>
                                    <circle cx="17" cy="9" r="2"/>
                                    <path d="M3.5 18c.5-3 2.3-4.5 5.5-4.5s5 1.5 5.5 4.5m.5-4c2.8-.5 4.8.8 5.5 3.5"/>
                                </svg>
                                <strong>Pengurus</strong>
                                <span>BPI/BPH</span>
                            </button>
                        </div>

                        @error('role')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field-group">
                        <label for="identity">Email UB atau NIM</label>
                        <div class="input-wrap">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <rect x="3" y="5" width="18" height="14" rx="1"/>
                                <path d="m4 7 8 6 8-6"/>
                            </svg>
                            <input
                                id="identity"
                                name="identity"
                                type="text"
                                value="{{ old('identity') }}"
                                placeholder="Masukkan email UB atau NIM"
                                autocomplete="username"
                                required
                            >
                        </div>
                        @error('identity')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field-group password-group">
                        <div class="label-line">
                            <label for="password">Kata Sandi</label>
                            <a href="{{ route('password.request') }}">Lupa kata sandi?</a>
                        </div>

                        <div class="input-wrap">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <rect x="5" y="10" width="14" height="11" rx="2"/>
                                <path d="M8 10V7a4 4 0 0 1 8 0v3m-4 4v3"/>
                            </svg>
                            <input
                                id="password"
                                name="password"
                                type="password"
                                placeholder="Masukkan kata sandi"
                                autocomplete="current-password"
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

                    <label class="remember-row">
                        <input type="checkbox" name="remember" value="1">
                        Ingat saya di perangkat ini
                    </label>

                    <button class="submit-button" type="submit">
                        Masuk ke Dashboard <span aria-hidden="true">→</span>
                    </button>
                </form>
            </div>
        </section>
    </main>
</div>
@endsection
