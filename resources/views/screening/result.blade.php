@extends('layouts.app')

@section('title', 'Hasil Skrining - BurnoutCare')

@section('content')

<link rel="stylesheet" href="{{ asset('css/main.css') }}?v={{ @filemtime(public_path('css/main.css')) }}">
<link rel="stylesheet" href="{{ asset('css/hasil.css') }}?v={{ @filemtime(public_path('css/hasil.css')) }}">

@php
    $results   = collect($results);
    $solutions = collect($solutions);

    // Ganti ambang ini bila penelitian Anda memakai angka lain
    $highFrom   = 0.70;
    $mediumFrom = 0.40;

    $levelOf = fn ($v) => $v >= $highFrom ? 'high' : ($v >= $mediumFrom ? 'medium' : 'low');
    $labels  = ['low' => 'Rendah', 'medium' => 'Sedang', 'high' => 'Tinggi'];
    $texts   = [
        'low' => 'Jawaban Anda menunjukkan dukungan bukti yang rendah terhadap gejala burnout kerja. Tetap jaga keseimbangan antara bekerja dan beristirahat.',
        'medium' => 'Ada beberapa tanda kelelahan kerja yang patut diperhatikan. Pertimbangkan saran di bawah agar kondisi ini tidak berkembang.',
        'high' => 'Jawaban Anda menunjukkan dukungan bukti yang tinggi terhadap gejala burnout kerja. Pertimbangkan saran di bawah dan berbicara dengan orang tepercaya atau tenaga profesional.',
    ];

    $number  = fn ($v, $d = 2) => number_format($v, $d, ',', '.');
    $average = (float) ($results->avg(fn ($r) => (float) $r->cf_result) ?? 0);
    $overall = $levelOf($average);
    $ranked  = $results->sortByDesc(fn ($r) => (float) $r->cf_result)->values();
@endphp

