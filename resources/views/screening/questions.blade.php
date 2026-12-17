@extends('layouts.app')

@section('title', 'Pertanyaan Skrining - BurnoutCare')

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
@endpush

@section('content')

<div class="identity-wrapper is-questions d-flex flex-column min-vh-100">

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
                            href="{{ route('screening.identity') }}">
                            Mulai skrining
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="identity-page questions-page flex-grow-1">
        <div class="container questions-container">

            {{-- JUDUL --}}
            <div class="identity-heading text-center mb-4">
                <h1 class="section-title">Pertanyaan Skrining</h1>
                <p class="section-description">
                    Jawablah setiap pertanyaan sesuai dengan kondisi yang Anda alami
                    selama menjalankan pekerjaan.
                </p>
            </div>

            {{-- PROGRESS TAHAPAN --}}
            <div class="screening-progress" aria-label="Langkah skrining">
                <div class="progress-step completed">
                    <div class="progress-number">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="3" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path d="m5 12.5 4.5 4.5L19 7.5"></path>
                        </svg>
                    </div>
                    <span class="progress-label">Identitas</span>
                </div>

                <div class="progress-connector active"></div>

                <div class="progress-step active" aria-current="step">
                    <div class="progress-number">02</div>
                    <span class="progress-label">Pertanyaan</span>
                </div>

                <div class="progress-connector is-next"></div>

                <div class="progress-step">
                    <div class="progress-number">03</div>
                    <span class="progress-label">Hasil</span>
                </div>
            </div>

            {{-- INFORMASI RESPONDEN --}}
            <div class="question-info-card">
                <div class="question-info-header">
                    <div class="question-info-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="8" r="4"></circle>
                            <path d="M4 20c0-3.5 3.6-6 8-6s8 2.5 8 6"></path>
                        </svg>
                    </div>
                    <h5>Informasi responden</h5>
                </div>

                <div class="question-identity-data">
                    <div class="identity-data-item">
                        <small>Nama lengkap</small>
                        <strong>{{ $screening->name }}</strong>
                    </div>

                    <div class="identity-data-item">
                        <small>Kode responden</small>
                        <strong class="respondent-code">
                            {{ $screening->respondent_code }}
                        </strong>
                    </div>

                    <div class="identity-data-item">
                        <small>Jumlah pertanyaan</small>
                        <strong>{{ $indicators->flatten()->count() }} pertanyaan</strong>
                    </div>
                </div>
            </div>

            {{-- PESAN ERROR --}}
            @if (session('error'))
                <div class="alert alert-danger questions-alert" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger questions-alert" role="alert">
                    <strong>Periksa kembali jawaban Anda.</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="questionsForm"
                class="questions-form-layout"
                action="{{ route('screening.answers.store') }}"
                method="POST"
                novalidate>
                @csrf

                @php
                    $number = 1;
                    $totalQuestions = $indicators->flatten()->count();

                    $answerOptions = [
                        '0'    => 'Tidak pernah',
                        '0.25' => 'Jarang',
                        '0.5'  => 'Kadang-kadang',
                        '0.75' => 'Sering',
                        '1'    => 'Selalu',
                    ];
                @endphp

                @foreach ($dimensions as $dimension)
                    @php
                        $dimensionIndicators = $indicators->get($dimension->id, collect());
                    @endphp

                    <section class="dimension-question-card"
                        data-total="{{ $dimensionIndicators->count() }}">

                        <div class="dimension-question-heading">
                            <div class="dimension-heading-main">
                                <span class="dimension-code">{{ $dimension->code }}</span>
                                <div>
                                    <h2 class="dimension-title">{{ $dimension->name }}</h2>
                                    @if ($dimension->description)
                                        <p>{{ $dimension->description }}</p>
                                    @endif
                                </div>
                            </div>

                            <span class="dimension-question-count">
                                <span class="js-dimension-done">0</span>/{{ $dimensionIndicators->count() }} terjawab
                            </span>
                        </div>

                        @foreach ($dimensionIndicators as $indicator)
                            <div class="question-item" id="q-{{ $indicator->code }}">
                                <div class="question-text">
                                    <span class="question-number">{{ sprintf('%02d', $number) }}</span>
                                    <p>{{ $indicator->name }}</p>
                                </div>

                                <div class="answer-options" role="radiogroup"
                                    aria-label="Jawaban pertanyaan {{ $number }}"
                                    aria-describedby="err-{{ $indicator->code }}">

                                    @foreach ($answerOptions as $value => $label)
                                        <label class="answer-option">
                                            <input
                                                type="radio"
                                                name="answers[{{ $indicator->code }}]"
                                                value="{{ $value }}"
                                                {{ (string) old('answers.' . $indicator->code) === (string) $value ? 'checked' : '' }}
                                                required
                                            >
                                            <span>{{ $label }}</span>
                                        </label>
                                    @endforeach
                                </div>

                                <div class="question-error" id="err-{{ $indicator->code }}" role="alert" hidden>
                                    Pilih salah satu jawaban.
                                </div>
                            </div>

                            @php $number++; @endphp
                        @endforeach
                    </section>
                @endforeach

                {{-- RINGKASAN DAN TOMBOL --}}
                <div class="question-actions">
                    <div class="question-summary" aria-live="polite">
                        <div class="question-summary-text">
                            <strong id="answeredCount">0</strong>
                            dari {{ $totalQuestions }} pertanyaan terjawab
                        </div>

                        <div class="question-meter" role="progressbar"
                            aria-valuemin="0"
                            aria-valuemax="{{ $totalQuestions }}"
                            aria-valuenow="0">
                            <span id="answeredBar"></span>
                        </div>
                    </div>

                    <div class="question-buttons">
                        <a href="{{ route('screening.identity') }}" class="btn-back">
                            Kembali
                        </a>

                        <button type="submit" class="btn-next">
                            <span class="btn-label">Hitung hasil</span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true">
                                <path d="M5 12h14"></path>
                                <path d="m13 6 6 6-6 6"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </main>

    {{-- FOOTER --}}
    <footer class="identity-footer">
        <div class="container">
            <div class="identity-footer-inner">
                <div>
                    <strong>BurnoutCare</strong>
                    <p>Sistem pakar skrining awal burnout kerja</p>
                </div>
                <small>© {{ date('Y') }} BurnoutCare. All rights reserved.</small>
            </div>
        </div>
    </footer>

