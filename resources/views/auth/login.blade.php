@extends('layouts.app')

@section('title', 'Masuk - To-Do List Kegiatan')

@section('content')
<div class="auth-wrapper">
    {{-- Background Decorative SVG Elements --}}
    <div class="auth-bg-deco auth-bg-deco-left">
        <svg width="180" height="180" viewBox="0 0 160 160" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="80" cy="80" r="70" fill="rgba(254, 215, 226, 0.35)" />
            <path d="M40 120 C50 80, 80 50, 110 40" stroke="rgba(214, 88, 121, 0.2)" stroke-width="2" stroke-linecap="round"/>
            <path d="M60 85 C70 78, 80 82, 76 92 C65 95, 60 88, 60 85 Z" fill="rgba(214, 88, 121, 0.15)"/>
            <path d="M80 65 C90 58, 100 62, 96 72 C85 75, 80 68, 80 65 Z" fill="rgba(214, 88, 121, 0.15)"/>
        </svg>
    </div>

    <div class="auth-bg-deco auth-bg-deco-right">
        <svg width="160" height="160" viewBox="0 0 160 160" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="80" cy="80" r="60" fill="rgba(255, 230, 218, 0.4)" />
            <path d="M40 40 L43 50 L53 53 L43 56 L40 66 L37 56 L27 53 L37 50 Z" fill="rgba(214, 88, 121, 0.22)"/>
            <path d="M110 90 L112 97 L119 99 L112 101 L110 108 L108 101 L101 99 L108 97 Z" fill="rgba(224, 115, 65, 0.22)"/>
        </svg>
    </div>

    <div class="auth-card">
        {{-- Pita & Header Estetik --}}
        <div class="auth-header">
            <div class="auth-icon-badge">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="3"></circle>
                    <path d="M12 9C9 4 4 6 4 9c0 3 5 3 8 3"></path>
                    <path d="M12 9c3-5 8-3 8 0 0 3-5 3-8 3"></path>
                    <path d="M10 14c-1 3-3 6-5 6"></path>
                    <path d="M14 14c1 3 3 6 5 6"></path>
                </svg>
            </div>
            <h1 class="auth-title">Selamat Datang</h1>
            <p class="auth-desc">Masuk ke buku agenda kegiatanmu dan mulai harimu dengan produktif.</p>
        </div>

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="email" class="form-label">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                        <polyline points="22,6 12,13 2,6"></polyline>
                    </svg>
                    <span>Alamat Email</span>
                </label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    class="form-input" 
                    value="{{ old('email') }}" 
                    placeholder="nama@email.com" 
                    required 
                    autofocus
                >
                @error('email')
                    <div class="error-message">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                        <span>{{ $message }}</span>
                    </div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password" class="form-label">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg>
                    <span>Kata Sandi</span>
                </label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    class="form-input" 
                    placeholder="Masukkan password Anda" 
                    required
                >
                @error('password')
                    <div class="error-message">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                        <span>{{ $message }}</span>
                    </div>
                @enderror
            </div>

            <button type="submit" class="btn-primary btn-block">
                <span>Masuk ke Akun</span>
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                    <polyline points="12 5 19 12 12 19"></polyline>
                </svg>
            </button>
        </form>

        <div class="auth-footer">
            <span>Belum memiliki akun?</span>
            <a href="{{ route('register') }}">Daftar di sini</a>
        </div>
    </div>
</div>

<style>
    .auth-wrapper {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 18px;
        position: relative;
        overflow: hidden;
    }

    .auth-bg-deco {
        position: absolute;
        pointer-events: none;
        z-index: 0;
    }

    .auth-bg-deco-left {
        left: -20px;
        bottom: 10px;
    }

    .auth-bg-deco-right {
        right: -20px;
        top: 20px;
    }

    .auth-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(12px);
        border: 1.5px solid var(--border-soft);
        border-radius: var(--radius-lg);
        box-shadow: 0 16px 36px -6px rgba(214, 88, 121, 0.14), 0 6px 12px -3px rgba(0, 0, 0, 0.04);
        width: 100%;
        max-width: 420px;
        padding: 38px 32px;
        position: relative;
        z-index: 1;
    }

    .auth-header {
        text-align: center;
        margin-bottom: 26px;
    }

    .auth-icon-badge {
        width: 48px;
        height: 48px;
        background: linear-gradient(135deg, var(--blush-pastel) 0%, var(--rose-light) 100%);
        color: var(--rose-primary);
        border: 1.5px solid var(--rose-border);
        border-radius: var(--radius-md);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 14px;
        box-shadow: 0 4px 12px rgba(214, 88, 121, 0.15);
        transform: rotate(-3deg);
    }

    .auth-title {
        font-family: var(--font-serif);
        font-size: 24px;
        font-weight: 700;
        color: var(--rose-dark);
        letter-spacing: -0.01em;
        margin-bottom: 6px;
    }

    .auth-desc {
        font-size: 13.5px;
        color: var(--text-muted);
        line-height: 1.5;
    }

    .btn-block {
        width: 100%;
        margin-top: 10px;
        padding: 12px 20px;
        font-size: 14px;
    }

    .auth-footer {
        text-align: center;
        margin-top: 24px;
        padding-top: 20px;
        border-top: 1.5px dashed var(--border-subtle);
        font-size: 13px;
        color: var(--text-muted);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }

    .auth-footer a {
        color: var(--rose-primary);
        font-weight: 700;
        text-decoration: none;
        transition: color 0.15s ease;
    }

    .auth-footer a:hover {
        color: var(--rose-dark);
        text-decoration: underline;
    }
</style>
@endsection
