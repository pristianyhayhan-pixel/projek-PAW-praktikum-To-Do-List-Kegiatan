@extends('layouts.app')

@section('title', 'Edit Kegiatan - Pink Creative Planner')

@section('content')
<div class="main-container">
    <div class="form-page-wrapper">
        <div class="form-planner-card">
            {{-- Header Banner Pink Cantik --}}
            <div class="form-card-banner banner-edit">
                <div class="banner-decor-sparkle b-sp-1">✏️</div>
                <div class="banner-decor-sparkle b-sp-2">🌸</div>
                <div class="banner-decor-sparkle b-sp-3">💖</div>

                <div class="banner-content">
                    <div class="banner-tag">
                        <span>✏️ UPDATE SCHEDULE</span>
                    </div>
                    <h1 class="banner-title">Edit Agenda Kegiatan 🌸</h1>
                    <p class="banner-subtitle">Perbarui rencana, waktu pelaksanaan, atau status pencapaian kegiatanmu di sini.</p>
                </div>

                <a href="{{ route('dashboard') }}" class="btn-banner-back" title="Kembali ke Dashboard">
                    <span>&larr;</span>
                    <span>Kembali</span>
                </a>
            </div>

            {{-- Form Body --}}
            <div class="form-card-body">
                <form action="{{ route('kegiatan.update', $kegiatan->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="nama_kegiatan" class="form-label">
                            <span class="label-icon">📌</span>
                            <span>Nama Kegiatan</span>
                            <span class="required-star">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="nama_kegiatan" 
                            name="nama_kegiatan" 
                            class="form-input" 
                            value="{{ old('nama_kegiatan', $kegiatan->nama_kegiatan) }}" 
                            placeholder="Contoh: Belajar Laravel & Menyelesaikan Projek PAW" 
                            required 
                            autofocus
                        >
                        @error('nama_kegiatan')
                            <div class="error-badge">
                                <span>⚠️</span>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="deskripsi" class="form-label">
                            <span class="label-icon">💭</span>
                            <span>Deskripsi / Catatan Tambahan (Opsional)</span>
                        </label>
                        <textarea 
                            id="deskripsi" 
                            name="deskripsi" 
                            class="form-input" 
                            placeholder="Tuliskan detail, catatan persiapan, atau tujuan yang ingin dicapai..."
                        >{{ old('deskripsi', $kegiatan->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <div class="error-badge">
                                <span>⚠️</span>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="tanggal_pelaksanaan" class="form-label">
                            <span class="label-icon">📅</span>
                            <span>Tanggal Pelaksanaan</span>
                            <span class="required-star">*</span>
                        </label>
                        <input 
                            type="date" 
                            id="tanggal_pelaksanaan" 
                            name="tanggal_pelaksanaan" 
                            class="form-input" 
                            value="{{ old('tanggal_pelaksanaan', $kegiatan->tanggal_pelaksanaan) }}" 
                            required
                        >
                        @error('tanggal_pelaksanaan')
                            <div class="error-badge">
                                <span>⚠️</span>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="status" class="form-label">
                            <span class="label-icon">🏷️</span>
                            <span>Status Kegiatan</span>
                        </label>
                        <select id="status" name="status" class="form-input">
                            <option value="belum selesai" {{ old('status', $kegiatan->status) == 'belum selesai' ? 'selected' : '' }}>
                                ⏳ Belum Selesai
                            </option>
                            <option value="selesai" {{ in_array(old('status', $kegiatan->status), ['selesai', 'sudah selesai']) ? 'selected' : '' }}>
                                🌸 Selesai
                            </option>
                        </select>
                        @error('status')
                            <div class="error-badge">
                                <span>⚠️</span>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    {{-- Tombol Aksi --}}
                    <div class="form-actions-planner">
                        <button type="submit" class="btn-planner-primary" style="padding: 13px 28px; font-size: 15px;">
                            <span>Simpan Perubahan</span>
                            <span>💖</span>
                        </button>
                        <a href="{{ route('dashboard') }}" class="btn-planner-secondary" style="padding: 12px 24px;">
                            <span>Batal</span>
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .form-page-wrapper {
        max-width: 640px;
        margin: 0 auto;
    }

    .form-planner-card {
        background: #ffffff;
        border-radius: 26px;
        border: 2px solid #ffdbe6;
        box-shadow: 0 15px 35px rgba(232, 67, 116, 0.12);
        overflow: hidden;
    }

    /* Header Banner Edit */
    .form-card-banner.banner-edit {
        background: linear-gradient(135deg, #f78fb3 0%, #ff758c 50%, #f368e0 100%);
        padding: 32px 32px 28px;
        color: #ffffff;
        position: relative;
        overflow: hidden;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
    }

    .banner-decor-sparkle {
        position: absolute;
        pointer-events: none;
        user-select: none;
        opacity: 0.85;
    }
    .b-sp-1 { top: 12px; right: 80px; font-size: 20px; }
    .b-sp-2 { bottom: 14px; right: 120px; font-size: 22px; }
    .b-sp-3 { top: 16px; left: 240px; font-size: 18px; }

    .banner-content {
        max-width: 440px;
        position: relative;
        z-index: 2;
    }

    .banner-tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(255, 255, 255, 0.25);
        border: 1px solid rgba(255, 255, 255, 0.4);
        padding: 4px 12px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.06em;
        margin-bottom: 8px;
        backdrop-filter: blur(4px);
    }

    .banner-title {
        font-family: var(--font-display);
        font-size: 24px;
        font-weight: 800;
        line-height: 1.25;
        margin-bottom: 6px;
        text-shadow: 0 2px 4px rgba(184, 51, 90, 0.2);
    }

    .banner-subtitle {
        font-size: 13px;
        opacity: 0.94;
        line-height: 1.5;
    }

    .btn-banner-back {
        background: rgba(255, 255, 255, 0.95);
        color: var(--pink-deep);
        padding: 7px 16px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        transition: all 0.2s ease;
        flex-shrink: 0;
        z-index: 2;
    }
    .btn-banner-back:hover {
        background: #ffffff;
        transform: translateY(-2px);
        box-shadow: 0 5px 14px rgba(0, 0, 0, 0.15);
    }

    /* Form Body */
    .form-card-body {
        padding: 34px 32px;
        background: #ffffff;
    }

    .label-icon {
        font-size: 15px;
    }
    .required-star {
        color: var(--pink-primary);
        font-size: 14px;
    }

    .form-actions-planner {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-top: 30px;
        padding-top: 22px;
        border-top: 2px dashed #ffe1eb;
    }

    @media (max-width: 600px) {
        .form-card-banner.banner-edit {
            flex-direction: column;
            padding: 24px 20px;
        }
        .form-card-body {
            padding: 24px 20px;
        }
        .form-actions-planner {
            flex-direction: column;
            align-items: stretch;
        }
        .form-actions-planner button,
        .form-actions-planner a {
            width: 100%;
        }
    }
</style>
@endsection
