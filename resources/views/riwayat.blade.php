@extends('layouts.app')

@section('title', 'Riwayat Responden - BurnoutCare')

@section('content')

@php
    // Format persen Indonesia: 0.4803 -> "48,03%"
    $pct = fn ($v) => $v === null ? '–' : number_format($v * 100, 2, ',', '.') . '%';

    // Persentase progres (aman dari pembagian nol)
    $progress = $target > 0 ? min(100, $summary['count'] / $target * 100) : 0;

    // Responden yang belum menyelesaikan skrining
    $done = $rows->filter(fn ($r) => $r->total !== null)->values();
    $open = $rows->filter(fn ($r) => $r->total === null)->values();
    $pending = $open->count();
@endphp

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">

<style>
/* =========================================================
   BurnoutCare – Riwayat Responden
   ========================================================= */
.hs-wrapper {
    --ink: #17262e;
    --ink-2: #50626d;
    --muted: #82919b;
    --line: #dde4e8;
    --paper: #f6f8f9;
    --surface: #ffffff;
    --brand: #2b7a8a;
    --brand-deep: #1f5f6c;
    --cat-rendah: #2f7d57;
    --cat-sedang: #a8730a;
    --cat-tinggi: #b3412f;

    min-height: 100vh;
    display: flex;
    flex-direction: column;
    background: var(--paper);
    color: var(--ink);
    font-family: "IBM Plex Sans", system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
    font-size: 15px;
    line-height: 1.5;
    -webkit-font-smoothing: antialiased;
}
.hs-wrapper *, .hs-wrapper *::before, .hs-wrapper *::after { box-sizing: border-box; }

.hs-container { width: 100%; max-width: 1120px; margin: 0 auto; padding: 0 24px; }

/* ---------- Navbar ---------- */
.hs-nav { background: var(--surface); border-bottom: 1px solid var(--line); }
.hs-nav-inner { display: flex; align-items: center; justify-content: space-between; height: 60px; }
.hs-wrapper .identity-brand {
    display: inline-flex; align-items: center; gap: 10px;
    font-weight: 600; font-size: 16px; color: var(--ink); text-decoration: none;
}
.hs-wrapper .identity-brand-mark {
    display: grid; place-items: center; width: 32px; height: 32px;
    border-radius: 8px; background: var(--brand);
}
.hs-wrapper .identity-brand-mark svg { width: 17px; height: 17px; }
.hs-nav-link { color: var(--ink-2); font-size: 14px; text-decoration: none; }
.hs-nav-link:hover { color: var(--brand-deep); text-decoration: underline; text-underline-offset: 3px; }

/* ---------- Main ---------- */
.hs-main { flex: 1; padding: 40px 0 56px; }

.hs-heading { margin-bottom: 28px; }
.hs-heading h1 { margin: 0 0 6px; font-size: clamp(26px, 4vw, 32px); line-height: 1.2; font-weight: 600; letter-spacing: -.01em; }
.hs-heading p { margin: 0; color: var(--ink-2); max-width: 60ch; }

