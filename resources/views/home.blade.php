@extends('layouts.app')

@section('title', 'Beranda - BurnoutCare')

@section('content')

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
/* =========================================================
   BurnoutCare – Beranda (Gaya Everbe)
   Seluruh class menggunakan awalan "hm-"
   ========================================================= */

html, body {
    width: 100%;
    margin: 0;
    overflow-x: hidden;
    background: #ffffff;
}

.hm-home {
    --ink: #1e2b1b;
    --ink-2: #4a5746;
    --muted: #727f6e;
    --line: #dce3d5;
    --sage: #e9efe2;
    --sage-deep: #d5e0c9;
    --paper: #f5f6f1;
    --surface: #ffffff;

    --font-display: "DM Serif Display", Georgia, serif;
    --font-body: "Plus Jakarta Sans", system-ui, -apple-system, sans-serif;

    display: flex;
    flex-direction: column;
    min-height: 100vh;
    background: var(--surface);
    color: var(--ink);
    font-family: var(--font-body);
    font-size: 15px;
    line-height: 1.65;
    -webkit-font-smoothing: antialiased;
}

.hm-home *, .hm-home *::before, .hm-home *::after { box-sizing: border-box; }
.hm-home :where(h1, h2, h3, p, ul, ol) { margin: 0; padding: 0; }
.hm-home :where(ul, ol) { list-style: none; }
.hm-home a { color: inherit; }

.hm-container {
    width: calc(100% - 48px);
    max-width: 1160px;
    margin: 0 auto;
}

/* ---------- Tombol Pill Everbe ---------- */
.hm-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    height: 44px;
    padding: 0 24px;
    border: 1px solid transparent;
    border-radius: 999px;
    font: inherit;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    white-space: nowrap;
    transition: background-color .18s, border-color .18s, transform .18s;
}
.hm-btn svg { width: 16px; height: 16px; flex: none; }
.hm-btn-primary {
    background: var(--ink);
    color: #fff !important;
}
.hm-btn-primary:hover {
    background: #2d4227;
    transform: translateY(-1px);
}
.hm-btn-ghost {
    background: var(--surface);
    color: var(--ink) !important;
    border-color: var(--line);
}
.hm-btn-ghost:hover {
    border-color: var(--ink);
}
.hm-btn-lg { height: 50px; padding: 0 28px; font-size: 15px; }

/* ---------- Navbar ---------- */
.hm-nav {
    position: sticky;
    top: 0;
    z-index: 30;
    width: 100%;
    background: rgba(255, 255, 255, 0.92);
    backdrop-filter: blur(10px);
    border-bottom: 1px solid transparent;
}
.hm-nav-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    height: 76px;
    gap: 24px;
}
.hm-brand {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    font-family: var(--font-display);
    font-size: 23px;
    text-decoration: none;
    color: var(--ink);
}
.hm-brand-mark {
    display: grid;
    place-items: center;
    width: 34px;
    height: 34px;
    border-radius: 50%;
    background: var(--ink);
}
.hm-brand-mark svg { width: 17px; height: 17px; }

.hm-menu { display: flex; align-items: center; gap: 36px; }
.hm-nav-links { display: flex; gap: 28px; }
.hm-nav-link {
    font-size: 14px;
    font-weight: 500;
    color: var(--ink-2);
    text-decoration: none;
    transition: color .15s;
}
.hm-nav-link:hover, .hm-nav-link.active { color: var(--ink); }
.hm-nav-actions { display: flex; gap: 10px; }
.hm-nav .hm-btn { height: 40px; padding: 0 18px; font-size: 13.5px; }

.hm-toggle {
    display: none;
    width: 42px; height: 42px;
    align-items: center; justify-content: center;
    background: var(--paper);
    border: 1px solid var(--line);
    border-radius: 50%;
    cursor: pointer;
}
.hm-toggle span, .hm-toggle span::before, .hm-toggle span::after {
    display: block; width: 16px; height: 2px; background: var(--ink); position: relative;
}
.hm-toggle span::before, .hm-toggle span::after { content: ""; position: absolute; left: 0; }
.hm-toggle span::before { top: -5px; }
.hm-toggle span::after { top: 5px; }

