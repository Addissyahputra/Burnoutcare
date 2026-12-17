@extends('layouts.app')

@section('title', 'Riwayat Skrining Saya - BurnoutCare')

@section('content')

@php
    $pct = fn ($v) => $v === null ? '–' : number_format($v * 100, 2, ',', '.') . '%';
    $items = collect($rows ?? []);
@endphp

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
.myh-wrapper {
    --ink: #1e2b1b;
    --ink-2: #4a5746;
    --muted: #727f6e;
    --line: #dce3d5;
    --sage: #e9efe2;
    --paper: #f5f6f1;
    --surface: #ffffff;
    --danger: #b3412f;
    --danger-bg: #fbeceb;
    --danger-line: #efc7c2;

    min-height: 100vh;
    display: flex;
    flex-direction: column;
    background: var(--paper);
    color: var(--ink);
    font-family: "Plus Jakarta Sans", system-ui, -apple-system, sans-serif;
    font-size: 15px;
    line-height: 1.55;
}
.myh-wrapper *, .myh-wrapper *::before, .myh-wrapper *::after { box-sizing: border-box; }
.myh-container { width: 100%; max-width: 960px; margin: 0 auto; padding: 0 24px; }

.myh-nav {
    position: sticky; top: 0; z-index: 20;
    background: rgba(255, 255, 255, 0.92);
    backdrop-filter: blur(10px);
    border-bottom: 1px solid var(--line);
}
.myh-nav-inner { display: flex; align-items: center; justify-content: space-between; height: 70px; }
.myh-brand {
    display: inline-flex; align-items: center; gap: 10px;
    font-family: "DM Serif Display", Georgia, serif; font-size: 22px; color: var(--ink); text-decoration: none;
}
.myh-brand-mark {
    display: grid; place-items: center; width: 34px; height: 34px;
    border-radius: 50%; background: var(--ink);
}
.myh-brand-mark svg { width: 17px; height: 17px; }
.myh-nav-link { color: var(--ink-2); font-size: 14px; font-weight: 500; text-decoration: none; }
.myh-nav-link:hover { color: var(--ink); }

.myh-main { flex: 1; padding: 40px 0 64px; }
.myh-head {
    display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 16px;
    margin-bottom: 24px;
}
.myh-head h1 {
    margin: 0 0 6px;
    font-family: "DM Serif Display", Georgia, serif;
    font-size: clamp(28px, 4vw, 36px); font-weight: 400; line-height: 1.15;
}
.myh-head p { margin: 0; color: var(--ink-2); max-width: 55ch; }

.myh-alert {
    margin-bottom: 20px; padding: 14px 18px; border-radius: 16px;
    background: var(--sage); color: var(--ink); border: 1px solid var(--line);
    font-size: 14px; font-weight: 500;
}

