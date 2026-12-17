@extends('layouts.app')

@section('title', 'Hasil Skrining - BurnoutCare')

@section('content')

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    /* Disembunyikan saat dibuka normal di browser */
    .rs-print-brand,
    .rs-print-wm {
        display: none;
    }

    .rs-chart-box {
        max-width: 380px;
        margin: 16px auto 0;
    }

    @media print {
        /* Pastikan warna batang grafik & badge tetap tercetak */
        * {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        /* Header kecil BurnoutCare di atas halaman cetak */
        .rs-print-brand {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-bottom: 12px;
            margin-bottom: 20px;
            border-bottom: 1px solid #dce3d5;
            font-size: 12px;
            color: #4a5746;
        }
        .rs-print-brand strong {
            font-family: 'DM Serif Display', Georgia, serif;
            font-size: 20px;
            font-weight: 400;
            color: #1e2b1b;
        }

        /* Watermark diagonal tipis di tengah setiap halaman cetak */
        .rs-print-wm {
            display: block;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-32deg);
            font-family: 'DM Serif Display', Georgia, serif;
            font-size: 86px;
            letter-spacing: 0.04em;
            color: rgba(30, 43, 27, 0.06);
            white-space: nowrap;
            pointer-events: none;
            z-index: 0;
        }

        .rs-container {
            position: relative;
            z-index: 1;
        }

        /* Rapikan baris nilai per dimensi di mode cetak agar tidak mepet/kepotong */
        .rs-row {
            display: grid !important;
            grid-template-columns: 150px 1fr 64px !important;
            gap: 12px !important;
            align-items: center !important;
        }
        .rs-name small {
            display: block;
            margin-left: 0 !important;
        }
        .rs-track {
            min-width: 100px !important;
        }

        /* Cegah kartu solusi terpotong di tengah halaman */
        .rs-item,
        .rs-summary,
        .rs-chart-section {
            break-inside: avoid;
            page-break-inside: avoid;
        }

        /* Sembunyikan navbar & tombol aksi saat print */
        .identity-nav,
        .rs-actions {
            display: none !important;
        }
    }
</style>

@php
    $results   = collect($results);
    $solutions = collect($solutions);

    // Ambang kategori CF
    $highFrom   = 0.70;
    $mediumFrom = 0.40;

    $levelOf = fn ($v) => $v >= $highFrom ? 'high' : ($v >= $mediumFrom ? 'medium' : 'low');
    $labels  = ['low' => 'Rendah', 'medium' => 'Sedang', 'high' => 'Tinggi'];
    $texts   = [
        'low'    => 'Jawaban Anda menunjukkan dukungan bukti yang rendah terhadap gejala burnout kerja. Tetap jaga keseimbangan antara bekerja dan beristirahat.',
        'medium' => 'Ada beberapa tanda kelelahan kerja yang patut diperhatikan. Pertimbangkan saran di bawah agar kondisi ini tidak berkembang.',
        'high'   => 'Jawaban Anda menunjukkan dukungan bukti yang tinggi terhadap gejala burnout kerja. Pertimbangkan saran di bawah dan berbicara dengan orang tepercaya atau tenaga profesional.',
    ];

    // Arahan tambahan berdasarkan tingkat persentase tiap dimensi
    $levelTips = [
        'low'    => 'Pertahankan kebiasaan baik ini dengan tetap menjaga jadwal istirahat dan batasan jam kerja.',
        'medium' => 'Mulai evaluasi pemicu stres di area ini dalam 1–2 minggu ke depan agar tidak semakin berat.',
        'high'   => 'Prioritas utama: segera kurangi beban di area ini dan pertimbangkan berkonsultasi dengan atasan, orang terdekat, atau psikolog.',
    ];

    $number   = fn ($v, $d = 2) => number_format($v, $d, ',', '.');
    $average  = (float) ($results->avg(fn ($r) => (float) $r->cf_result) ?? 0);
    $overall  = $levelOf($average);
    $ranked   = $results->sortByDesc(fn ($r) => (float) $r->cf_result)->values();
    $avgWidth = min(100, max(0, $average * 100));

    $chartLabels = $results->pluck('name')->values()->all();
    $chartValues = $results->map(fn ($r) => round((float) $r->cf_result * 100, 2))->values()->all();
@endphp

