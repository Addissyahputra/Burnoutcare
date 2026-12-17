@extends('layouts.app')

@section('title', 'Identitas Responden - BurnoutCare')

@section('content')

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/identity.css') }}">

<div class="identity-wrapper">

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg identity-nav sticky-top" id="identityNav">
        <div class="container">
            <a class="identity-brand" href="{{ route('home') }}">
                <span class="identity-brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20.8 5.6a5 5 0 0 0-7.1 0L12 7.3l-1.7-1.7a5 5 0 0 0-7.1 7.1L12 21l8.8-8.3a5 5 0 0 0 0-7.1z"/>
                    </svg>
                </span>
                <span>BurnoutCare</span>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button"
                data-bs-toggle="collapse" data-bs-target="#identityNavbarMenu"
                aria-controls="identityNavbarMenu" aria-expanded="false"
                aria-label="Buka menu navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="identityNavbarMenu">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-4">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#beranda">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#tentang">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#cara-kerja">Cara kerja</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#dimensi">Dimensi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#faq">FAQ</a>
                    </li>
                    <li class="nav-item mt-2 mt-lg-0">
                        <a class="identity-nav-cta active"
                            href="{{ route('screening.identity') }}" aria-current="page">
                            Mulai skrining
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    {{-- HALAMAN IDENTITAS --}}
    <main class="identity-page">
        <div class="container identity-container">

            <header class="identity-heading">
                <span class="identity-eyebrow">SKRINING AWAL BURNOUT KERJA</span>
                <h1>Identitas Responden</h1>
                <p>
                    Lengkapi identitas diri sebelum memulai skrining awal
                    indikasi burnout kerja.
                </p>
            </header>

            {{-- PROGRESS --}}
            <nav class="screening-progress" aria-label="Tahapan skrining">
                <div class="progress-step active" aria-current="step">
                    <span class="progress-number">01</span>
                    <span class="progress-label">Identitas</span>
                </div>

                <span class="progress-connector is-next" aria-hidden="true"></span>

                <div class="progress-step">
                    <span class="progress-number">02</span>
                    <span class="progress-label">Pertanyaan</span>
                </div>

                <span class="progress-connector" aria-hidden="true"></span>

                <div class="progress-step">
                    <span class="progress-number">03</span>
                    <span class="progress-label">Hasil</span>
                </div>
            </nav>

            {{-- FORM CARD --}}
            <section class="identity-card" aria-labelledby="identityFormTitle">

                <div class="identity-card-heading">
                    <div class="identity-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="8" r="4"></circle>
                            <path d="M4 20c0-3.5 3.6-6 8-6s8 2.5 8 6"></path>
                        </svg>
                    </div>

                    <div class="identity-card-title">
                        <h2 id="identityFormTitle">Informasi pribadi</h2>
                        <p>Masukkan informasi berikut dengan benar.</p>
                    </div>

                    <span class="identity-step-pill">Langkah 1 dari 3</span>
                </div>

                <div class="identity-divider"></div>

                @if (session('success'))
                    <div class="alert alert-success" role="alert">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        Periksa kembali data yang dimasukkan.
                    </div>
                @endif

                <form id="identityForm"
                    action="{{ route('screening.identity.store') }}"
                    method="POST">
                    @csrf

                    <div class="form-field form-field-full">
                        <label for="name" class="form-label">Nama lengkap</label>
                        <input
                            type="text"
                            class="form-control @error('name') is-invalid @enderror"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Masukkan nama lengkap"
                            maxlength="255"
                            autocomplete="name"
                            required
                        >
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row identity-form-row">
                        <div class="col-md-6 form-field">
                            <label for="birth_date" class="form-label">Tanggal lahir</label>
                            <input
                                type="date"
                                class="form-control @error('birth_date') is-invalid @enderror"
                                id="birth_date"
                                name="birth_date"
                                value="{{ old('birth_date') }}"
                                min="1981-01-01"
                                max="1996-12-31"
                                autocomplete="bday"
                                aria-describedby="birth_date_hint"
                                required
                            >
                            @error('birth_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small id="birth_date_hint" class="form-hint">
                                Rentang kelahiran 1981–1996 (Gen milenial)
                            </small>
                        </div>

                        <div class="col-md-6 form-field">
                            <span class="form-label d-block" id="gender_label">
                                Jenis kelamin <span class="optional">(opsional)</span>
                            </span>

                            <div class="ic-segment" role="radiogroup"
                                aria-labelledby="gender_label">

                                <input type="radio" name="gender" id="gender_l"
                                    value="Laki-laki"
                                    {{ old('gender') == 'Laki-laki' ? 'checked' : '' }}>
                                <label for="gender_l">Laki-laki</label>

                                <input type="radio" name="gender" id="gender_p"
                                    value="Perempuan"
                                    {{ old('gender') == 'Perempuan' ? 'checked' : '' }}>
                                <label for="gender_p">Perempuan</label>

                                <input type="radio" name="gender" id="gender_skip"
                                    value=""
                                    {{ old('gender') ? '' : 'checked' }}>
                                <label for="gender_skip">Lewati</label>
                            </div>

                            @error('gender')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- INFORMASI & PRIVASI --}}
                    <div class="identity-notice" role="note">
                        <span class="notice-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                            </svg>
                        </span>
                        <div>
                            <strong>Privasi &amp; Ketentuan</strong>
                            <p>
                                Data identitas Anda dijaga kerahasiaannya dan hanya digunakan untuk
                                keperluan skrining serta rekap penelitian secara anonim. Hasil skrining
                                bersifat awal dan bukan diagnosis klinis.
                            </p>
                        </div>
                    </div>

                    {{-- TOMBOL --}}
                    <div class="identity-actions">
                        <a href="{{ route('home') }}" class="btn-back">Kembali</a>

                        <button type="submit" class="btn-next">
                            <span class="btn-label">Lanjutkan skrining</span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true">
                                <path d="M5 12h14"></path>
                                <path d="m13 6 6 6-6 6"></path>
                            </svg>
                        </button>
                    </div>
                </form>
            </section>
        </div>
    </main>

    {{-- FOOTER --}}
    <footer class="identity-footer">
        <div class="container">
            <p class="identity-footer-copy">
                <strong>BurnoutCare</strong> © {{ date('Y') }} · Sistem skrining awal burnout kerja
            </p>
        </div>
    </footer>

</div>

<script>
(function () {
    var nav = document.getElementById('identityNav');
    var menu = document.getElementById('identityNavbarMenu');

    function updateNav() {
        if (nav) {
            nav.classList.toggle('is-scrolled', window.scrollY > 8);
        }
    }

    updateNav();
    window.addEventListener('scroll', updateNav, { passive: true });

    if (menu) {
        menu.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                if (menu.classList.contains('show') && window.bootstrap) {
                    bootstrap.Collapse.getOrCreateInstance(menu).hide();
                }
            });
        });
    }

    var form = document.getElementById('identityForm');
    if (!form) return;

    var button = form.querySelector('.btn-next');
    var label = button.querySelector('.btn-label');
    var original = label.textContent;

    form.addEventListener('submit', function () {
        if (!form.checkValidity()) return;

        button.classList.add('is-loading');
        button.setAttribute('aria-disabled', 'true');
        label.textContent = 'Memproses…';
    });

    window.addEventListener('pageshow', function (event) {
        if (event.persisted) {
            button.classList.remove('is-loading');
            button.removeAttribute('aria-disabled');
            label.textContent = original;
        }
    });
})();
</script>

@endsection