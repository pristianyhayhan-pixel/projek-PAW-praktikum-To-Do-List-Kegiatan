@extends('layouts.app')

@section('title', 'Edit Kegiatan - To-Do List Kegiatan')

@section('content')
<div class="main-container">
    <div class="form-container">
        <div class="card card-planner">
            {{-- Header Form Cantik dengan Nuansa Planner --}}
            <div class="planner-header">
                <div class="planner-header-left">
                    <div class="planner-icon-badge">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 20h9"></path>
                            <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="card-title">Edit Kegiatan</h1>
                        <p class="card-subtitle">Perbarui data atau status kegiatan yang kamu pilih.</p>
                    </div>
                </div>

                <a href="{{ route('dashboard') }}" class="btn-secondary btn-sm">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="19" y1="12" x2="5" y2="12"></line>
                        <polyline points="12 19 5 12 12 5"></polyline>
                    </svg>
                    <span>Kembali</span>
                </a>
            </div>

            <form action="{{ route('kegiatan.update', $kegiatan->id) }}" method="POST" class="planner-form">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="nama_kegiatan" class="form-label">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="9 11 12 14 22 4"></polyline>
                            <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                        </svg>
                        <span>Nama Kegiatan</span>
                        <span class="required-star">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="nama_kegiatan" 
                        name="nama_kegiatan" 
                        class="form-input" 
                        value="{{ old('nama_kegiatan', $kegiatan->nama_kegiatan) }}" 
                        placeholder="Contoh: Menyelesaikan Laporan Praktikum PAW" 
                        required 
                        autofocus
                    >
                    @error('nama_kegiatan')
                        <div class="error-message">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="deskripsi" class="form-label">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="21" y1="10" x2="3" y2="10"></line>
                            <line x1="21" y1="6" x2="3" y2="6"></line>
                            <line x1="21" y1="14" x2="3" y2="14"></line>
                            <line x1="21" y1="18" x2="3" y2="18"></line>
                        </svg>
                        <span>Deskripsi Kegiatan (Opsional)</span>
                    </label>
                    <textarea 
                        id="deskripsi" 
                        name="deskripsi" 
                        class="form-input" 
                        placeholder="Tuliskan catatan tambahan, rincian tempat, atau target pengerjaan..."
                    >{{ old('deskripsi', $kegiatan->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <div class="error-message">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="tanggal_pelaksanaan" class="form-label">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                            <line x1="16" y1="2" x2="16" y2="6"></line>
                            <line x1="8" y1="2" x2="8" y2="6"></line>
                            <line x1="3" y1="10" x2="21" y2="10"></line>
                        </svg>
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
                        <div class="error-message">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="status" class="form-label">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="9 11 12 14 22 4"></polyline>
                            <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                        </svg>
                        <span>Status Kegiatan</span>
                    </label>
                    <select id="status" name="status" class="form-input">
                        <option value="belum selesai" {{ old('status', $kegiatan->status) == 'belum selesai' ? 'selected' : '' }}>
                            Belum Selesai
                        </option>
                        <option value="selesai" {{ in_array(old('status', $kegiatan->status), ['selesai', 'sudah selesai']) ? 'selected' : '' }}>
                            Selesai
                        </option>
                    </select>
                    @error('status')
                        <div class="error-message">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-primary">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        <span>Perbarui Kegiatan</span>
                    </button>
                    <a href="{{ route('dashboard') }}" class="btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .form-container {
        max-width: 640px;
        margin: 0 auto;
    }

    .card-planner {
        border-top: 5px solid var(--rose-primary);
        box-shadow: var(--shadow-card);
        padding: 32px 34px;
    }

    .planner-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding-bottom: 20px;
        margin-bottom: 24px;
        border-bottom: 1.5px dashed var(--border-soft);
        flex-wrap: wrap;
        gap: 14px;
    }

    .planner-header-left {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .planner-icon-badge {
        width: 44px;
        height: 44px;
        background: linear-gradient(135deg, var(--blush-pastel) 0%, var(--rose-light) 100%);
        border: 1.5px solid var(--rose-border);
        border-radius: var(--radius-md);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--rose-primary);
        box-shadow: 0 4px 12px rgba(214, 85, 120, 0.15);
        flex-shrink: 0;
    }

    .required-star {
        color: var(--rose-primary);
        font-weight: 700;
    }
</style>
@endsection