.hs-alert { margin-bottom: 20px; padding: 12px 16px; border-radius: 6px; background: #fbeceb; color: #8a2a1e; border: 1px solid #efc7c2; }

/* ---------- Rekap ---------- */
.hs-summary {
    display: grid;
    grid-template-columns: minmax(250px, 4fr) 7fr;
    gap: 32px 72px;
    align-items: start;
    margin-bottom: 44px;
    padding-bottom: 40px;
    border-bottom: 1px solid var(--line);
}

.hs-total-label { display: block; font-size: 14px; color: var(--ink-2); }
.hs-total-value {
    display: block; margin: 2px 0 10px;
    font-size: clamp(44px, 6vw, 56px); line-height: 1.05; font-weight: 600;
    letter-spacing: -.03em; font-variant-numeric: tabular-nums; color: var(--ink);
}
.hs-total-text { margin: 0 0 16px; max-width: 34ch; font-size: 14.5px; color: var(--ink-2); }

.hs-progress { height: 4px; border-radius: 4px; background: var(--line); overflow: hidden; margin-bottom: 14px; max-width: 280px; }
.hs-progress-fill { height: 100%; width: var(--w); background: var(--brand); border-radius: 4px; }

.hs-note { margin: 0 0 4px; font-size: 13.5px; color: var(--ink-2); }
.hs-note b { color: var(--ink); font-weight: 600; }

/* grafik titik: tiap dimensi satu titik pada skala 0-100% */
.hs-dims-title { margin: 0 0 4px; font-size: 14px; font-weight: 500; color: var(--ink-2); }

.hs-axis, .hs-dim {
    display: grid;
    grid-template-columns: minmax(130px, 190px) 1fr 68px;
    align-items: center;
    gap: 16px;
}
.hs-axis { font-size: 12px; color: var(--muted); }
.hs-axis-scale { position: relative; height: 18px; margin: 0 6px; }
.hs-axis-scale span { position: absolute; top: 0; }
.hs-axis-scale span:nth-child(1) { left: 0; transform: translateX(-50%); }
.hs-axis-scale span:nth-child(2) { left: 50%; transform: translateX(-50%); }
.hs-axis-scale span:nth-child(3) { left: 100%; transform: translateX(-50%); }

.hs-dims { list-style: none; margin: 0; padding: 0; }
.hs-dim { padding: 11px 0; }
.hs-dim-name { font-weight: 500; }
.hs-dim-value { text-align: right; font-weight: 600; font-variant-numeric: tabular-nums; }

.hs-plot {
    position: relative; height: 20px; margin: 0 6px;
    background: linear-gradient(var(--line), var(--line)) 50% 0 / 1px 100% no-repeat;
}
.hs-plot::before {
    content: ""; position: absolute; left: 0; right: 0; top: 50%;
    border-top: 1px dashed #c9d3d9;
}
.hs-plot-line {
    position: absolute; left: 0; top: 50%; width: var(--w); height: 2px;
    transform: translateY(-50%); background: var(--brand); border-radius: 2px;
}
.hs-plot-dot {
    position: absolute; left: var(--w); top: 50%; width: 13px; height: 13px;
    transform: translate(-50%, -50%); border-radius: 50%;
    background: var(--brand-deep); border: 2px solid var(--paper);
}

.hs-insight { margin: 10px 0 0; font-size: 14px; color: var(--ink-2); max-width: 58ch; }
.hs-insight b { color: var(--ink); font-weight: 600; }

/* ---------- Daftar ---------- */
.hs-list-head {
    display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between;
    gap: 16px; margin-bottom: 14px;
}
.hs-list-head h2 { margin: 0 0 2px; font-size: 20px; font-weight: 600; }
.hs-list-head p { margin: 0; color: var(--muted); font-size: 13.5px; }

.hs-tools { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; }
.hs-search { display: flex; gap: 8px; }
.hs-search input[type="search"] {
    width: 220px; height: 40px; padding: 0 12px;
    border: 1px solid var(--line); border-radius: 6px; background: var(--surface);
    font: inherit; font-size: 14px; color: var(--ink);
}
.hs-search input[type="search"]:focus { outline: 2px solid var(--brand); outline-offset: 1px; }

.hs-wrapper .bc-btn {
    display: inline-flex; align-items: center; justify-content: center;
    height: 40px; padding: 0 18px; border-radius: 6px;
    font: inherit; font-size: 14px; font-weight: 500;
    text-decoration: none; cursor: pointer; white-space: nowrap; box-shadow: none;
}
.hs-wrapper .bc-btn:focus-visible { outline: 2px solid var(--brand); outline-offset: 2px; }
.hs-wrapper .bc-btn-primary { background: var(--ink); color: #fff; border: 1px solid var(--ink); }
.hs-wrapper .bc-btn-primary:hover { background: #26404d; }
.hs-wrapper .bc-btn-ghost { background: var(--surface); color: var(--ink); border: 1px solid var(--line); }
.hs-wrapper .bc-btn-ghost:hover { border-color: var(--brand); color: var(--brand-deep); }

/* ---------- Tabel ---------- */
.hs-table-wrap { background: var(--surface); border: 1px solid var(--line); border-radius: 8px; overflow-x: auto; }

.hs-table { width: 100%; border-collapse: collapse; font-size: 14px; }
.hs-table th, .hs-table td { padding: 14px 12px; text-align: left; vertical-align: middle; border-bottom: 1px solid var(--line); }
.hs-table th:first-child, .hs-table td:first-child { padding-left: 20px; }
.hs-table th:last-child,  .hs-table td:last-child  { padding-right: 20px; }

.hs-table thead th {
    font-size: 13px; font-weight: 500; line-height: 1.3; color: var(--muted);
    vertical-align: bottom; border-bottom-color: var(--ink);
}
.hs-table tbody tr:hover { background: #f8fafb; }
.hs-table tbody tr:last-child td { border-bottom: 0; }

.hs-num { text-align: right !important; font-variant-numeric: tabular-nums; }

.hs-code { font-weight: 600; color: var(--brand-deep); }
.hs-name { font-weight: 500; min-width: 120px; }
.hs-date { color: var(--ink-2); white-space: nowrap; }
.hs-date small { display: block; color: var(--muted); font-size: 12.5px; }

.hs-cf { display: block; font-weight: 600; font-size: 15px; }
.hs-cat { display: inline-flex; align-items: center; gap: 6px; margin-top: 2px; font-size: 12.5px; color: var(--ink-2); }
.hs-cat::before { content: ""; width: 7px; height: 7px; border-radius: 50%; background: var(--muted); }
.hs-cat-rendah::before, .hs-cat-low::before, .hs-cat-green::before { background: var(--cat-rendah); }
.hs-cat-sedang::before, .hs-cat-medium::before, .hs-cat-mid::before, .hs-cat-yellow::before, .hs-cat-warning::before { background: var(--cat-sedang); }
.hs-cat-tinggi::before, .hs-cat-high::before, .hs-cat-red::before, .hs-cat-danger::before { background: var(--cat-tinggi); }


/* sel dimensi: warna makin pekat makin tinggi nilainya, jadi mudah dipindai */
.hs-heat { background: color-mix(in srgb, var(--brand) calc(var(--v) * 26%), transparent); }

/* responden yang belum selesai, dilipat di bawah tabel */
.hs-open { margin-top: 20px; background: var(--surface); border: 1px solid var(--line); border-radius: 8px; }
.hs-open summary {
    display: flex; align-items: center; justify-content: space-between; gap: 12px;
    padding: 15px 20px; font-weight: 500; color: var(--ink-2); cursor: pointer; list-style: none;
}
.hs-open summary::-webkit-details-marker { display: none; }
.hs-open summary:hover { color: var(--ink); }
.hs-open summary:focus-visible { outline: 2px solid var(--brand); outline-offset: -2px; border-radius: 8px; }
.hs-open summary::after {
    content: ""; width: 8px; height: 8px; margin-top: -4px;
    border-right: 2px solid var(--muted); border-bottom: 2px solid var(--muted);
    transform: rotate(45deg); transition: transform .15s;
}
.hs-open[open] summary::after { transform: rotate(-135deg); margin-top: 4px; }

.hs-open-list { list-style: none; margin: 0; padding: 0; border-top: 1px solid var(--line); }
.hs-open-list li {
    display: grid; grid-template-columns: 56px 1fr auto 40px; align-items: center; gap: 4px 20px;
    padding: 11px 20px; border-bottom: 1px solid var(--line); font-size: 14px;
}
.hs-open-list li:last-child { border-bottom: 0; }
.hs-open-list .hs-code, .hs-open-name { color: var(--muted); }
.hs-open-date { color: var(--muted); white-space: nowrap; }
.hs-open-list a { color: var(--brand-deep); font-weight: 500; text-align: right; text-decoration: none; }
.hs-open-list a:hover { text-decoration: underline; text-underline-offset: 3px; }

.hs-action { text-align: right !important; white-space: nowrap; }
.hs-action a { color: var(--brand-deep); font-weight: 500; text-decoration: none; }
.hs-action a:hover { text-decoration: underline; text-underline-offset: 3px; }
.hs-action a:focus-visible { outline: 2px solid var(--brand); outline-offset: 3px; border-radius: 2px; }

.hs-empty { text-align: center !important; padding: 48px 16px !important; color: var(--muted); }

.hs-table tfoot td { border-top: 1px solid var(--ink); border-bottom: 0; font-weight: 600; background: var(--paper); }

.hs-sr { position: absolute; width: 1px; height: 1px; margin: -1px; padding: 0; overflow: hidden; clip: rect(0,0,0,0); white-space: nowrap; border: 0; }

.hs-footnote { margin: 20px 0 0; max-width: 90ch; font-size: 12.5px; color: var(--muted); }

.hs-footer { padding: 22px 24px; text-align: center; font-size: 13px; color: var(--muted); background: var(--surface); border-top: 1px solid var(--line); }
.hs-footer strong { color: var(--ink); font-weight: 600; }

/* ---------- Responsif ---------- */
@media (max-width: 900px) {
    .hs-summary { grid-template-columns: 1fr; gap: 36px; }

    /* tabel menjadi daftar kartu: tidak ada lagi yang terpotong */
    .hs-table-wrap { background: transparent; border: 0; overflow: visible; }
    .hs-table, .hs-table tbody, .hs-table tfoot, .hs-table tr, .hs-table td { display: block; }
    .hs-table thead { display: none; }

    .hs-table tbody tr, .hs-table tfoot tr {
        display: grid; grid-template-columns: 1fr 1fr; gap: 6px 24px;
        background: var(--surface); border: 1px solid var(--line); border-radius: 8px;
        padding: 16px 18px; margin-bottom: 12px;
    }
    .hs-table td, .hs-table th { padding: 0 !important; border: 0 !important; }
    .hs-table td:first-child, .hs-table td:last-child { padding: 0 !important; }

    .hs-table td:nth-child(1) { order: 1; }
    .hs-table td.hs-action   { order: 2; text-align: right !important; }
    .hs-table td.hs-name     { order: 3; grid-column: 1 / -1; font-size: 16px; }
    .hs-table td.hs-date     { order: 4; grid-column: 1 / -1; margin-bottom: 8px; }
    .hs-table td.hs-date small { display: inline; margin-left: 6px; }

    .hs-table td[data-label] {
        order: 5; display: flex; justify-content: space-between; align-items: baseline; gap: 8px;
        padding: 6px 0 !important; border-top: 1px solid var(--line) !important;
    }
    .hs-table td[data-label]::before { content: attr(data-label); color: var(--muted); font-size: 13px; font-weight: 400; }
    .hs-table td.hs-cf-cell { order: 6; grid-column: 1 / -1; }
    .hs-table td.hs-cf-cell > div { text-align: right; }

    .hs-table tbody tr:hover { background: var(--surface); }
    .hs-table td.hs-heat { background: none; }

    .hs-table tfoot tr { background: var(--paper); }
    .hs-table tfoot td:first-child { order: 1; grid-column: 1 / -1; padding-bottom: 6px !important; }
    .hs-table tfoot td.hs-blank { display: none; }
}

@media (max-width: 600px) {
    .hs-open-list li { grid-template-columns: 48px 1fr auto; }
    .hs-open-date { grid-column: 2 / -1; font-size: 13px; }
    .hs-container { padding: 0 16px; }
    .hs-main { padding: 28px 0 40px; }
    .hs-dim { grid-template-columns: 1fr auto; grid-template-areas: "name value" "plot plot"; gap: 4px 12px; padding: 12px 0; }
    .hs-dim-name { grid-area: name; }
    .hs-dim-value { grid-area: value; }
    .hs-plot { grid-area: plot; }
    .hs-axis { grid-template-columns: 1fr; }
    .hs-axis > span { display: none; }
    .hs-tools, .hs-search { width: 100%; }
    .hs-search input[type="search"] { flex: 1; width: auto; }
    .hs-tools .bc-btn-primary { width: 100%; }
    .hs-table tbody tr, .hs-table tfoot tr { grid-template-columns: 1fr; }
    .hs-table td.hs-action { text-align: right !important; }
}
</style>

<div class="hs-wrapper">

    {{-- ===================== NAVBAR ===================== --}}
    <nav class="hs-nav" aria-label="Navigasi utama">
        <div class="hs-container hs-nav-inner">
            <a href="{{ route('home') }}" class="identity-brand">
                <span class="identity-brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20.8 5.6a5 5 0 0 0-7.1 0L12 7.3l-1.7-1.7a5 5 0 0 0-7.1 7.1L12 21l8.8-8.3a5 5 0 0 0 0-7.1z"/>
                    </svg>
                </span>
                BurnoutCare
            </a>
            <a href="{{ route('home') }}" class="hs-nav-link">Kembali ke beranda</a>
        </div>
    </nav>

    <main class="hs-main">
        <div class="hs-container">

            {{-- ===================== JUDUL ===================== --}}
            <header class="hs-heading">
                <h1>Riwayat responden</h1>
                <p>Daftar seluruh responden beserta rekap nilai CF untuk analisis penelitian.</p>
            </header>

            @if (session('error'))
                <div class="hs-alert" role="alert">{{ session('error') }}</div>
            @endif

            {{-- ===================== REKAP ===================== --}}
            @php
                $dimAvgs = collect($dimensions)
                    ->mapWithKeys(fn ($n, $id) => [$id => $summary['avgDims'][$id] ?? null])
                    ->filter(fn ($v) => $v !== null);
                $topDim = $dimAvgs->count() > 1 ? $dimensions[$dimAvgs->sortDesc()->keys()->first()] : null;
                $lowDim = $dimAvgs->count() > 1 ? $dimensions[$dimAvgs->sort()->keys()->first()] : null;
            @endphp

            <section class="hs-summary" aria-label="Rekap seluruh responden">

                <div class="hs-total-block">
                    <span class="hs-total-label">Rata-rata CF total</span>
                    <strong class="hs-total-value">{{ $pct($summary['avgTotal']) }}</strong>

                    <p class="hs-total-text">
                        Dihitung dari {{ $summary['count'] }} responden yang sudah menyelesaikan skrining,
                        dari target {{ $target }} responden.
                    </p>

                    <div class="hs-progress" role="img"
                        aria-label="{{ $summary['count'] }} dari {{ $target }} responden terkumpul">
                        <div class="hs-progress-fill" style="--w: {{ $progress }}%;"></div>
                    </div>

                    @if ($pending > 0)
                        <p class="hs-note">{{ $pending }} responden lain belum menyelesaikan skrining.</p>
                    @endif

                    @if ($summary['highest'] && $summary['lowest'])
                        <p class="hs-note">
                            Nilai tertinggi dimiliki <b>{{ $summary['highest']->code }}</b> ({{ $pct($summary['highest']->total) }}),
                            terendah <b>{{ $summary['lowest']->code }}</b> ({{ $pct($summary['lowest']->total) }}).
                        </p>
                    @endif
                </div>

                <div class="hs-dims-block">
                    <h2 class="hs-dims-title">Rata-rata per dimensi</h2>

                    <div class="hs-axis" aria-hidden="true">
                        <span></span>
                        <div class="hs-axis-scale"><span>0%</span><span>50%</span><span>100%</span></div>
                        <span></span>
                    </div>

                    <ul class="hs-dims">
                        @foreach ($dimensions as $id => $name)
                            <li class="hs-dim">
                                <span class="hs-dim-name">{{ $name }}</span>
                                <span class="hs-plot" aria-hidden="true">
                                    <span class="hs-plot-line" style="--w: {{ ($summary['avgDims'][$id] ?? 0) * 100 }}%;"></span>
                                    <span class="hs-plot-dot" style="--w: {{ ($summary['avgDims'][$id] ?? 0) * 100 }}%;"></span>
                                </span>
                                <span class="hs-dim-value">{{ $pct($summary['avgDims'][$id] ?? null) }}</span>
                            </li>
                        @endforeach
                    </ul>

                    @if ($topDim && $lowDim && $topDim !== $lowDim)
                        <p class="hs-insight">
                            Skor tertinggi ada pada <b>{{ $topDim }}</b>, sedangkan yang terendah pada <b>{{ $lowDim }}</b>.
                        </p>
                    @endif
                </div>
            </section>

            {{-- ===================== DAFTAR RESPONDEN ===================== --}}
            <section aria-labelledby="hs-list-title">
                <div class="hs-list-head">
                    <div>
                        <h2 id="hs-list-title">Daftar responden</h2>
                        <p>CF total = rata-rata berbobot keempat dimensi (bobot 0,25 per dimensi).</p>
                    </div>

                    <div class="hs-tools">
                        <form method="GET" action="{{ route('history.index') }}" class="hs-search" role="search">
                            <input type="search" name="q" value="{{ $search }}"
                                placeholder="Cari kode atau nama" aria-label="Cari responden">
                            <button type="submit" class="bc-btn bc-btn-ghost">Cari</button>
                        </form>

                        <a href="{{ route('history.export') }}" class="bc-btn bc-btn-primary">
                            Unduh rekap (CSV)
                        </a>
                    </div>
                </div>

                <div class="hs-table-wrap">
                    <table class="hs-table">
                        <thead>
                            <tr>
                                <th scope="col">Kode</th>
                                <th scope="col">Nama</th>
                                <th scope="col">Tanggal skrining</th>
                                @foreach ($dimensions as $id => $name)
                                    <th scope="col" class="hs-num">{{ $name }}</th>
                                @endforeach
                                <th scope="col" class="hs-num">CF total</th>
                                <th scope="col"><span class="hs-sr">Aksi</span></th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($done as $row)
                                @php $dt = \Carbon\Carbon::parse($row->date)->locale('id'); @endphp
                                <tr>
                                    <td><span class="hs-code">{{ $row->code }}</span></td>
                                    <td class="hs-name">{{ $row->name }}</td>
                                    <td class="hs-date">
                                        {{ $dt->translatedFormat('d M Y') }}
                                        <small>{{ $dt->translatedFormat('H:i') }}</small>
                                    </td>

                                    @foreach ($dimensions as $id => $name)
                                        @php $v = $row->dims[$id] ?? null; @endphp
                                        <td class="hs-num hs-heat" style="--v: {{ $v ?? 0 }};" data-label="{{ $name }}">{{ $pct($v) }}</td>
                                    @endforeach

                                    <td class="hs-num hs-cf-cell" data-label="CF total">
                                        <div>
                                            <span class="hs-cf">{{ $pct($row->total) }}</span>
                                            @if ($row->category)
                                                <span class="hs-cat hs-cat-{{ $row->category[1] }}">{{ $row->category[0] }}</span>
                                            @endif
                                        </div>
                                    </td>

                                    <td class="hs-action">
                                        <a href="{{ route('history.show', $row->id) }}"
                                           aria-label="Lihat detail responden {{ $row->code }}">Lihat</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ 5 + count($dimensions) }}" class="hs-empty">
                                        @if ($search !== '')
                                            @if ($open->isEmpty())
                                                Tidak ada responden yang cocok dengan “{{ $search }}”.
                                            @else
                                                Tidak ada responden yang sudah selesai dan cocok dengan “{{ $search }}”.
                                            @endif
                                        @else
                                            Belum ada responden yang menyelesaikan skrining.
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                        @if ($search === '' && $summary['count'] > 0)
                            <tfoot>
                                <tr>
                                    <td colspan="3">Rata-rata {{ $summary['count'] }} responden</td>
                                    @foreach ($dimensions as $id => $name)
                                        <td class="hs-num" data-label="{{ $name }}">{{ $pct($summary['avgDims'][$id] ?? null) }}</td>
                                    @endforeach
                                    <td class="hs-num" data-label="CF total">{{ $pct($summary['avgTotal']) }}</td>
                                    <td class="hs-blank"></td>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>

                @if ($open->isNotEmpty())
                    <details class="hs-open">
                        <summary>{{ $open->count() }} responden belum menyelesaikan skrining</summary>
                        <ul class="hs-open-list">
                            @foreach ($open as $row)
                                @php $dt = \Carbon\Carbon::parse($row->date)->locale('id'); @endphp
                                <li>
                                    <span class="hs-code">{{ $row->code }}</span>
                                    <span class="hs-open-name">{{ $row->name }}</span>
                                    <span class="hs-open-date">{{ $dt->translatedFormat('d M Y, H:i') }}</span>
                                    <a href="{{ route('history.show', $row->id) }}"
                                       aria-label="Lihat detail responden {{ $row->code }}">Lihat</a>
                                </li>
                            @endforeach
                        </ul>
                    </details>
                @endif
            </section>

            <p class="hs-footnote">
                Nilai CF merupakan nilai dukungan bukti dari bobot pakar dan jawaban responden, bukan diagnosis
                maupun ukuran tingkat keparahan klinis. Label Rendah, Sedang, dan Tinggi hanya pengelompokan
                tampilan (0–39%, 40–69%, 70–100%).
            </p>

        </div>
    </main>

    <footer class="hs-footer">
        <strong>BurnoutCare</strong> © {{ date('Y') }} · Sistem skrining awal burnout kerja
    </footer>
</div>

@endsection