</div>

@endsection

@push('scripts')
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

    var form = document.getElementById('questionsForm');
    if (!form) return;

    var items = Array.prototype.slice.call(form.querySelectorAll('.question-item'));
    var sections = Array.prototype.slice.call(form.querySelectorAll('.dimension-question-card'));
    var countEl = document.getElementById('answeredCount');
    var barEl = document.getElementById('answeredBar');
    var meterEl = barEl ? barEl.parentNode : null;
    var button = form.querySelector('.btn-next');
    var label = button ? button.querySelector('.btn-label') : null;
    var originalLabel = label ? label.textContent : '';
    var total = items.length;

    // Kunci unik localStorage per responden
    var storageKey = 'burnoutcare_answers_{{ $screening->screening_id }}';

    function loadSavedAnswers() {
        try {
            return JSON.parse(localStorage.getItem(storageKey) || '{}');
        } catch (e) {
            return {};
        }
    }

    function saveAnswer(name, value) {
        try {
            var current = loadSavedAnswers();
            current[name] = value;
            localStorage.setItem(storageKey, JSON.stringify(current));
        } catch (e) {}
    }

    function clearSavedAnswers() {
        try {
            localStorage.removeItem(storageKey);
        } catch (e) {}
    }

    function restoreAnswers() {
        var saved = loadSavedAnswers();

        Object.keys(saved).forEach(function (name) {
            var val = saved[name];
            var selector = 'input[type="radio"][name="' + CSS.escape(name) + '"][value="' + CSS.escape(val) + '"]';
            var radio = form.querySelector(selector);
            if (radio) {
                radio.checked = true;
            }
        });
    }

    function isAnswered(item) {
        return !!item.querySelector('input[type="radio"]:checked');
    }

    function setMissing(item, missing) {
        var error = item.querySelector('.question-error');
        item.classList.toggle('is-missing', missing);
        if (error) error.hidden = !missing;
    }

    function update() {
        var done = 0;

        items.forEach(function (item) {
            var answered = isAnswered(item);
            item.classList.toggle('is-answered', answered);

            if (answered) {
                done++;
                setMissing(item, false);
            }
        });

        if (countEl) countEl.textContent = done;
        if (barEl) barEl.style.width = (total ? (done / total) * 100 : 0) + '%';
        if (meterEl) meterEl.setAttribute('aria-valuenow', done);

        sections.forEach(function (section) {
            var rows = section.querySelectorAll('.question-item');
            var sectionDone = 0;

            for (var i = 0; i < rows.length; i++) {
                if (isAnswered(rows[i])) sectionDone++;
            }

            var counter = section.querySelector('.js-dimension-done');
            if (counter) counter.textContent = sectionDone;

            var badge = section.querySelector('.dimension-question-count');
            if (badge) {
                badge.classList.toggle(
                    'is-complete',
                    sectionDone === rows.length && rows.length > 0
                );
            }
        });
    }

    // Simpan otomatis setiap kali user klik jawaban
    form.addEventListener('change', function (event) {
        var target = event.target;
        if (target && target.type === 'radio' && target.name) {
            saveAnswer(target.name, target.value);
        }
        update();
    });

    // Pulihkan jawaban terakhir lalu perbarui progress bar & hitungan
    restoreAnswers();
    update();

    form.addEventListener('submit', function (event) {
        var firstMissing = null;

        items.forEach(function (item) {
            if (!isAnswered(item)) {
                setMissing(item, true);
                if (!firstMissing) firstMissing = item;
            }
        });

        if (firstMissing) {
            event.preventDefault();

            var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            firstMissing.scrollIntoView({
                behavior: reduce ? 'auto' : 'smooth',
                block: 'center'
            });

            var firstInput = firstMissing.querySelector('input[type="radio"]');
            if (firstInput) {
                firstInput.focus({ preventScroll: true });
            }

            return;
        }

        // Bersihkan localStorage hanya saat semua valid dan siap dikirim
        clearSavedAnswers();

        if (button) {
            button.classList.add('is-loading');
            button.setAttribute('aria-disabled', 'true');
        }
        if (label) {
            label.textContent = 'Memproses…';
        }
    });

    window.addEventListener('pageshow', function (event) {
        if (event.persisted) {
            if (button) {
                button.classList.remove('is-loading');
                button.removeAttribute('aria-disabled');
            }
            if (label) {
                label.textContent = originalLabel;
            }
            restoreAnswers();
            update();
        }
    });
})();
</script>
@endpush