<div class="identity-wrapper d-flex flex-column min-vh-100">

    <nav class="navbar navbar-light bg-white sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="{{ route('home') }}">BurnoutCare</a>
        </div>
    </nav>

    <main class="rs-page flex-grow-1">
        <div class="rs-container">

            <header>
                <h1>Hasil skrining burnout kerja</h1>
                <p class="rs-muted">Hasil perhitungan Certainty Factor berdasarkan jawaban yang telah Anda berikan.</p>
            </header>

            <dl class="rs-person">
                <div><dt>Kode responden</dt><dd>{{ $screening->respondent_code }}</dd></div>
                <div><dt>Nama responden</dt><dd>{{ $screening->name }}</dd></div>
                <div><dt>Tanggal lahir</dt><dd>{{ \Carbon\Carbon::parse($screening->birth_date)->locale('id')->translatedFormat('d F Y') }}</dd></div>
                <div><dt>Tanggal skrining</dt><dd>{{ \Carbon\Carbon::parse($screening->screening_date)->locale('id')->translatedFormat('d F Y, H:i') }}</dd></div>
            </dl>

            @if ($results->isEmpty())
                <p class="rs-section rs-muted">Belum tersedia hasil skrining untuk ditampilkan.</p>
            @else
                <section class="rs-section rs-summary">
                    <div class="level-{{ $overall }}">
                        <span class="rs-label">Rata-rata CF Anda</span>
                        <strong class="rs-score">{{ $number($average * 100) }}%</strong>
                        <div class="rs-meter" aria-hidden="true">
                            <span style="width: {{ min(100, max(0, $average * 100)) }}%"></span>
                        </div>
                        <p class="rs-level">Indikasi {{ strtolower($labels[$overall]) }}</p>
                        <p class="rs-muted">{{ $texts[$overall] }}</p>
                    </div>

                    <div>
                        <span class="rs-label">Nilai per dimensi</span>

                        <div class="rs-row rs-axis" aria-hidden="true">
                            <span></span>
                            <div><span>0%</span><span>50%</span><span>100%</span></div>
                            <span></span>
                        </div>

                        @foreach ($results as $result)
                            @php
                                $value = (float) $result->cf_result;
                                $level = $levelOf($value);
                            @endphp
                            <div class="rs-row level-{{ $level }}">
                                <div class="rs-name">{{ $result->name }}<small>{{ $labels[$level] }}</small></div>
                                <div class="rs-track" aria-hidden="true">
                                    <span style="width: {{ min(100, max(0, $value * 100)) }}%"></span>
                                </div>
                                <b>{{ $number($value * 100) }}%</b>
                            </div>
                        @endforeach

                        @if ($ranked->count() > 1)
                            <p class="rs-muted">
                                Skor tertinggi ada pada <strong>{{ $ranked->first()->name }}</strong>,
                                sedangkan yang terendah pada <strong>{{ $ranked->last()->name }}</strong>.
                            </p>
                        @endif

                        <p class="rs-muted">Rendah: di bawah 40%. Sedang: 40% sampai di bawah 70%. Tinggi: 70% ke atas.</p>
                    </div>
                </section>

                <section class="rs-section">
                    <h2>Penjelasan dimensi</h2>
                    @foreach ($results as $result)
                        <div class="rs-item">
                            <h3>{{ $result->code }} · {{ $result->name }}</h3>
                            <div>
                                <p>{{ $result->description }}</p>
                                <p class="rs-muted">Nilai CF: {{ $number((float) $result->cf_result, 4) }}</p>
                            </div>
                        </div>
                    @endforeach
                </section>

                <section class="rs-section">
                    <h2>Solusi dan saran</h2>
                    <p class="rs-muted">Diurutkan mulai dari dimensi dengan nilai tertinggi.</p>

                    @forelse ($ranked as $result)
                        @if ($solution = $solutions->get($result->dimension_id))
                            @php $level = $levelOf((float) $result->cf_result); @endphp
                            <article class="rs-item rs-solution level-{{ $level }}">
                                <div class="rs-figure">
                                    @include('partials.ilustrasi', ['id' => $result->dimension_id])
                                </div>
                                <h3>
                                    {{ $result->name }}
                                    <small>{{ $labels[$level] }}{{ $loop->first && $level !== 'low' ? ', prioritas' : '' }}</small>
                                </h3>
                                <p>{{ $solution->description }}</p>
                            </article>
                        @endif
                    @empty
                    @endforelse

                    @if ($solutions->isEmpty())
                        <p class="rs-muted">Belum tersedia solusi untuk hasil skrining ini.</p>
                    @endif
                </section>
            @endif

            <section class="rs-section">
                <h2>Informasi hasil skrining</h2>
                <p class="rs-muted">Hasil skrining diperoleh menggunakan metode Certainty Factor (CF), yaitu metode yang mengombinasikan bobot keyakinan pakar dan tingkat keyakinan pengguna terhadap setiap indikator.</p>
                <p class="rs-muted">Nilai yang ditampilkan merupakan nilai dukungan bukti berdasarkan masing-masing dimensi burnout dan bukan merupakan ukuran tingkat keparahan klinis. Kategori rendah, sedang, dan tinggi hanya untuk memudahkan pembacaan.</p>
                <p class="rs-muted">Hasil ini merupakan skrining awal dan bukan diagnosis medis atau psikologis. Hasil skrining tidak dapat digunakan sebagai satu-satunya dasar untuk menyimpulkan bahwa seseorang mengalami burnout kerja.</p>
            </section>

            <div class="rs-actions">
                <a href="{{ route('home') }}" class="rs-button">Kembali ke beranda</a>
                <button type="button" onclick="window.print()" class="rs-button rs-primary">Cetak hasil</button>
            </div>

        </div>
    </main>

    <footer class="identity-footer text-center">
        <div class="container">
            <p>BurnoutCare &copy; {{ date('Y') }}</p>
            <p>Sistem Skrining Awal Burnout Kerja</p>
        </div>
    </footer>

</div>

@endsection