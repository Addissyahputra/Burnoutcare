@extends('layouts.app')

@section('title', 'Beranda - BurnoutCare')

@section('content')

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">

<style>
/* =========================================================
   BurnoutCare – Beranda
   Seluruh class menggunakan awalan "hm-" agar tidak bentrok
   dengan stylesheet halaman lainnya.
   ========================================================= */

html {
    width: 100%;
    min-width: 0;
    overflow-x: hidden;
    overscroll-behavior-x: none;
}

html,
body {
    touch-action: pan-y pinch-zoom;
}

body {
    width: 100%;
    min-width: 0;
    margin: 0;
    overflow-x: hidden;
    overscroll-behavior-x: none;
}

/* Reset khusus halaman beranda */
body:has(.hm-home) {
    display: block !important;
    position: static !important;
    width: 100% !important;
    max-width: none !important;
    min-width: 0 !important;
    min-height: 100vh !important;
    margin: 0 !important;
    padding: 0 !important;
    overflow-x: hidden !important;
}

body:has(.hm-home) > .hm-home {
    position: relative !important;
    inset: auto !important;
    display: flex !important;
    flex-direction: column !important;
    width: 100% !important;
    max-width: none !important;
    min-width: 0 !important;
    margin: 0 !important;
    padding: 0 !important;
    transform: none !important;
}

.hm-home {
    --ink: #17262e;
    --ink-2: #50626d;
    --muted: #82919b;
    --line: #d5dfe5;
    --paper: #f6f8f9;
    --surface: #ffffff;
    --soft: #f1f4f6;
    --brand: #2b7a8a;
    --brand-deep: #1f5f6c;

    position: relative;
    display: flex;
    flex-direction: column;
    width: 100% !important;
    max-width: 100% !important;
    min-width: 0;
    min-height: 100vh;
    min-height: 100dvh;
    margin: 0 auto !important;
    overflow-x: clip;
    overflow-wrap: break-word;

    background: var(--paper);
    color: var(--ink);
    font-family: "IBM Plex Sans", system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
    font-size: 15px;
    line-height: 1.6;
    -webkit-font-smoothing: antialiased;
}

.hm-home *,
.hm-home *::before,
.hm-home *::after {
    box-sizing: border-box;
}

.hm-home :where(h1, h2, h3, p, ul, ol) {
    margin: 0;
    padding: 0;
}

.hm-home :where(ul, ol) {
    list-style: none;
}

.hm-home a {
    color: inherit;
}

.hm-split > *,
.hm-steps > *,
.hm-dim > *,
.hm-footer-row > * {
    min-width: 0;
}

.hm-home > section,
.hm-home > header,
.hm-home > footer,
.hm-home > nav {
    display: block;
    width: 100%;
    min-width: 0;
}

.hm-container {
    display: block;
    position: relative;
    float: none !important;
    width: calc(100% - 48px) !important;
    max-width: 1120px !important;
    min-width: 0;
    margin: 0 auto !important;
    padding-left: 0;
    padding-right: 0;
    left: auto !important;
    right: auto !important;
    transform: none !important;
}

/* ---------- Tombol ---------- */
.hm-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    height: 40px;
    padding: 0 18px;
    border: 1px solid transparent;
    border-radius: 6px;
    font: inherit;
    font-size: 14px;
    font-weight: 500;
    line-height: 1;
    text-decoration: none;
    cursor: pointer;
    white-space: nowrap;
    box-shadow: none;
    transition: background-color .15s, border-color .15s, color .15s;
}

.hm-btn:focus-visible {
    outline: 2px solid var(--brand);
    outline-offset: 2px;
}

.hm-btn svg {
    width: 16px;
    height: 16px;
    flex: none;
}

.hm-btn-primary {
    background: var(--ink);
    color: #ffffff !important;
    border-color: var(--ink);
}

.hm-btn-primary:hover {
    background: #26404d;
}

.hm-btn-ghost {
    background: var(--surface);
    color: var(--ink) !important;
    border-color: var(--line);
}

.hm-btn-ghost:hover {
    border-color: var(--brand);
    color: var(--brand-deep) !important;
}