/* ---------- Hero Card Everbe ---------- */
.hm-hero {
    padding: 16px 0 48px;
}
.hm-hero-box {
    background: var(--sage);
    border-radius: 28px;
    padding: 72px 64px 56px;
    display: grid;
    grid-template-columns: 1.3fr 0.7fr;
    gap: 48px;
    align-items: center;
}
.hm-badge {
    display: inline-block;
    padding: 6px 14px;
    border-radius: 999px;
    background: #fff;
    color: var(--ink);
    font-size: 12px;
    font-weight: 600;
    letter-spacing: .04em;
    text-transform: uppercase;
    margin-bottom: 20px;
}
.hm-hero-title {
    font-family: var(--font-display);
    font-size: clamp(36px, 5vw, 54px);
    line-height: 1.08;
    font-weight: 400;
    color: var(--ink);
    text-wrap: balance;
}
.hm-hero-desc {
    max-width: 48ch;
    margin-top: 20px;
    font-size: 16px;
    color: var(--ink-2);
}
.hm-hero-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 32px;
}
.hm-hero-stats {
    display: grid;
    gap: 14px;
}
.hm-mini-stat {
    background: #fff;
    border-radius: 20px;
    padding: 20px 24px;
}
.hm-mini-stat strong {
    display: block;
    font-family: var(--font-display);
    font-size: 30px;
    font-weight: 400;
    line-height: 1.1;
    color: var(--ink);
}
.hm-mini-stat span {
    font-size: 13px;
    color: var(--muted);
}

/* Strip dimensi bawah hero (dengan informasi ringkas) */
.hm-strip {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    margin-top: 18px;
    background: var(--sage-deep);
    border-radius: 20px;
    padding: 18px 20px;
    gap: 12px;
}
.hm-strip li {
    display: flex;
}
.hm-strip-item {
    display: block;
    width: 100%;
    padding: 10px 14px;
    border-radius: 14px;
    text-decoration: none;
    text-align: left;
    transition: background-color .18s, transform .18s;
}
.hm-strip-item:hover {
    background: rgba(255, 255, 255, 0.55);
    transform: translateY(-1px);
}
.hm-strip-item strong {
    display: block;
    font-size: 14px;
    font-weight: 700;
    color: var(--ink);
    margin-bottom: 2px;
}
.hm-strip-item span {
    display: block;
    font-size: 12.5px;
    line-height: 1.45;
    color: var(--ink-2);
}

/* ---------- Seksi ---------- */
.hm-section {
    padding: 80px 0;
    scroll-margin-top: 76px;
}
.hm-section-paper { background: var(--paper); }

.hm-title {
    font-family: var(--font-display);
    font-size: clamp(28px, 3.6vw, 38px);
    line-height: 1.15;
    font-weight: 400;
    color: var(--ink);
}
.hm-lead {
    max-width: 50ch;
    margin-top: 12px;
    color: var(--ink-2);
}

.hm-split {
    display: grid;
    grid-template-columns: minmax(260px, 4.5fr) 7.5fr;
    gap: 36px 64px;
    align-items: start;
}

/* Tentang */
.hm-about { display: grid; gap: 16px; }
.hm-about li {
    background: var(--surface);
    border: 1px solid var(--line);
    border-radius: 20px;
    padding: 24px 28px;
}
.hm-about h3 {
    font-family: var(--font-display);
    font-size: 21px;
    font-weight: 400;
    margin-bottom: 6px;
}
.hm-about p { color: var(--ink-2); }

/* Cara kerja */
.hm-steps {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 20px;
    margin-top: 40px;
}
.hm-steps li {
    background: var(--paper);
    border-radius: 24px;
    padding: 32px 28px;
}
.hm-step-num {
    display: inline-grid;
    place-items: center;
    width: 38px; height: 38px;
    border-radius: 50%;
    background: var(--ink);
    color: #fff;
    font-size: 14px;
    font-weight: 700;
    margin-bottom: 20px;
}
.hm-steps h3 {
    font-family: var(--font-display);
    font-size: 22px;
    font-weight: 400;
    margin-bottom: 8px;
}
.hm-steps p { color: var(--ink-2); font-size: 14.5px; }

