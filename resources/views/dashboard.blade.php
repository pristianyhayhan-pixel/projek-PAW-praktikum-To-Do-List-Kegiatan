@extends('layouts.app')

@section('title', 'Dashboard - Pink Creative Planner')

@section('content')
<div class="main-container">

    {{-- Notifikasi Sukses Cantik --}}
    @if(session('success'))
        <div class="alert-planner">
            <span style="font-size: 20px;">🎉</span>
            <div>
                <strong>Berhasil!</strong> {{ session('success') }}
            </div>
        </div>
    @endif

    {{-- 1. Hero / Welcome Banner Besar Bergradasi Pink --}}
    <div class="hero-planner">
        <div class="hero-sparkle hero-sparkle-1">✨</div>
        <div class="hero-sparkle hero-sparkle-2">🌸</div>
        <div class="hero-sparkle hero-sparkle-3">💖</div>
        <div class="hero-sparkle hero-sparkle-4">⭐</div>

        <div class="hero-content">
            <div class="hero-tag">
                <span>🎀</span>
                <span>CREATIVE DAILY PLANNER</span>
                <span>✨</span>
            </div>
            <h1 class="hero-title">Hello, Welcome Back, {{ Auth::user()->name }}! 🌸</h1>
            <p class="hero-desc">
                Saatnya mewujudkan hari yang produktif, ceria, dan penuh inspirasi. Catat setiap rencana kegiatanmu, tandai progresnya, dan rayakan setiap pencapaian! 💖
            </p>
            <div class="hero-actions">
                <a href="{{ route('kegiatan.create') }}" class="btn-hero">
                    <span>+ Tambah Kegiatan Baru</span>
                    <span>✨</span>
                </a>
            </div>
        </div>

        {{-- Ilustrasi Planner Notebook Aesthetic --}}
        <div class="hero-illustration">
            <div class="planner-sticker-book">
                <div class="sticker-pin">📌</div>
                <div class="sticker-flower">🌸</div>
                <div class="sticker-ribbon">🎀</div>
                <div class="sticker-star">⭐</div>
                <div class="notebook-rings">
                    <span></span><span></span><span></span><span></span>
                </div>
                <div class="notebook-content">
                    <div class="notebook-header">TODAY'S GOAL 📝</div>
                    <div class="notebook-line"><span class="check-icon">✓</span> Fokus & Semangat</div>
                    <div class="notebook-line"><span class="check-icon">✓</span> Selesaikan Tugas</div>
                    <div class="notebook-line"><span class="check-icon">★</span> Beri Waktu Istirahat</div>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. Kartu Statistik Berwarna-warni & Penuh Detail Visual --}}
    <div class="stats-row">
        {{-- Card 1: Total Kegiatan --}}
        <div class="stat-box stat-box-total">
            <div class="stat-decor-circle"></div>
            <div class="stat-decor-star">✨</div>
            <div class="stat-header">
                <span class="stat-badge">TOTAL KEGIATAN</span>
                <div class="stat-icon-circle">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path>
                        <rect x="8" y="2" width="8" height="4" rx="1" ry="1"></rect>
                    </svg>
                </div>
            </div>
            <div class="stat-number">{{ $totalKegiatan }}</div>
            <div class="stat-footer-text">📝 Seluruh rencana kegiatan tersimpan</div>
        </div>

        {{-- Card 2: Belum Selesai --}}
        <div class="stat-box stat-box-pending">
            <div class="stat-decor-circle"></div>
            <div class="stat-decor-star">⏳</div>
            <div class="stat-header">
                <span class="stat-badge">BELUM SELESAI</span>
                <div class="stat-icon-circle">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polyline points="12 6 12 12 16 14"></polyline>
                    </svg>
                </div>
            </div>
            <div class="stat-number">{{ $belumSelesai }}</div>
            <div class="stat-footer-text">🌸 Butuh perhatian & diselesaikan</div>
        </div>

        {{-- Card 3: Sudah Selesai --}}
        <div class="stat-box stat-box-completed">
            <div class="stat-decor-circle"></div>
            <div class="stat-decor-star">🎉</div>
            <div class="stat-header">
                <span class="stat-badge">SUDAH SELESAI</span>
                <div class="stat-icon-circle">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                        <polyline points="22 4 12 14.01 9 11.01"></polyline>
                    </svg>
                </div>
            </div>
            <div class="stat-number">{{ $sudahSelesai }}</div>
            <div class="stat-footer-text">💖 Hebat! Target berhasil dicapai</div>
        </div>
    </div>

    {{-- 3. Daftar Kegiatan Card --}}
    <div class="card-planner">
        <div class="card-planner-header">
            <div>
                <h2 class="card-planner-title">
                    <span>🎀</span>
                    <span>Daftar Kegiatan Harian</span>
                    <span class="planner-tag-pill">Sorted by Date</span>
                </h2>
                <p style="font-size: 13px; color: var(--text-muted); margin-top: 3px;">
                    Pantau targetmu, klik status untuk menandai selesai/belum selesai!
                </p>
            </div>
            <div>
                <a href="{{ route('kegiatan.create') }}" class="btn-planner-primary">
                    <span>+ Tambah Baru</span>
                    <span>🌸</span>
                </a>
            </div>
        </div>

        {{-- Filter Tanggal Kreatif --}}
        <div class="filter-planner-box">
            <form action="{{ route('dashboard') }}" method="GET" class="filter-planner-form">
                <div class="filter-planner-inputs">
                    <div class="filter-icon-tag">
                        <span>📅</span>
                        <span>Cari Tanggal:</span>
                    </div>
                    <input 
                        type="date" 
                        id="tanggal" 
                        name="tanggal" 
                        class="filter-date-input" 
                        value="{{ request('tanggal', $tanggal) }}"
                    >
                    <button type="submit" class="btn-filter-action">
                        <span>Filter</span>
                        <span>✨</span>
                    </button>
                    <a href="{{ route('dashboard') }}" class="btn-filter-reset" title="Hapus filter">
                        <span>Reset</span>
                        <span>🔄</span>
                    </a>
                </div>
            </form>

            @if(!empty($tanggal))
                <div class="active-filter-badge">
                    <span>🌸 Memfilter Tanggal: <strong>{{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}</strong></span>
                </div>
            @endif
        </div>

        {{-- Tabel Kegiatan Kreatif / Empty State --}}
        @if($kegiatan->isEmpty())
            <div class="empty-planner-state">
                <div class="empty-planner-art">
                    <div class="empty-art-circle">
                        <span style="font-size: 42px;">🌷</span>
                    </div>
                    <div class="floating-sparkle s1">✨</div>
                    <div class="floating-sparkle s2">🎀</div>
                </div>
                @if(!empty($tanggal))
                    <h3 style="font-family: var(--font-display); font-size: 18px; color: var(--pink-deep); margin-bottom: 6px;">
                        Tidak Ada Agenda di Tanggal Ini
                    </h3>
                    <p style="color: var(--text-muted); font-size: 14px; margin-bottom: 18px;">
                        Belum ada kegiatan yang dijadwalkan pada tanggal <strong>{{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}</strong>.
                    </p>
                    <div style="display: flex; gap: 10px; justify-content: center; flex-wrap: wrap;">
                        <a href="{{ route('dashboard') }}" class="btn-planner-secondary">Tampilkan Semua Kegiatan 🌸</a>
                        <a href="{{ route('kegiatan.create') }}" class="btn-planner-primary">+ Tambah di Tanggal Ini ✨</a>
                    </div>
                @else
                    <h3 style="font-family: var(--font-display); font-size: 19px; color: var(--pink-deep); margin-bottom: 6px;">
                        Planner Masih Kosong! 🌸
                    </h3>
                    <p style="color: var(--text-muted); font-size: 14px; margin-bottom: 18px;">
                        Yuk, mulai harimu dengan mencatat agenda kegiatan pertamamu sekarang!
                    </p>
                    <a href="{{ route('kegiatan.create') }}" class="btn-planner-primary">+ Catat Kegiatan Pertama 🎀</a>
                @endif
            </div>
        @else
            <div class="table-planner-wrapper">
                <table class="table-planner">
                    <thead>
                        <tr>
                            <th style="width: 50px; text-align: center;">NO</th>
                            <th>NAMA KEGIATAN</th>
                            <th>DESKRIPSI</th>
                            <th style="width: 175px;">TANGGAL PELAKSANAAN</th>
                            <th style="width: 165px; text-align: center;">STATUS</th>
                            <th style="width: 160px; text-align: center;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kegiatan as $index => $item)
                            @php
                                $isCompleted = in_array(strtolower($item->status), ['selesai', 'sudah selesai']);
                            @endphp
                            <tr class="{{ $isCompleted ? 'row-completed' : '' }}">
                                <td style="text-align: center;">
                                    <span class="number-bubble">{{ $index + 1 }}</span>
                                </td>
                                <td>
                                    <div class="activity-title {{ $isCompleted ? 'text-strikethrough' : '' }}">
                                        {{ $item->nama_kegiatan }}
                                    </div>
                                </td>
                                <td>
                                    @if($item->deskripsi)
                                        <div class="activity-desc">{{ $item->deskripsi }}</div>
                                    @else
                                        <span class="activity-empty-dash">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="activity-date-pill">
                                        <span>📅</span>
                                        <span>{{ \Carbon\Carbon::parse($item->tanggal_pelaksanaan)->translatedFormat('d M Y') }}</span>
                                    </div>
                                </td>
                                <td style="text-align: center;">
                                    <form action="{{ route('kegiatan.status', $item->id) }}" method="POST" style="margin: 0; display: inline;">
                                        @csrf
                                        @method('PATCH')
                                        @if($isCompleted)
                                            <button type="submit" class="status-btn-cute status-btn-done" title="Klik untuk ubah menjadi Belum Selesai">
                                                <span>🌸 Selesai</span>
                                                <span class="btn-sparkle-dot">✓</span>
                                            </button>
                                        @else
                                            <button type="submit" class="status-btn-cute status-btn-todo" title="Klik untuk ubah menjadi Selesai">
                                                <span>⏳ Belum Selesai</span>
                                                <span class="btn-sparkle-dot">○</span>
                                            </button>
                                        @endif
                                    </form>
                                </td>
                                <td style="text-align: center;">
                                    <div class="action-btn-group">
                                        <a href="{{ route('kegiatan.edit', $item->id) }}" class="btn-cute-action btn-cute-edit" title="Edit kegiatan">
                                            <span>✏️</span>
                                            <span>Edit</span>
                                        </a>

                                        <form action="{{ route('kegiatan.destroy', $item->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kegiatan ini? 🌸');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-cute-action btn-cute-delete" title="Hapus kegiatan">
                                                <span>🗑️</span>
                                                <span>Hapus</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

</div>

<style>
    /* Styling Spesifik Dashboard Pink Creative Planner */
    .hero-planner {
        background: linear-gradient(135deg, #ff758c 0%, #ff7eb3 40%, #fd79a8 70%, #ff9f43 100%);
        border-radius: 26px;
        padding: 38px 40px;
        color: #ffffff;
        position: relative;
        overflow: hidden;
        margin-bottom: 28px;
        box-shadow: 0 15px 35px rgba(255, 117, 140, 0.35);
        display: flex;
        justify-content: space-between;
        align-items: center;
        border: 3px solid rgba(255, 255, 255, 0.4);
    }

    .hero-sparkle {
        position: absolute;
        pointer-events: none;
        user-select: none;
        animation: floatSparkle 3s ease-in-out infinite alternate;
    }
    .hero-sparkle-1 { top: 16px; left: 30px; font-size: 20px; animation-delay: 0s; }
    .hero-sparkle-2 { bottom: 20px; left: 240px; font-size: 24px; animation-delay: 1s; }
    .hero-sparkle-3 { top: 22px; right: 280px; font-size: 18px; animation-delay: 1.5s; }
    .hero-sparkle-4 { bottom: 18px; right: 40px; font-size: 22px; animation-delay: 0.5s; }

    @keyframes floatSparkle {
        from { transform: translateY(0) rotate(0deg); opacity: 0.8; }
        to { transform: translateY(-8px) rotate(15deg); opacity: 1; }
    }

    .hero-content {
        max-width: 600px;
        z-index: 2;
    }

    .hero-tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(255, 255, 255, 0.25);
        backdrop-filter: blur(8px);
        padding: 5px 14px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        margin-bottom: 12px;
        border: 1px solid rgba(255, 255, 255, 0.4);
    }

    .hero-title {
        font-family: var(--font-display);
        font-size: 30px;
        font-weight: 800;
        line-height: 1.25;
        margin-bottom: 10px;
        text-shadow: 0 2px 6px rgba(184, 51, 90, 0.25);
    }

    .hero-desc {
        font-size: 14.5px;
        line-height: 1.6;
        opacity: 0.95;
        margin-bottom: 22px;
        color: #fff9fb;
    }

    .btn-hero {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #ffffff;
        color: #d8315b;
        padding: 12px 26px;
        border-radius: 999px;
        font-size: 14px;
        font-weight: 800;
        text-decoration: none;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        transition: all 0.25s ease;
    }
    .btn-hero:hover {
        transform: translateY(-3px) scale(1.03);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        background: #fff8fa;
        color: #b82247;
    }

    /* Dekorasi Ilustrasi Planner */
    .hero-illustration {
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .planner-sticker-book {
        width: 190px;
        background: #ffffff;
        border-radius: 16px;
        padding: 16px 14px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        position: relative;
        transform: rotate(4deg);
        border: 3px solid #ffccd8;
        transition: transform 0.3s ease;
    }
    .planner-sticker-book:hover {
        transform: rotate(0deg) scale(1.05);
    }

    .sticker-pin { position: absolute; top: -14px; left: 16px; font-size: 20px; z-index: 5; }
    .sticker-flower { position: absolute; top: -12px; right: -8px; font-size: 24px; z-index: 5; }
    .sticker-ribbon { position: absolute; bottom: -12px; left: -10px; font-size: 22px; z-index: 5; }
    .sticker-star { position: absolute; bottom: 8px; right: -10px; font-size: 18px; z-index: 5; }

    .notebook-rings {
        position: absolute;
        top: -6px;
        left: 36px;
        display: flex;
        gap: 12px;
    }
    .notebook-rings span {
        width: 8px;
        height: 12px;
        background: #ffe3eb;
        border: 2px solid #ff758c;
        border-radius: 4px;
    }

    .notebook-header {
        font-family: var(--font-display);
        font-size: 12px;
        font-weight: 800;
        color: #e84374;
        text-align: center;
        margin-bottom: 10px;
        padding-bottom: 6px;
        border-bottom: 1.5px dashed #ffdbe6;
        letter-spacing: 0.05em;
    }

    .notebook-line {
        font-size: 11px;
        font-weight: 700;
        color: #5a3d46;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .check-icon {
        color: #e84374;
        font-weight: 800;
        font-size: 12px;
    }

    /* Row Statistik yang Berwarna-warni */
    .stats-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 18px;
        margin-bottom: 28px;
    }

    .stat-box {
        border-radius: 22px;
        padding: 24px 26px;
        color: #ffffff;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(232, 67, 116, 0.15);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: 2px solid rgba(255, 255, 255, 0.4);
    }
    .stat-box:hover {
        transform: translateY(-4px) scale(1.02);
    }

    .stat-box-total {
        background: linear-gradient(135deg, #ff6b8b 0%, #ff8e53 100%);
    }
    .stat-box-pending {
        background: linear-gradient(135deg, #f368e0 0%, #ff9f43 100%);
    }
    .stat-box-completed {
        background: linear-gradient(135deg, #10ac84 0%, #00d2d3 100%);
    }

    .stat-decor-circle {
        position: absolute;
        width: 120px;
        height: 120px;
        background: rgba(255, 255, 255, 0.16);
        border-radius: 50%;
        bottom: -30px;
        right: -30px;
        pointer-events: none;
    }
    .stat-decor-star {
        position: absolute;
        top: 12px;
        right: 18px;
        font-size: 20px;
        opacity: 0.85;
    }

    .stat-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }

    .stat-badge {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        background: rgba(255, 255, 255, 0.24);
        padding: 4px 10px;
        border-radius: 999px;
        backdrop-filter: blur(4px);
    }

    .stat-icon-circle {
        width: 38px;
        height: 38px;
        background: rgba(255, 255, 255, 0.28);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .stat-number {
        font-family: var(--font-display);
        font-size: 36px;
        font-weight: 800;
        line-height: 1.1;
        margin-bottom: 6px;
        text-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    }

    .stat-footer-text {
        font-size: 12px;
        font-weight: 600;
        opacity: 0.92;
    }

    /* Tag Pill Header */
    .planner-tag-pill {
        font-size: 11px;
        background: #ffe3eb;
        color: #d8315b;
        padding: 3px 10px;
        border-radius: 999px;
        font-weight: 700;
        letter-spacing: 0.04em;
    }

    /* Filter Tanggal Toolbar */
    .filter-planner-box {
        background: #fff8fa;
        border: 2px dashed #fcc6d5;
        border-radius: 18px;
        padding: 14px 18px;
        margin-bottom: 22px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .filter-planner-inputs {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .filter-icon-tag {
        font-size: 13px;
        font-weight: 700;
        color: var(--pink-deep);
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .filter-date-input {
        padding: 8px 14px;
        border: 2px solid #ffd1df;
        border-radius: 12px;
        background: #ffffff;
        font-size: 13px;
        color: var(--text-main);
        font-weight: 600;
        outline: none;
        transition: all 0.2s;
    }
    .filter-date-input:focus {
        border-color: var(--pink-vibrant);
        box-shadow: 0 0 0 3px rgba(255, 94, 142, 0.2);
    }

    .btn-filter-action {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 16px;
        background: linear-gradient(135deg, #ff758c 0%, #ff7eb3 100%);
        border: none;
        border-radius: 12px;
        color: #ffffff;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 3px 10px rgba(255, 117, 140, 0.3);
        transition: all 0.2s;
    }
    .btn-filter-action:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 14px rgba(255, 117, 140, 0.4);
    }

    .btn-filter-reset {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 14px;
        background: #ffffff;
        border: 2px solid #fcc6d5;
        border-radius: 12px;
        color: var(--pink-deep);
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s;
    }
    .btn-filter-reset:hover {
        background: #fff0f5;
        border-color: #f78fb3;
    }

    .active-filter-badge {
        font-size: 13px;
        color: #d8315b;
        background: #ffe6ee;
        padding: 6px 14px;
        border-radius: 999px;
        border: 1px solid #ffccd8;
        font-weight: 600;
    }

    /* Tabel Planner yang Cantik */
    .table-planner-wrapper {
        width: 100%;
        overflow-x: auto;
        border-radius: 16px;
        border: 2px solid #ffdbe6;
        background: #ffffff;
        box-shadow: 0 4px 12px rgba(232, 67, 116, 0.04);
    }

    .table-planner {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }

    .table-planner th {
        background: linear-gradient(to right, #fff0f5, #ffeaf1);
        color: var(--pink-deep);
        font-family: var(--font-display);
        font-weight: 800;
        font-size: 12px;
        letter-spacing: 0.06em;
        padding: 15px 16px;
        border-bottom: 2px solid #ffdbe6;
        white-space: nowrap;
    }

    .table-planner td {
        padding: 16px;
        border-bottom: 1px solid #ffeef3;
        vertical-align: middle;
        transition: background 0.2s;
    }

    .table-planner tr:last-child td {
        border-bottom: none;
    }

    .table-planner tr:hover td {
        background: #fff8fb;
    }

    .table-planner tr.row-completed td {
        background: #fbfdfc;
    }

    .number-bubble {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 26px;
        height: 26px;
        background: #fff0f5;
        color: var(--pink-deep);
        border-radius: 8px;
        font-weight: 800;
        font-size: 12px;
        border: 1px solid #ffccd8;
    }

    .activity-title {
        font-weight: 700;
        color: var(--text-main);
        font-size: 14.5px;
    }
    .text-strikethrough {
        color: #92757d;
        text-decoration: line-through;
        text-decoration-color: #f78fb3;
        text-decoration-thickness: 2px;
    }

    .activity-desc {
        font-size: 13px;
        color: var(--text-muted);
        line-height: 1.45;
        max-width: 300px;
    }
    .activity-empty-dash {
        color: #d1b8bf;
        font-weight: 700;
    }

    .activity-date-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 11px;
        background: #fff2f6;
        border: 1.5px solid #fecad6;
        border-radius: 999px;
        font-size: 12.5px;
        font-weight: 700;
        color: var(--pink-deep);
        white-space: nowrap;
    }

    /* Tombol Status Interaktif Cantik */
    .status-btn-cute {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 14px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        border: 2px solid transparent;
        white-space: nowrap;
        text-decoration: none;
    }

    .status-btn-todo {
        background: linear-gradient(135deg, #fff2e6 0%, #ffe4cc 100%);
        color: #c46210;
        border-color: #fecba1;
        box-shadow: 0 3px 8px rgba(226, 120, 24, 0.15);
    }
    .status-btn-todo:hover {
        transform: translateY(-2px) scale(1.03);
        box-shadow: 0 5px 12px rgba(226, 120, 24, 0.25);
    }

    .status-btn-done {
        background: linear-gradient(135deg, #eafaf1 0%, #c9f5dc 100%);
        color: #1a7442;
        border-color: #a3ebc2;
        box-shadow: 0 3px 8px rgba(32, 175, 96, 0.15);
    }
    .status-btn-done:hover {
        transform: translateY(-2px) scale(1.03);
        box-shadow: 0 5px 12px rgba(32, 175, 96, 0.25);
    }

    .btn-sparkle-dot {
        font-size: 12px;
        font-weight: 900;
    }

    /* Action Buttons */
    .action-btn-group {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-cute-action {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 12px;
        font-size: 12px;
        font-weight: 700;
        border-radius: 10px;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.2s ease;
        border: 1.5px solid transparent;
    }

    .btn-cute-edit {
        background: #fff2f6;
        color: var(--pink-deep);
        border-color: #fed3df;
    }
    .btn-cute-edit:hover {
        background: #ffe3ec;
        border-color: #f87299;
        transform: translateY(-1px);
    }

    .btn-cute-delete {
        background: #fff4f4;
        color: #d63031;
        border-color: #ffccd0;
    }
    .btn-cute-delete:hover {
        background: #ffe2e2;
        border-color: #e84118;
        transform: translateY(-1px);
    }

    /* Empty State */
    .empty-planner-state {
        text-align: center;
        padding: 50px 20px;
    }

    .empty-planner-art {
        position: relative;
        display: inline-block;
        margin-bottom: 16px;
    }

    .empty-art-circle {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #ffe3eb 0%, #ffd0de 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 3px solid #ffffff;
        box-shadow: 0 6px 20px rgba(232, 67, 116, 0.15);
    }

    .floating-sparkle {
        position: absolute;
        animation: floatSparkle 2.5s ease-in-out infinite alternate;
    }
    .floating-sparkle.s1 { top: -6px; right: -8px; font-size: 20px; }
    .floating-sparkle.s2 { bottom: -4px; left: -8px; font-size: 20px; animation-delay: 1s; }

    @media (max-width: 768px) {
        .hero-planner {
            flex-direction: column;
            padding: 28px 22px;
            text-align: center;
            gap: 22px;
        }
        .hero-title {
            font-size: 24px;
        }
        .hero-desc {
            font-size: 13.5px;
        }
        .hero-actions {
            display: flex;
            justify-content: center;
        }
        .stats-row {
            grid-template-columns: 1fr;
        }
        .filter-planner-box {
            flex-direction: column;
            align-items: stretch;
        }
        .filter-planner-inputs {
            flex-direction: column;
            align-items: stretch;
        }
        .filter-date-input {
            width: 100%;
        }
    }
</style>
@endsection
