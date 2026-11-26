@extends('layouts.app')

@section('title', 'Masuk - Pink Creative Planner')

@section('content')
<div class="auth-split-wrapper">
    <div class="auth-split-card">
        {{-- Sisi Kiri: Ilustrasi & Visual Pink Creative Planner --}}
        <div class="auth-visual-panel">
            <div class="visual-decor-orb v-orb-1"></div>
            <div class="visual-decor-orb v-orb-2"></div>

            <div class="visual-stickers">
                <span class="v-sticker st-1">🎀</span>
                <span class="v-sticker st-2">🌸</span>
                <span class="v-sticker st-3">✨</span>
                <span class="v-sticker st-4">⭐</span>
            </div>

            <div class="visual-content">
                <div class="visual-badge">
                    <span>💖 DAILY PRODUCTIVITY</span>
                </div>
                <h2 class="visual-title">Plan with Love, Achieve with Joy! 🌸</h2>
                <p class="visual-desc">
                    Wujudkan impianmu hari demi hari lewat to-do list manis yang teratur, rapi, dan menyenangkan.
                </p>

                <div class="visual-mini-planner">
                    <div class="mini-header">
                        <span>🎀 PLANNER HIGHLIGHTS</span>
                        <span>✨</span>
                    </div>
                    <div class="mini-item">
                        <span class="mini-check">🌸</span>
                        <span>Catat semua target & tugas harian</span>
                    </div>
                    <div class="mini-item">
                        <span class="mini-check">🌸</span>
                        <span>Filter kegiatan sesuai jadwal tanggal</span>
                    </div>
                    <div class="mini-item">
                        <span class="mini-check">🌸</span>
                        <span>Tandai selesai dengan sekali klik!</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Sisi Kanan: Form Login --}}
        <div class="auth-form-panel">
            <div class="auth-form-header">
                <div class="auth-brand-pill">
                    <span>🎀</span>
                    <span>WELCOME BACK</span>
                </div>
                <h1 class="auth-title">Masuk ke Akunmu 💖</h1>
                <p class="auth-subtitle">Masukkan email dan password untuk melanjutkan plannermu</p>
            </div>

            <form action="{{ route('login') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="email" class="form-label">
                        <span>💌</span>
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
                        <div class="error-badge">
                            <span>⚠️</span>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">
                        <span>🔒</span>
                        <span>Password</span>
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
                        <div class="error-badge">
                            <span>⚠️</span>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <button type="submit" class="btn-auth-submit">
                    <span>Masuk ke Planner</span>
                    <span>✨</span>
                </button>
            </form>

            <div class="auth-bottom-link">
                Belum memiliki akun? <a href="{{ route('register') }}">Daftar akun baru di sini 🌸</a>
            </div>
        </div>
    </div>
</div>