/* Dimensi */
.hm-dims {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    margin-top: 40px;
}
.hm-dim {
    background: var(--surface);
    border: 1px solid var(--line);
    border-radius: 24px;
    padding: 28px 32px;
}
.hm-dim h3 {
    font-family: var(--font-display);
    font-size: 23px;
    font-weight: 400;
}
.hm-dim small {
    display: inline-block;
    margin: 6px 0 12px;
    padding: 4px 12px;
    border-radius: 999px;
    background: var(--sage);
    font-size: 12px;
    font-weight: 600;
    color: var(--ink);
}
.hm-dim p { color: var(--ink-2); }

/* FAQ Everbe Style */
.hm-faq-wrap {
    background: var(--sage);
    border-radius: 28px;
    padding: 56px;
}
.hm-faq { display: grid; gap: 12px; }
.hm-faq details {
    background: var(--surface);
    border-radius: 18px;
    overflow: hidden;
    transition: background-color .2s;
}
.hm-faq details[open] {
    background: var(--surface);
}
.hm-faq summary {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    padding: 20px 24px;
    font-weight: 600;
    font-size: 15px;
    cursor: pointer;
    list-style: none;
}
.hm-faq summary::-webkit-details-marker { display: none; }
.hm-faq summary::after {
    content: "+";
    font-size: 20px;
    font-weight: 400;
    color: var(--ink);
}
.hm-faq details[open] summary::after { content: "−"; }
.hm-faq-body {
    padding: 0 24px 22px;
    color: var(--ink-2);
    font-size: 14.5px;
}

