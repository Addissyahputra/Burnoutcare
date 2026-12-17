@extends('layouts.app')

@section('title', 'Login Admin - BurnoutCare')

@section('content')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
.adm-wrap {
    --ink: #1e2b1b;
    --ink-2: #4a5746;
    --line: #dce3d5;
    --sage: #e9efe2;
    --paper: #f5f6f1;
    --surface: #ffffff;
    min-height: 100vh;
    display: grid;
    place-items: center;
    padding: 24px;
    background: var(--paper);
    font-family: "Plus Jakarta Sans", system-ui, sans-serif;
    color: var(--ink);
}
.adm-card {
    width: 100%;
    max-width: 420px;
    background: var(--surface);
    border: 1px solid var(--line);
    border-radius: 28px;
    padding: 40px 36px;
}
.adm-brand {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    font-family: "DM Serif Display", Georgia, serif;
    font-size: 22px;
    color: var(--ink);
    text-decoration: none;
    margin-bottom: 24px;
}
.adm-mark {
    display: grid;
    place-items: center;
    width: 34px;
    height: 34px;
    border-radius: 50%;
    background: var(--ink);
}
.adm-mark svg { width: 17px; height: 17px; }
.adm-card h1 {
    margin: 0 0 6px;
    font-family: "DM Serif Display", Georgia, serif;
    font-size: 28px;
    font-weight: 400;
}
.adm-sub { margin: 0 0 24px; font-size: 14px; color: var(--ink-2); }
.adm-err {
    margin-bottom: 16px;
    padding: 12px 14px;
    border-radius: 12px;
    background: #fbeceb;
    color: #8a2a1e;
    border: 1px solid #efc7c2;
    font-size: 13.5px;
}
.adm-field { margin-bottom: 16px; }
.adm-field label {
    display: block;
    font-size: 13.5px;
    font-weight: 600;
    margin-bottom: 6px;
}
.adm-field input {
    width: 100%;
    height: 44px;
    padding: 0 14px;
    border: 1px solid var(--line);
    border-radius: 12px;
    font: inherit;
    font-size: 14px;
    color: var(--ink);
}
.adm-field input:focus { outline: 2px solid var(--ink); outline-offset: 1px; }
.adm-btn {
    width: 100%;
    height: 46px;
    border: 0;
    border-radius: 999px;
    background: var(--ink);
    color: #fff;
    font: inherit;
    font-size: 14.5px;
    font-weight: 600;
    cursor: pointer;
    margin-top: 8px;
}
.adm-btn:hover { background: #2d4227; }
.adm-back {
    display: block;
    text-align: center;
    margin-top: 18px;
    font-size: 13.5px;
    color: var(--ink-2);
    text-decoration: none;
}
.adm-back:hover { color: var(--ink); }
</style>

<div class="adm-wrap">
    <div class="adm-card">
        <a href="{{ route('home') }}" class="adm-brand">
            <span class="adm-mark" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20.8 5.6a5 5 0 0 0-7.1 0L12 7.3l-1.7-1.7a5 5 0 0 0-7.1 7.1L12 21l8.8-8.3a5 5 0 0 0 0-7.1z"/>
                </svg>
            </span>
            BurnoutCare
        </a>

        <h1>Login Admin</h1>
        <p class="adm-sub">Masuk untuk melihat rekap seluruh responden dan mengunduh CSV.</p>

        @if ($errors->any())
            <div class="adm-err" role="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('admin.login.post') }}">
            @csrf
            <div class="adm-field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                    placeholder="admin@burnoutcare.test" required autofocus>
            </div>

            <div class="adm-field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                    placeholder="Masukkan password" required>
            </div>

            <button type="submit" class="adm-btn">Masuk</button>
        </form>

        <a href="{{ route('home') }}" class="adm-back">← Kembali ke beranda</a>
    </div>
</div>
@endsection