<style>
    /* Split Layout Auth */
    .auth-split-wrapper {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 16px;
        position: relative;
        z-index: 10;
    }

    .auth-split-card {
        background: #ffffff;
        border-radius: 28px;
        border: 2px solid #ffdbe6;
        box-shadow: 0 15px 40px rgba(232, 67, 116, 0.16);
        width: 100%;
        max-width: 900px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        overflow: hidden;
    }

    /* Panel Kiri Ilustrasi */
    .auth-visual-panel {
        background: linear-gradient(135deg, #ff758c 0%, #ff7eb3 50%, #f78fb3 100%);
        padding: 46px 38px;
        color: #ffffff;
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: center;
        overflow: hidden;
    }

    .visual-decor-orb {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.18);
        pointer-events: none;
    }
    .v-orb-1 { width: 220px; height: 220px; top: -60px; left: -60px; }
    .v-orb-2 { width: 180px; height: 180px; bottom: -40px; right: -40px; }

    .visual-stickers {
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        pointer-events: none;
    }
    .v-sticker {
        position: absolute;
        font-size: 26px;
        animation: floatSticker 3s ease-in-out infinite alternate;
    }
    .st-1 { top: 20px; right: 28px; animation-delay: 0s; }
    .st-2 { bottom: 30px; left: 24px; animation-delay: 1.2s; }
    .st-3 { top: 50%; right: 18px; animation-delay: 2s; }
    .st-4 { bottom: 120px; left: 16px; animation-delay: 0.7s; }

    @keyframes floatSticker {
        from { transform: translateY(0) rotate(-5deg); }
        to { transform: translateY(-10px) rotate(8deg); }
    }

    .visual-content {
        position: relative;
        z-index: 5;
    }

    .visual-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(255, 255, 255, 0.28);
        border: 1px solid rgba(255, 255, 255, 0.45);
        padding: 5px 14px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.08em;
        margin-bottom: 14px;
        backdrop-filter: blur(4px);
    }

    .visual-title {
        font-family: var(--font-display);
        font-size: 27px;
        font-weight: 800;
        line-height: 1.25;
        margin-bottom: 12px;
        text-shadow: 0 2px 6px rgba(184, 51, 90, 0.2);
    }

    .visual-desc {
        font-size: 13.5px;
        line-height: 1.6;
        opacity: 0.95;
        margin-bottom: 26px;
    }

    .visual-mini-planner {
        background: rgba(255, 255, 255, 0.92);
        border-radius: 18px;
        padding: 18px 20px;
        box-shadow: 0 8px 22px rgba(0, 0, 0, 0.12);
        border: 2px solid rgba(255, 255, 255, 0.8);
        color: var(--text-main);
    }

    .mini-header {
        font-family: var(--font-display);
        font-size: 12px;
        font-weight: 800;
        color: var(--pink-deep);
        margin-bottom: 10px;
        display: flex;
        justify-content: space-between;
        border-bottom: 1.5px dashed #ffdbe6;
        padding-bottom: 6px;
    }

    .mini-item {
        font-size: 12.5px;
        font-weight: 700;
        color: var(--text-body);
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .mini-item:last-child { margin-bottom: 0; }

    /* Panel Kanan Form */
    .auth-form-panel {
        padding: 44px 38px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        background: #ffffff;
    }

    .auth-form-header {
        margin-bottom: 24px;
    }

    .auth-brand-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #fff0f5;
        color: var(--pink-deep);
        border: 1.5px solid #fed3df;
        padding: 4px 12px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.05em;
        margin-bottom: 10px;
    }

    .auth-title {
        font-family: var(--font-display);
        font-size: 25px;
        font-weight: 800;
        color: var(--pink-deep);
        letter-spacing: -0.01em;
        margin-bottom: 6px;
    }

    .auth-subtitle {
        font-size: 13.5px;
        color: var(--text-muted);
    }

    .btn-auth-submit {
        width: 100%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 13px 20px;
        background: linear-gradient(135deg, #ff6584 0%, #ff8e53 100%);
        border: none;
        border-radius: 14px;
        color: #ffffff;
        font-size: 14.5px;
        font-weight: 800;
        cursor: pointer;
        box-shadow: 0 5px 18px rgba(255, 101, 132, 0.35);
        transition: all 0.25s ease;
        margin-top: 8px;
    }
    .btn-auth-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(255, 101, 132, 0.45);
        filter: brightness(1.04);
    }

    .auth-bottom-link {
        text-align: center;
        margin-top: 24px;
        padding-top: 20px;
        border-top: 1.5px dashed #ffe1eb;
        font-size: 13.5px;
        color: var(--text-muted);
    }
    .auth-bottom-link a {
        color: var(--pink-primary);
        font-weight: 700;
        text-decoration: none;
    }
    .auth-bottom-link a:hover {
        text-decoration: underline;
    }

    @media (max-width: 768px) {
        .auth-split-card {
            grid-template-columns: 1fr;
            border-radius: 20px;
        }
        .auth-visual-panel {
            padding: 30px 24px;
        }
        .auth-form-panel {
            padding: 32px 24px;
        }
    }
</style>
@endsection