.hm-btn-lg {
    height: 46px;
    padding: 0 24px;
    font-size: 15px;
}

/* ---------- Navbar ---------- */
.hm-nav {
    position: sticky;
    top: 0;
    z-index: 30;
    width: 100%;
    background: var(--surface);
    border-bottom: 1px solid var(--line);
}

.hm-nav-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    height: 60px;
    gap: 24px;
}

.hm-brand {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    font-weight: 600;
    font-size: 16px;
    text-decoration: none;
}

.hm-brand-mark {
    display: grid;
    place-items: center;
    width: 32px;
    height: 32px;
    border-radius: 8px;
    background: var(--brand);
}

.hm-brand-mark svg {
    width: 17px;
    height: 17px;
}

.hm-menu {
    display: flex;
    align-items: center;
    gap: 32px;
}

.hm-nav-links {
    display: flex;
    gap: 24px;
}

.hm-nav-link {
    display: inline-block;
    padding: 6px 0;
    font-size: 14px;
    color: var(--ink-2);
    text-decoration: none;
    border-bottom: 2px solid transparent;
}

.hm-nav-link:hover {
    color: var(--ink);
}

.hm-nav-link.active {
    color: var(--brand-deep);
    font-weight: 500;
    border-bottom-color: var(--brand);
}

.hm-nav-actions {
    display: flex;
    gap: 8px;
}

.hm-nav .hm-btn {
    height: 36px;
    padding: 0 14px;
    font-size: 13.5px;
}

.hm-toggle {
    display: none;
    width: 40px;
    height: 40px;
    align-items: center;
    justify-content: center;
    background: var(--surface);
    border: 1px solid var(--line);
    border-radius: 6px;
    cursor: pointer;
}

.hm-toggle:focus-visible {
    outline: 2px solid var(--brand);
    outline-offset: 2px;
}

.hm-toggle span,
.hm-toggle span::before,
.hm-toggle span::after {
    display: block;
    width: 16px;
    height: 2px;
    background: var(--ink);
    border-radius: 2px;
    position: relative;
}

.hm-toggle span::before,
.hm-toggle span::after {
    content: "";
    position: absolute;
    left: 0;
}

.hm-toggle span::before {
    top: -5px;
}

.hm-toggle span::after {
    top: 5px;
}

/* ---------- Hero ---------- */
.hm-hero {
    padding: 88px 0 96px;
    background: #ffffff;
}

.hm-hero-title {
    max-width: 15em;
    font-size: clamp(32px, 5vw, 46px);
    line-height: 1.12;
    font-weight: 600;
    letter-spacing: -.02em;
    color: var(--ink);
    text-wrap: balance;
}

.hm-hero-desc {
    max-width: 54ch;
    margin-top: 20px !important;
    font-size: 17px;
    color: var(--ink-2);
}

.hm-hero-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 30px;
}

.hm-hero-note {
    max-width: 60ch;
    margin-top: 36px !important;
    font-size: 14px;
    color: var(--muted);
}

/* ---------- Seksi dan pemisah ---------- */
.hm-section {
    width: 100%;
    padding: 68px 0;
    border-top: 1px solid #d1dce2;
    scroll-margin-top: 60px;
}

.hm-title {
    font-size: clamp(22px, 3vw, 27px);
    line-height: 1.25;
    font-weight: 600;
    letter-spacing: -.01em;
    color: var(--ink);
    text-wrap: balance;
}

.hm-lead {
    max-width: 50ch;
    margin-top: 10px !important;
    color: var(--ink-2);
}

/* Pergantian latar antarbagian */
#tentang,
#dimensi {
    background: var(--soft);
}

#cara-kerja,
#faq {
    background: #ffffff;
}

/* ---------- Tentang ---------- */
.hm-split {
    display: grid;
    grid-template-columns: minmax(240px, 4fr) 7fr;
    gap: 32px 72px;
    align-items: start;
}

.hm-about li {
    padding: 20px 0;
    border-top: 1px solid #d5dfe5;
}

.hm-about li:first-child {
    padding-top: 0;
    border-top: 0;
}