.myh-btn {
    display: inline-flex; align-items: center; justify-content: center;
    height: 40px; padding: 0 18px; border-radius: 999px;
    font: inherit; font-size: 13.5px; font-weight: 600;
    text-decoration: none; cursor: pointer; white-space: nowrap;
}
.myh-btn-primary { background: var(--ink); color: #fff; border: 1px solid var(--ink); }
.myh-btn-primary:hover { background: #2d4227; color: #fff; }
.myh-btn-ghost { background: var(--surface); color: var(--ink); border: 1px solid var(--line); }
.myh-btn-ghost:hover { border-color: var(--ink); }
.myh-btn-danger { background: var(--surface); color: var(--danger); border: 1px solid var(--danger-line); }
.myh-btn-danger:hover { background: var(--danger-bg); }

.myh-list { display: flex; flex-direction: column; gap: 14px; }
.myh-card {
    display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px;
    background: var(--surface); border: 1px solid var(--line); border-radius: 20px;
    padding: 20px 24px;
}
.myh-code {
    display: inline-block; padding: 3px 10px; border-radius: 999px;
    background: var(--sage); font-size: 12px; font-weight: 700; color: var(--ink);
    margin-bottom: 6px;
}
.myh-title { margin: 0 0 2px; font-size: 16.5px; font-weight: 700; }
.myh-meta { margin: 0; font-size: 13px; color: var(--muted); }
.myh-score {
    font-family: "DM Serif Display", Georgia, serif;
    font-size: 28px; line-height: 1; color: var(--ink);
}
.myh-actions { display: flex; align-items: center; gap: 8px; }

.myh-empty {
    background: var(--surface); border: 1px dashed var(--line); border-radius: 24px;
    padding: 48px 24px; text-align: center;
}
.myh-empty h2 { margin: 0 0 8px; font-family: "DM Serif Display", Georgia, serif; font-size: 24px; font-weight: 400; }
.myh-empty p { margin: 0 0 20px; color: var(--muted); }

.myh-note { margin-top: 24px; font-size: 12.5px; color: var(--muted); }

.myh-footer {
    padding: 24px; text-align: center; font-size: 13.5px; color: var(--muted);
    background: var(--surface); border-top: 1px solid var(--line);
}
.myh-footer strong { font-family: "DM Serif Display", Georgia, serif; font-size: 17px; color: var(--ink); font-weight: 400; }

@media (max-width: 600px) {
    .myh-container { padding: 0 16px; }
    .myh-card { flex-direction: column; align-items: flex-start; }
    .myh-actions { width: 100%; justify-content: flex-end; }
}
</style>

<div class="myh-wrapper">
    <nav class="myh-nav" aria-label="Navigasi utama">
        <div class="myh-container myh-nav-inner">
            <a href="{{ route('home') }}" class="myh-brand">
                <span class="myh-brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20.8 5.6a5 5 0 0 0-7.1 0L12 7.3l-1.7-1.7a5 5 0 0 0-7.1 7.1L12 21l8.8-8.3a5 5 0 0 0 0-7.1z"/>
                    </svg>
                </span>
                BurnoutCare
            </a>
            <a href="{{ route('home') }}" class="myh-nav-link">Kembali ke beranda</a>
        </div>
    </nav>

    <main class="myh-main">
        <div class="myh-container">

            <header class="myh-head">
                <div>
                    <h1>Riwayat skrining saya</h1>
                    <p>Hasil skrining yang tersimpan di perangkat ini. Anda dapat menghapusnya kapan saja.</p>
                </div>

                @if ($items->isNotEmpty())
                    <form action="{{ route('history.clear') }}" method="POST"
                        onsubmit="return confirm('Hapus semua riwayat skrining dari perangkat ini? Data penelitian tetap aman.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="myh-btn myh-btn-danger">Hapus semua</button>
                    </form>
                @endif
            </header>

            @if (session('success'))
                <div class="myh-alert" role="status">{{ session('success') }}</div>
            @endif

            @if ($items->isEmpty())
                <div class="myh-empty">
                    <h2>Belum ada riwayat tersimpan</h2>
                    <p>Mulai skrining burnout kerja untuk melihat hasil dan riwayat Anda di perangkat ini.</p>
                    <a href="{{ route('screening.identity') }}" class="myh-btn myh-btn-primary">Mulai skrining</a>
                </div>
            @else
                <div class="myh-list">
                    @foreach ($items as $row)
                        @php $dt = \Carbon\Carbon::parse($row->date)->locale('id'); @endphp
                        <article class="myh-card">
                            <div>
                                <span class="myh-code">{{ $row->code }}</span>
                                <h2 class="myh-title">{{ $row->name }}</h2>
                                <p class="myh-meta">{{ $dt->translatedFormat('d F Y, H:i') }}</p>
                            </div>

                            <div class="myh-score">
                                {{ $row->total !== null ? $pct($row->total) : 'Belum selesai' }}
                            </div>

                            <div class="myh-actions">
                                <a href="{{ route('history.show', $row->id) }}" class="myh-btn myh-btn-ghost">Lihat</a>

                                <form action="{{ route('history.destroy', $row->id) }}" method="POST"
                                    onsubmit="return confirm('Hapus riwayat {{ $row->code }} dari perangkat ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="myh-btn myh-btn-danger">Hapus</button>
                                </form>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif

            <p class="myh-note">
                Catatan: Tombol <strong>Hapus</strong> hanya menghapus daftar riwayat dari cookie browser di perangkat ini.
                Data anonim untuk keperluan penelitian tetap tersimpan aman di server.
            </p>

        </div>
    </main>

    <footer class="myh-footer">
        <strong>BurnoutCare</strong> © {{ date('Y') }} · Sistem skrining awal burnout kerja
    </footer>
</div>

@endsection