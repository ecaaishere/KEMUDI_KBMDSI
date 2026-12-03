@extends('layouts.kemudi')
@section('title', 'Lupa Kata Sandi')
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
                <h1>Pulihkan Akses Akun</h1>
                <p>Masukkan email UB yang terdaftar. Kami akan mengirimkan tautan untuk mengatur ulang kata sandi.</p>
            </div>
        </section>

        <section class="form-panel" aria-label="Form lupa kata sandi KEMUDI">
            <div class="cabinet-pill">
                <i></i>KBMDSI • KABINET IMAGINERA 2026/2027<i></i>
            </div>

            <div class="form-content">
                <div class="auth-tabs">
                    <a class="active" href="{{ route('password.request') }}">Atur Ulang Kata Sandi</a>
                    <a href="{{ route('login') }}">Kembali Masuk</a>
                </div>

                @if (session('status'))
                    <p class="success-text">{{ session('status') }}</p>
                @endif

                <form method="POST" action="{{ route('password.email') }}" novalidate>
                    @csrf

                    <div class="field-group">
                        <label for="email">Email UB</label>
                        <div class="input-wrap">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <rect x="3" y="5" width="18" height="14" rx="1"/>
                                <path d="m4 7 8 6 8-6"/>
                            </svg>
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

                    <button class="submit-button" type="submit">
                        Kirim Tautan Reset <span aria-hidden="true">→</span>
                    </button>
                </form>
            </div>
        </section>
    </main>
</div>
@endsection