/* CTA */
.hm-cta-wrap { padding: 40px 0 80px; }
.hm-cta {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 24px 48px;
    padding: 48px 56px;
    background: var(--ink);
    color: #e4ebd9;
    border-radius: 28px;
}
.hm-cta h2 {
    font-family: var(--font-display);
    font-size: clamp(26px, 3vw, 34px);
    font-weight: 400;
    color: #fff;
}
.hm-cta p { max-width: 52ch; margin-top: 8px; }
.hm-cta small { display: block; margin-top: 10px; font-size: 13px; color: #a9b89e; }
.hm-cta .hm-btn-primary {
    background: #fff;
    color: var(--ink) !important;
}
.hm-cta .hm-btn-primary:hover {
    background: var(--sage);
}

/* Footer */
.hm-footer {
    margin-top: auto;
    padding: 28px 0;
    border-top: 1px solid var(--line);
    text-align: center;
    font-size: 13.5px;
    color: var(--muted);
}
.hm-footer strong {
    font-family: var(--font-display);
    font-size: 17px;
    color: var(--ink);
    font-weight: 400;
}

/* Responsif */
@media (max-width: 980px) {
    .hm-hero-box { grid-template-columns: 1fr; padding: 48px 36px; }
    .hm-strip { grid-template-columns: repeat(2, 1fr); }
    .hm-toggle { display: inline-flex; }
    .hm-menu {
        display: none;
        position: absolute;
        top: 76px; left: 0; right: 0;
        flex-direction: column; align-items: stretch; gap: 14px;
        padding: 16px 24px 24px;
        background: var(--surface);
        border-bottom: 1px solid var(--line);
    }
    .hm-nav.is-open .hm-menu { display: flex; }
    .hm-nav-links { flex-direction: column; gap: 12px; }
    .hm-faq-wrap { padding: 36px 24px; }
}
@media (max-width: 800px) {
    .hm-split, .hm-steps, .hm-dims { grid-template-columns: 1fr; }
    .hm-cta { padding: 36px 28px; }
}
@media (max-width: 600px) {
    .hm-container { width: calc(100% - 32px); }
    .hm-hero-box { padding: 36px 24px; border-radius: 22px; }
    .hm-strip { grid-template-columns: 1fr; }
    .hm-hero-actions .hm-btn, .hm-cta .hm-btn { width: 100%; }
}
</style>

<div class="hm-home">

    {{-- NAVBAR --}}
    <nav class="hm-nav" id="hmNav" aria-label="Navigasi utama">
        <div class="hm-container hm-nav-inner">
            <a class="hm-brand" href="/">
                <span class="hm-brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.1"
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

    {{-- HERO --}}
    <header class="hm-hero" id="beranda">
        <div class="hm-container">
            <div class="hm-hero-box">
                <div>
                    <span class="hm-badge">Skrining Awal Burnout Kerja</span>
                    <h1 class="hm-hero-title">Kenali kelelahan kerja sebelum menjadi burnout.</h1>
                    <p class="hm-hero-desc">
                        Skrining awal untuk melihat indikasi burnout kerja pada empat dimensi,
                        dihitung dengan metode Certainty Factor. Cukup jawab beberapa pertanyaan
                        tentang kondisimu belakangan ini.
                    </p>
                    <div class="hm-hero-actions">
                        <a href="{{ route('screening.identity') }}" class="hm-btn hm-btn-primary hm-btn-lg">
                            Mulai skrining
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14M13 6l6 6-6 6"/>
                            </svg>
                        </a>
                        <a href="#cara-kerja" class="hm-btn hm-btn-ghost hm-btn-lg">Lihat cara kerjanya</a>
                    </div>
                </div>

                <div class="hm-hero-stats">
                    <div class="hm-mini-stat">
                        <strong>4</strong>
                        <span>Dimensi inti BAT yang diperiksa</span>
                    </div>
                    <div class="hm-mini-stat">
                        <strong>CF</strong>
                        <span>Perhitungan metode Certainty Factor</span>
                    </div>
                    <div class="hm-mini-stat">
                        <strong>3 Langkah</strong>
                        <span>Cepat, tenang, dan langsung keluar hasil</span>
                    </div>
                </div>
            </div>

            <ul class="hm-strip">
                <li>
                    <a class="hm-strip-item" href="#dimensi">
                        <strong>Exhaustion</strong>
                        <span>Kelelahan fisik &amp; mental akibat kerja.</span>
                    </a>
                </li>
                <li>
                    <a class="hm-strip-item" href="#dimensi">
                        <strong>Mental Distance</strong>
                        <span>Menjaga jarak &amp; berkurangnya minat kerja.</span>
                    </a>
                </li>
                <li>
                    <a class="hm-strip-item" href="#dimensi">
                        <strong>Cognitive Impairment</strong>
                        <span>Sulit fokus, mengingat, &amp; memproses info.</span>
                    </a>
                </li>
                <li>
                    <a class="hm-strip-item" href="#dimensi">
                        <strong>Emotional Impairment</strong>
                        <span>Sulit mengelola emosi saat bekerja.</span>
                    </a>
                </li>
            </ul>
        </div>
    </header>

    {{-- TENTANG --}}
    <section class="hm-section hm-section-paper" id="tentang">
        <div class="hm-container hm-split">
            <div>
                <h2 class="hm-title">Apa itu burnout kerja?</h2>
                <p class="hm-lead">
                    Burnout itu beda dengan capek biasa sehabis lembur. Ini terjadi ketika
                    tekanan pekerjaan menumpuk terlalu lama tanpa sempat benar-benar istirahat.
                    Lama-lama tenaga terasa habis, semangat kerja turun, pikiran sulit fokus,
                    dan emosi jadi lebih gampang terpancing.
                </p>
            </div>

            <ul class="hm-about">
                <li>
                    <h3>Skrining awal</h3>
                    <p>
                        Anggap saja ini cara cepat buat mengecek kondisi dirimu sebelum kelelahan
                        makin parah. Kamu cukup menjawab beberapa pertanyaan sesuai pengalaman kerja
                        belakangan ini, jadi tidak perlu menebak-nebak sendiri.
                    </p>
                </li>
                <li>
                    <h3>Metode Certainty Factor</h3>
                    <p>
                        Supaya hasilnya tidak asal keluar, setiap jawabanmu dihitung bersama bobot
                        penilaian dari pakar psikologi. Dari situ keluar tingkat keyakinan yang lebih
                        jelas dan terukur.
                    </p>
                </li>
                <li>
                    <h3>Hasil per dimensi</h3>
                    <p>
                        Burnout bisa terasa beda di tiap orang. Karena itu hasilnya dibagi ke empat
                        dimensi, bukan digabung jadi satu angka saja. Jadi kamu bisa langsung tahu
                        bagian mana yang sedang paling berat dan butuh perhatian duluan.
                    </p>
                </li>
            </ul>
        </div>
    </section>

    {{-- CARA KERJA --}}
    <section class="hm-section" id="cara-kerja">
        <div class="hm-container">
            <h2 class="hm-title">Tiga langkah sampai hasil</h2>
            <p class="hm-lead">Prosesnya singkat dan bisa kamu lakukan sendiri kapan saja.</p>

            <ol class="hm-steps">
                <li>
                    <span class="hm-step-num">1</span>
                    <h3>Isi identitas</h3>
                    <p>Masukkan data diri singkat sebagai awal skrining.</p>
                </li>
                <li>
                    <span class="hm-step-num">2</span>
                    <h3>Jawab pertanyaan</h3>
                    <p>Pilih jawaban yang paling sesuai dengan kondisi yang kamu alami belakangan ini.</p>
                </li>
                <li>
                    <span class="hm-step-num">3</span>
                    <h3>Lihat hasilnya</h3>
                    <p>Dapatkan nilai keyakinan untuk tiap dimensi beserta penjelasannya.</p>
                </li>
            </ol>
        </div>
    </section>

    {{-- DIMENSI --}}
    <section class="hm-section hm-section-paper" id="dimensi">
        <div class="hm-container">
            <h2 class="hm-title">Empat dimensi yang diperiksa</h2>
            <p class="hm-lead">
                Skrining mengacu pada empat dimensi inti Burnout Assessment Tool (BAT).
            </p>

            <ul class="hm-dims">
                <li class="hm-dim">
                    <h3>Exhaustion</h3>
                    <small>Kelelahan</small>
                    <p>Kelelahan energi fisik dan mental akibat pekerjaan.</p>
                </li>
                <li class="hm-dim">
                    <h3>Mental Distance</h3>
                    <small>Keterlibatan</small>
                    <p>Jarak mental dan berkurangnya keterlibatan terhadap pekerjaan.</p>
                </li>
                <li class="hm-dim">
                    <h3>Cognitive Impairment</h3>
                    <small>Fungsi kognitif</small>
                    <p>Kesulitan berkonsentrasi, mengingat, dan memproses informasi.</p>
                </li>
                <li class="hm-dim">
                    <h3>Emotional Impairment</h3>
                    <small>Fungsi emosional</small>
                    <p>Kesulitan mengelola emosi saat menghadapi tuntutan pekerjaan.</p>
                </li>
            </ul>
        </div>
    </section>

    {{-- FAQ --}}
    <section class="hm-section" id="faq">
        <div class="hm-container">
            <div class="hm-faq-wrap hm-split">
                <div>
                    <h2 class="hm-title">Pertanyaan yang sering muncul</h2>
                    <p class="hm-lead">Jawaban singkat seputar skrining dan perhitungan BurnoutCare.</p>
                </div>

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
        </div>
    </section>

    {{-- CTA --}}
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
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14M13 6l6 6-6 6"/>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    {{-- FOOTER --}}
    <footer class="hm-footer">
        <div class="hm-container">
            <p><strong>BurnoutCare</strong> © {{ date('Y') }} · Sistem skrining awal burnout kerja</p>
        </div>
    </footer>

</div>

<script>
(function () {
    var nav = document.getElementById('hmNav');
    var toggle = document.getElementById('hmToggle');
    var links = document.querySelectorAll('#hmNavLinks .hm-nav-link');

    if (!nav || !toggle) return;

    function setOpen(open) {
        nav.classList.toggle('is-open', open);
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    }

    toggle.addEventListener('click', function () {
        setOpen(!nav.classList.contains('is-open'));
    });

    links.forEach(function (link) {
        link.addEventListener('click', function () { setOpen(false); });
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') setOpen(false);
    });
})();
</script>

@endsection