<div class="identity-wrapper d-flex flex-column min-vh-100">

    <nav class="identity-nav sticky-top">
        <div class="container d-flex align-items-center justify-content-between">
            <a class="identity-brand" href="{{ route('home') }}">
                <span class="identity-brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.1"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20.8 5.6a5 5 0 0 0-7.1 0L12 7.3l-1.7-1.7a5 5 0 0 0-7.1 7.1L12 21l8.8-8.3a5 5 0 0 0 0-7.1z"/>
                    </svg>
                </span>
                <span>BurnoutCare</span>
            </a>

            <div class="d-flex align-items-center gap-2">
                <a class="btn-back" style="min-height:40px; padding:0 16px;" href="{{ route('home') }}">Beranda</a>
                <a class="identity-nav-cta" href="{{ route('history.index') }}">Riwayat</a>
            </div>
        </div>
    </nav>

    <main class="rs-page flex-grow-1">
        <div class="rs-container">

            {{-- Elemen watermark & header khusus saat cetak / PDF --}}
            <div class="rs-print-wm" aria-hidden="true">#BurnoutCare</div>
            <div class="rs-print-brand">
                <strong>BurnoutCare</strong>
                <span>#BurnoutCare · Skrining Awal Burnout Kerja</span>
            </div>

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
                            <span @style(['width: ' . $avgWidth . '%'])></span>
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
                                $value    = (float) $result->cf_result;
                                $level    = $levelOf($value);
                                $barWidth = min(100, max(0, $value * 100));
                            @endphp
                            <div class="rs-row level-{{ $level }}">
                                <div class="rs-name">{{ $result->name }}<small>{{ $labels[$level] }}</small></div>
                                <div class="rs-track" aria-hidden="true">
                                    <span @style(['width: ' . $barWidth . '%'])></span>
                                </div>
                                <b>{{ $number($value * 100) }}%</b>
                            </div>
                        @endforeach

                        @if ($ranked->count() > 1)
                            <p class="rs-muted" style="margin-top: 1rem;">
                                Skor tertinggi ada pada <strong>{{ $ranked->first()->name }}</strong>,
                                sedangkan yang terendah pada <strong>{{ $ranked->last()->name }}</strong>.
                            </p>
                        @endif

                        <p class="rs-muted">Rendah: di bawah 40%. Sedang: 40% sampai di bawah 70%. Tinggi: 70% ke atas.</p>
                    </div>
                </section>

                {{-- GRAFIK RADAR 4 DIMENSI --}}
                <section class="rs-section rs-chart-section">
                    <h2>Profil keseimbangan dimensi</h2>
                    <p class="rs-muted">Visualisasi cepat untuk melihat dimensi mana yang paling menonjol.</p>
                    <div class="rs-chart-box">
                        <canvas
                            id="burnoutRadarChart"
                            aria-label="Grafik radar nilai empat dimensi burnout"
                            data-labels="{{ json_encode($chartLabels) }}"
                            data-values="{{ json_encode($chartValues) }}"
                        ></canvas>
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
                    <p class="rs-muted">Diurutkan mulai dari dimensi dengan nilai tertinggi agar Anda tahu bagian mana yang paling perlu diprioritaskan.</p>

                    @foreach ($ranked as $result)
                        @php
                            $val      = (float) $result->cf_result;
                            $level    = $levelOf($val);
                            $solution = $solutions->get($result->dimension_id);
                        @endphp
                        <article class="rs-item rs-solution level-{{ $level }}">
                            <div class="rs-figure">
                                @include('partials.ilustrasi', ['id' => $result->dimension_id])
                            </div>
                            <h3>
                                {{ $result->name }}
                                <small>
                                    {{ $number($val * 100) }}% · {{ $labels[$level] }}{{ $loop->first && $level !== 'low' ? ', prioritas' : '' }}
                                </small>
                            </h3>
                            <div>
                                @if ($solution)
                                    <p>{{ $solution->description }}</p>
                                @endif
                                <p class="rs-muted" style="margin-top: .4rem;">
                                    <strong>Saran tindak lanjut:</strong> {{ $levelTips[$level] }}
                                </p>
                            </div>
                        </article>
                    @endforeach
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
            <p><strong>BurnoutCare</strong> &copy; {{ date('Y') }}</p>
            <p>Sistem Skrining Awal Burnout Kerja</p>
        </div>
    </footer>

</div>

@if ($results->isNotEmpty())
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
(function () {
    var ctx = document.getElementById('burnoutRadarChart');
    if (!ctx || typeof Chart === 'undefined') return;

    var chartLabels = JSON.parse(ctx.dataset.labels || '[]');
    var chartValues = JSON.parse(ctx.dataset.values || '[]');

    new Chart(ctx, {
        type: 'radar',
        data: {
            labels: chartLabels,
            datasets: [{
                label: 'Nilai CF (%)',
                data: chartValues,
                fill: true,
                backgroundColor: 'rgba(30, 43, 27, 0.14)',
                borderColor: '#1e2b1b',
                borderWidth: 2,
                pointBackgroundColor: '#1e2b1b',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2,
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function (c) {
                            return ' ' + c.raw.toFixed(2).replace('.', ',') + '%';
                        }
                    }
                }
            },
            scales: {
                r: {
                    min: 0,
                    max: 100,
                    ticks: {
                        stepSize: 25,
                        backdropColor: 'transparent',
                        color: '#727f6e',
                        font: { size: 11 }
                    },
                    grid: { color: '#dce3d5' },
                    angleLines: { color: '#dce3d5' },
                    pointLabels: {
                        color: '#1e2b1b',
                        font: { family: 'Plus Jakarta Sans, sans-serif', size: 12, weight: '600' }
                    }
                }
            }
        }
    });
})();
</script>
@endif

@endsection