.hm-about h3 {
    font-size: 16px;
    font-weight: 600;
    margin-bottom: 2px;
}

.hm-about p {
    max-width: 54ch;
    color: var(--ink-2);
}

/* ---------- Cara kerja ---------- */
.hm-steps {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 0 40px;
    margin-top: 36px;
}

.hm-steps li {
    padding-top: 18px;
    border-top: 1px solid #aebdc5;
}

.hm-steps h3 {
    font-size: 16px;
    font-weight: 600;
    margin-bottom: 4px;
}

.hm-steps h3 span {
    color: var(--brand-deep);
    margin-right: 4px;
    font-variant-numeric: tabular-nums;
}

.hm-steps p {
    color: var(--ink-2);
}

/* ---------- Dimensi ---------- */
.hm-dims {
    margin-top: 32px !important;
}

.hm-dim {
    display: grid;
    grid-template-columns: minmax(200px, 280px) minmax(0, 1fr);
    gap: 4px 32px;
    padding: 18px 0;
    border-top: 1px solid #d1dce2;
}

.hm-dim:last-child {
    border-bottom: 1px solid #d1dce2;
}

.hm-dim h3 {
    font-size: 16px;
    font-weight: 600;
}

.hm-dim small {
    display: block;
    font-size: 13px;
    color: var(--muted);
}

.hm-dim p {
    color: var(--ink-2);
}

/* ---------- FAQ ---------- */
.hm-faq {
    background: var(--surface);
    border: 1px solid #d1dce2;
    border-radius: 10px;
    overflow: hidden;
}

.hm-faq details + details {
    border-top: 1px solid #d5dfe5;
}

.hm-faq summary {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    padding: 18px 24px;
    font-weight: 500;
    line-height: 1.45;
    cursor: pointer;
    list-style: none;
    transition: background-color .15s, color .15s;
}

.hm-faq summary::-webkit-details-marker {
    display: none;
}

.hm-faq summary:hover {
    background: #f7f9fa;
    color: var(--brand-deep);
}

.hm-faq summary:focus-visible {
    outline: 2px solid var(--brand);
    outline-offset: -2px;
}

.hm-faq summary::after {
    content: "";
    flex: none;
    width: 8px;
    height: 8px;
    border-right: 2px solid var(--muted);
    border-bottom: 2px solid var(--muted);
    transform: translateY(-2px) rotate(45deg);
    transition: transform .2s;
}

.hm-faq details[open] summary::after {
    transform: translateY(2px) rotate(-135deg);
}

.hm-faq-body {
    max-width: 66ch;
    padding: 0 56px 22px 24px;
    color: var(--ink-2);
    line-height: 1.7;
}

/* ---------- Ajakan mulai ---------- */
.hm-cta-wrap {
    width: 100%;
    padding: 68px 0;
    background: var(--paper);
    border-top: 1px solid #d1dce2;
    scroll-margin-top: 60px;
}

.hm-cta {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 24px 48px;
    padding: 32px 36px;
    background: var(--surface);
    border: 1px solid var(--line);
    border-radius: 10px;
}

.hm-cta h2 {
    font-size: 22px;
    font-weight: 600;
    letter-spacing: -.01em;
}

.hm-cta p {
    max-width: 54ch;
    margin-top: 6px !important;
    color: var(--ink-2);
}

.hm-cta small {
    display: block;
    margin-top: 12px;
    font-size: 13px;
    color: var(--muted);
}

/* ---------- Footer ---------- */
.hm-footer {
    width: 100%;
    margin-top: auto;
    padding: 28px 0;
    background: #ffffff;
    border-top: 1px solid #d1dce2;
    font-size: 13px;
    color: var(--muted);
    text-align: center;
}

.hm-footer-copy {
    width: 100%;
    margin: 0 !important;
    text-align: center;
}

.hm-footer strong {
    color: var(--ink);
    font-weight: 600;
    font-size: 15px;
}

/* ---------- Responsif ---------- */
@media (max-width: 980px) {
    .hm-toggle {
        display: inline-flex;
    }

    .hm-menu {
        display: none;
        position: absolute;
        top: 60px;
        left: 0;
        right: 0;
        flex-direction: column;
        align-items: stretch;
        gap: 14px;
        padding: 8px 24px 20px;
        background: var(--surface);
        border-bottom: 1px solid var(--line);
    }

    .hm-nav.is-open .hm-menu {
        display: flex;
    }

    .hm-nav-links {
        flex-direction: column;
        gap: 0;
    }

    .hm-nav-link {
        display: block;
        padding: 13px 0;
        border-bottom: 1px solid var(--line);
    }

    .hm-nav-link.active {
        border-bottom-color: var(--line);
    }

    .hm-nav-actions .hm-btn {
        flex: 1;
        height: 42px;
    }
}

@media (max-width: 860px) {
    .hm-split {
        grid-template-columns: 1fr;
        gap: 28px;
    }

    .hm-steps {
        grid-template-columns: 1fr;
        gap: 24px;
    }

    .hm-dim {
        grid-template-columns: 1fr;
        gap: 6px;
    }
}

@media (max-width: 600px) {
    .hm-container {
        width: calc(100% - 32px) !important;
    }

    .hm-menu {
        padding: 8px 16px 20px;
    }

    .hm-hero {
        padding: 48px 0 56px;
    }

    .hm-hero-desc {
        font-size: 16px;
    }

    .hm-section {
        padding: 48px 0;
    }

    .hm-cta-wrap {
        padding: 48px 0;
    }

    .hm-cta {
        padding: 24px 20px;
    }

    .hm-hero-actions .hm-btn,
    .hm-cta .hm-btn {
        width: 100%;
    }

    .hm-faq summary {
        padding: 16px 18px;
    }

    .hm-faq-body {
        padding: 0 18px 20px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .hm-home * {
        transition: none !important;
    }
}
</style>

<div class="hm-home">

    {{-- ===================== NAVBAR ===================== --}}
    <nav class="hm-nav" id="hmNav" aria-label="Navigasi utama">
        <div class="hm-container hm-nav-inner">
            <a class="hm-brand" href="/">
                <span class="hm-brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20.8 5.6a5 5 0 0 0-7.1 0L12 7.3l-1.7-1.7a5 5 0 0 0-7.1 7.1L12 21l8.8-8.3a5 5 0 0 0 0-7.1z"/>
                    </svg>
                </span>
                BurnoutCare
            </a>

            <button class="hm-toggle" id="hmToggle" type="button"
                aria-controls="hmMenu" aria-expanded="false" aria-label="Buka menu">
                <span></span>
            </button>

            <div class="hm-menu" id="hmMenu">
                <ul class="hm-nav-links" id="hmNavLinks">
                    <li><a class="hm-nav-link" href="#beranda">Beranda</a></li>
                    <li><a class="hm-nav-link" href="#tentang">Tentang</a></li>
                    <li><a class="hm-nav-link" href="#cara-kerja">Cara kerja</a></li>
                    <li><a class="hm-nav-link" href="#dimensi">Dimensi</a></li>
                    <li><a class="hm-nav-link" href="#faq">FAQ</a></li>
                </ul>

                <div class="hm-nav-actions">
                    <a class="hm-btn hm-btn-ghost" href="{{ route('history.index') }}">Riwayat</a>
                    <a class="hm-btn hm-btn-primary" href="{{ route('screening.identity') }}">Mulai skrining</a>
                </div>
            </div>
        </div>
    </nav>

    {{-- ===================== HERO ===================== --}}
    <header class="hm-hero" id="beranda">
        <div class="hm-container">
            <h1 class="hm-hero-title">Kenali kelelahan kerja sebelum menjadi burnout.</h1>

            <p class="hm-hero-desc">
                Skrining awal untuk melihat indikasi burnout kerja pada empat dimensi,
                dihitung dengan metode Certainty Factor. Cukup jawab beberapa pertanyaan
                tentang kondisimu belakangan ini.
            </p>

            <div class="hm-hero-actions">
                <a href="{{ route('screening.identity') }}" class="hm-btn hm-btn-primary hm-btn-lg">
                    Mulai skrining
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14M13 6l6 6-6 6"/>
                    </svg>
                </a>
                <a href="#cara-kerja" class="hm-btn hm-btn-ghost hm-btn-lg">Lihat cara kerjanya</a>
            </div>

            <p class="hm-hero-note">
                Dimensi yang diperiksa: Exhaustion, Mental Distance, Cognitive Impairment,
                dan Emotional Impairment.
            </p>
        </div>
    </header>

    {{-- ===================== TENTANG ===================== --}}
    <section class="hm-section" id="tentang">
        <div class="hm-container hm-split">
            <div>
                <h2 class="hm-title">Apa itu burnout kerja?</h2>
                <p class="hm-lead">
                    Burnout kerja muncul dari tekanan pekerjaan yang berlangsung lama.
                    Dampaknya terasa pada energi, keterlibatan terhadap pekerjaan, serta
                    fungsi kognitif dan emosional seseorang.
                </p>
            </div>

            <ul class="hm-about">
                <li>
                    <h3>Skrining awal</h3>
                    <p>Mengenali indikasi burnout kerja dari jawabanmu terhadap sejumlah indikator.</p>
                </li>
                <li>
                    <h3>Metode Certainty Factor</h3>
                    <p>Menggabungkan bobot keyakinan pakar dengan jawabanmu untuk menghasilkan nilai keyakinan.</p>
                </li>
                <li>
                    <h3>Hasil per dimensi</h3>
                    <p>Menampilkan hasil pada empat dimensi burnout kerja, bukan sekadar satu skor.</p>
                </li>
            </ul>
        </div>
    </section>

    {{-- ===================== CARA KERJA ===================== --}}
    <section class="hm-section" id="cara-kerja">
        <div class="hm-container">
            <h2 class="hm-title">Tiga langkah sampai hasil</h2>
            <p class="hm-lead">Prosesnya singkat dan bisa kamu lakukan sendiri kapan saja.</p>

            <ol class="hm-steps">
                <li>
                    <h3><span>1.</span> Isi identitas</h3>
                    <p>Masukkan data diri singkat sebagai awal skrining.</p>
                </li>
                <li>
                    <h3><span>2.</span> Jawab pertanyaan</h3>
                    <p>Pilih jawaban yang paling sesuai dengan kondisi yang kamu alami belakangan ini.</p>
                </li>
                <li>
                    <h3><span>3.</span> Lihat hasilnya</h3>
                    <p>Dapatkan nilai keyakinan untuk tiap dimensi beserta penjelasannya.</p>
                </li>
            </ol>
        </div>
    </section>

    {{-- ===================== DIMENSI ===================== --}}
    <section class="hm-section" id="dimensi">
        <div class="hm-container">
            <h2 class="hm-title">Empat dimensi yang diperiksa</h2>
            <p class="hm-lead">
                Skrining mengacu pada empat dimensi inti Burnout Assessment Tool (BAT).
            </p>

            <ul class="hm-dims">
                <li class="hm-dim">
                    <div>
                        <h3>Exhaustion</h3>
                        <small>Kelelahan</small>
                    </div>
                    <p>Kelelahan energi fisik dan mental akibat pekerjaan.</p>
                </li>
                <li class="hm-dim">
                    <div>
                        <h3>Mental Distance</h3>
                        <small>Keterlibatan</small>
                    </div>
                    <p>Jarak mental dan berkurangnya keterlibatan terhadap pekerjaan.</p>
                </li>
                <li class="hm-dim">
                    <div>
                        <h3>Cognitive Impairment</h3>
                        <small>Fungsi kognitif</small>
                    </div>
                    <p>Kesulitan berkonsentrasi, mengingat, dan memproses informasi.</p>
                </li>
                <li class="hm-dim">
                    <div>
                        <h3>Emotional Impairment</h3>
                        <small>Fungsi emosional</small>
                    </div>
                    <p>Kesulitan mengelola emosi saat menghadapi tuntutan pekerjaan.</p>
                </li>
            </ul>
        </div>
    </section>

    {{-- ===================== FAQ ===================== --}}
    <section class="hm-section" id="faq">
        <div class="hm-container hm-split">
            <h2 class="hm-title">Pertanyaan yang sering muncul</h2>

            <div class="hm-faq">
                <details name="faq" open>
                    <summary>Apakah hasil skrining ini berarti diagnosis?</summary>
                    <p class="hm-faq-body">
                        Bukan. Hasil skrining hanya menunjukkan indikasi awal. Diagnosis hanya dapat
                        ditegakkan oleh psikolog atau tenaga kesehatan profesional.
                    </p>
                </details>

                <details name="faq">
                    <summary>Apa itu metode Certainty Factor?</summary>
                    <p class="hm-faq-body">
                        Certainty Factor adalah metode sistem pakar yang menghitung tingkat keyakinan
                        dengan menggabungkan bobot dari pakar dan jawaban pengguna. Nilainya dipakai
                        untuk menyusun hasil pada tiap dimensi.
                    </p>
                </details>

                <details name="faq">
                    <summary>Mengapa hasilnya dibagi menjadi empat dimensi?</summary>
                    <p class="hm-faq-body">
                        Burnout tidak selalu muncul dengan cara yang sama pada setiap orang. Dengan
                        melihat empat dimensi BAT, kamu bisa tahu bagian mana yang paling perlu
                        diperhatikan.
                    </p>
                </details>

                <details name="faq">
                    <summary>Apa yang sebaiknya saya lakukan jika hasilnya tinggi?</summary>
                    <p class="hm-faq-body">
                        Pertimbangkan berbicara dengan psikolog, konselor, atau tenaga kesehatan.
                        Jika kamu merasa sangat kewalahan, jangan menunggu lama untuk mencari bantuan.
                    </p>
                </details>
            </div>
        </div>
    </section>

    {{-- ===================== CTA ===================== --}}
    <section class="hm-cta-wrap" id="mulai">
        <div class="hm-container">
            <div class="hm-cta">
                <div>
                    <h2>Cek kondisimu sekarang</h2>
                    <p>Jawab pertanyaan sesuai dengan yang kamu alami belakangan ini. Tidak ada jawaban benar atau salah.</p>
                    <small>Hasil skrining bersifat awal dan tidak menggantikan pemeriksaan profesional.</small>
                </div>

                <a href="{{ route('screening.identity') }}" class="hm-btn hm-btn-primary hm-btn-lg">
                    Mulai skrining
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14M13 6l6 6-6 6"/>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    {{-- ===================== FOOTER ===================== --}}
    <footer class="hm-footer">
        <div class="hm-container">
            <p class="hm-footer-copy">
                <strong>BurnoutCare</strong> © {{ date('Y') }} · Sistem skrining awal burnout kerja
            </p>
        </div>
    </footer>

</div>

<script>
(function () {
    var nav = document.getElementById('hmNav');
    var toggle = document.getElementById('hmToggle');
    var links = document.querySelectorAll('#hmNavLinks .hm-nav-link');

    if (!nav || !toggle) {
        return;
    }

    // Buka/tutup menu pada layar kecil.
    function setOpen(open) {
        nav.classList.toggle('is-open', open);
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        toggle.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
    }

    toggle.addEventListener('click', function () {
        setOpen(!nav.classList.contains('is-open'));
    });

    links.forEach(function (link) {
        link.addEventListener('click', function () {
            setOpen(false);
        });
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            setOpen(false);
        }
    });

    // Tandai menu aktif sesuai bagian yang sedang terlihat.
    var map = {};

    links.forEach(function (link) {
        map[link.getAttribute('href').slice(1)] = link;
    });

    if ('IntersectionObserver' in window) {
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    links.forEach(function (link) {
                        link.classList.remove('active');
                    });

                    if (map[entry.target.id]) {
                        map[entry.target.id].classList.add('active');
                    }
                }
            });
        }, {
            rootMargin: '-40% 0px -55% 0px'
        });

        Object.keys(map).forEach(function (id) {
            var element = document.getElementById(id);

            if (element) {
                observer.observe(element);
            }
        });
    }
})();
</script>

@endsection
