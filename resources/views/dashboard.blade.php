@extends('layouts.app')

@section('title', 'Dashboard - To-Do List Kegiatan')

@section('content')
<div class="main-container">

    {{-- Notifikasi Sukses --}}
    @if(session('success'))
        <div class="alert alert-success">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- Header Banner Aesthetic: Nuansa Pink, Rose & Peach --}}
    <div class="welcome-banner">
        {{-- Ornamen Dekoratif SVG Bunga & Daun Abstrak (Background Watermark) --}}
        <div class="banner-ornament banner-ornament-right">
            <svg width="220" height="220" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="160" cy="40" r="80" fill="rgba(255, 255, 255, 0.08)" />
                <circle cx="190" cy="110" r="60" fill="rgba(255, 255, 255, 0.06)" />
                <!-- Tangkai Daun & Kuncup Bunga Halus -->
                <path d="M120 180 C130 120, 160 80, 190 60" stroke="rgba(255, 255, 255, 0.25)" stroke-width="2" stroke-linecap="round"/>
                <path d="M145 125 C160 115, 175 120, 170 135 C155 140, 145 130, 145 125 Z" fill="rgba(255, 255, 255, 0.18)"/>
                <path d="M165 95 C178 85, 190 90, 186 102 C175 106, 166 100, 165 95 Z" fill="rgba(255, 255, 255, 0.18)"/>
                <path d="M130 150 C118 140, 115 125, 126 120 C135 125, 134 140, 130 150 Z" fill="rgba(255, 255, 255, 0.18)"/>
                <!-- Sparkle/Bintang Garis Lembut -->
                <path d="M80 50 L84 62 L96 66 L84 70 L80 82 L76 70 L64 66 L76 62 Z" fill="rgba(255, 255, 255, 0.22)"/>
                <path d="M50 110 L52 118 L60 120 L52 122 L50 130 L48 122 L40 120 L48 118 Z" fill="rgba(255, 255, 255, 0.18)"/>
            </svg>
        </div>

        <div class="banner-content">
            <div class="banner-badge">
                {{-- SVG Pita/Bow --}}
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="3"></circle>
                    <path d="M12 9C9 4 4 6 4 9c0 3 5 3 8 3"></path>
                    <path d="M12 9c3-5 8-3 8 0 0 3-5 3-8 3"></path>
                </svg>
                <span>Aesthetic Daily Planner</span>
            </div>

            <h1 class="banner-title">Halo, {{ Auth::user()->name }}</h1>
            <p class="banner-desc">
                Rencanakan harimu dengan rapi dan selesaikan setiap target kegiatan dengan penuh percaya diri.
            </p>

            <div class="banner-actions">
                <a href="{{ route('kegiatan.create') }}" class="btn-banner-add">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    <span>Tambah Kegiatan Baru</span>
                </a>

                <div class="banner-today-chip">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                    </svg>
                    <span>Hari ini: {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Kartu Statistik Harmonis (Pink, Peach, Rose-Mint) --}}
    <div class="stats-grid">
        {{-- Card Total: Soft Blush Pink --}}
        <div class="stat-card stat-card-total">
            <div class="stat-card-header">
                <span class="stat-badge-title">Total Kegiatan</span>
                <div class="stat-icon-wrap stat-icon-total">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                    </svg>
                </div>
            </div>
            <div class="stat-value text-total">{{ $totalKegiatan }}</div>
            <div class="stat-footer-text">
                <span class="stat-dot stat-dot-total"></span>
                <span>Seluruh kegiatan terdaftar</span>
            </div>
        </div>

        {{-- Card Belum Selesai: Warm Soft Peach --}}
        <div class="stat-card stat-card-pending">
            <div class="stat-card-header">
                <span class="stat-badge-title">Belum Selesai</span>
                <div class="stat-icon-wrap stat-icon-pending">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polyline points="12 6 12 12 16 14"></polyline>
                    </svg>
                </div>
            </div>
            <div class="stat-value text-pending">{{ $belumSelesai }}</div>
            <div class="stat-footer-text">
                <span class="stat-dot stat-dot-pending"></span>
                <span>Kegiatan perlu dikerjakan</span>
            </div>
        </div>

        {{-- Card Selesai: Soft Pastel Mint & Rose --}}
        <div class="stat-card stat-card-completed">
            <div class="stat-card-header">
                <span class="stat-badge-title">Sudah Selesai</span>
                <div class="stat-icon-wrap stat-icon-completed">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                        <polyline points="22 4 12 14.01 9 11.01"></polyline>
                    </svg>
                </div>
            </div>
            <div class="stat-value text-completed">{{ $sudahSelesai }}</div>
            <div class="stat-footer-text">
                <span class="stat-dot stat-dot-completed"></span>
                <span>Target kegiatan tercapai</span>
            </div>
        </div>
    </div>

    {{-- Bagian Utama: Daftar Kegiatan --}}
    <div class="card card-table-section">
        <div class="card-header-flex">
            <div>
                <h2 class="card-title">
                    {{-- SVG Kertas/Agenda --}}
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <line x1="16" y1="13" x2="8" y2="13"></line>
                        <line x1="16" y1="17" x2="8" y2="17"></line>
                        <line x1="10" y1="9" x2="8" y2="9"></line>
                    </svg>
                    <span>Daftar Rencana Kegiatan</span>
                </h2>
                <p class="card-subtitle">Urut berdasarkan tanggal pelaksanaan kegiatan</p>
            </div>

            <div class="table-legend">
                <span class="legend-hint">Tips: Klik label status untuk mengubah progres</span>
            </div>
        </div>

        {{-- Toolbar Filter Tanggal Estetik --}}
        <div class="filter-bar">
            <form action="{{ route('dashboard') }}" method="GET" class="filter-form">
                <div class="filter-label-wrap">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                    </svg>
                    <label for="tanggal" class="filter-label">Filter Tanggal:</label>
                </div>
                
                <input 
                    type="date" 
                    id="tanggal" 
                    name="tanggal" 
                    class="form-input filter-input" 
                    value="{{ request('tanggal', $tanggal) }}"
                >
                <button type="submit" class="btn-primary btn-sm">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
                    </svg>
                    <span>Terapkan</span>
                </button>
                <a href="{{ route('dashboard') }}" class="btn-secondary btn-sm">
                    <span>Reset</span>
                </a>
            </form>

            @if(!empty($tanggal))
                <div class="filter-indicator">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                    </svg>
                    <span>Menampilkan tanggal: <strong>{{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}</strong></span>
                </div>
            @endif
        </div>

        {{-- Tabel Kegiatan / Empty State --}}
        @if($kegiatan->isEmpty())
            <div class="empty-state">
                <div class="empty-illustration">
                    {{-- Ilustrasi SVG Estetik: Buku Catatan & Daun Bunga (Tanpa Foto/Orang) --}}
                    <svg width="110" height="110" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <!-- Lingkaran Latar Belakang Lembut -->
                        <circle cx="60" cy="60" r="50" fill="#fff0f4" />
                        <circle cx="60" cy="60" r="38" fill="#ffe2ea" />
                        
                        <!-- Buku Agenda Estetik -->
                        <rect x="36" y="30" width="48" height="60" rx="6" fill="#ffffff" stroke="#d65879" stroke-width="2.2" />
                        <!-- Spiral Buku -->
                        <line x1="42" y1="36" x2="42" y2="84" stroke="#f8c8d5" stroke-width="1.8" stroke-dasharray="3 3"/>
                        <circle cx="36" cy="40" r="2" fill="#d65879"/>
                        <circle cx="36" cy="50" r="2" fill="#d65879"/>
                        <circle cx="36" cy="60" r="2" fill="#d65879"/>
                        <circle cx="36" cy="70" r="2" fill="#d65879"/>
                        <circle cx="36" cy="80" r="2" fill="#d65879"/>
                        
                        <!-- Garis Catatan Buku -->
                        <line x1="48" y1="42" x2="74" y2="42" stroke="#e898ad" stroke-width="2" stroke-linecap="round"/>
                        <line x1="48" y1="52" x2="70" y2="52" stroke="#fad0db" stroke-width="2" stroke-linecap="round"/>
                        <line x1="48" y1="62" x2="74" y2="62" stroke="#fad0db" stroke-width="2" stroke-linecap="round"/>
                        
                        <!-- Pita Pembatas Buku -->
                        <path d="M68 30 V50 L72 46 L76 50 V30" fill="#d65879"/>
                        
                        <!-- Ranting Daun Dekoratif di Samping -->
                        <path d="M22 80 C24 65, 34 55, 38 48" stroke="#d65879" stroke-width="1.8" stroke-linecap="round"/>
                        <path d="M25 68 C20 62, 22 55, 29 57 C29 64, 25 68, 25 68 Z" fill="#f8c8d5"/>
                        <path d="M32 58 C32 50, 39 48, 40 55 C37 60, 32 58, 32 58 Z" fill="#ffd5df"/>
                        
                        <!-- Sparkles Lembut -->
                        <path d="M88 32 L89 36 L93 37 L89 38 L88 42 L87 38 L83 37 L87 36 Z" fill="#d65879"/>
                        <path d="M84 76 L85 79 L88 80 L85 81 L84 84 L83 81 L80 80 L83 79 Z" fill="#f8a7bc"/>
                    </svg>
                </div>

                @if(!empty($tanggal))
                    <h3 class="empty-title">Tidak Ada Kegiatan pada Tanggal Ini</h3>
                    <p class="empty-desc">
                        Belum ada kegiatan yang dijadwalkan pada tanggal <strong>{{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}</strong>.
                    </p>
                    <div class="empty-btn-group">
                        <a href="{{ route('dashboard') }}" class="btn-secondary btn-sm">Tampilkan Semua Kegiatan</a>
                        <a href="{{ route('kegiatan.create') }}" class="btn-primary btn-sm">Tambah Kegiatan di Tanggal Ini</a>
                    </div>
                @else
                    <h3 class="empty-title">Belum Ada Kegiatan Terdaftar</h3>
                    <p class="empty-desc">
                        Buku catatanmu masih kosong. Yuk, tambahkan kegiatan pertamamu sekarang!
                    </p>
                    <a href="{{ route('kegiatan.create') }}" class="btn-primary" style="margin-top: 14px;">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                        <span>Mulai Tambah Kegiatan</span>
                    </a>
                @endif
            </div>
        @else
            <div class="table-responsive">
                <table class="table-aesthetic">
                    <thead>
                        <tr>
                            <th style="width: 48px; text-align: center;">No</th>
                            <th>Nama Kegiatan</th>
                            <th>Deskripsi Rincian</th>
                            <th style="width: 175px;">Tanggal Pelaksanaan</th>
                            <th style="width: 150px; text-align: center;">Status</th>
                            <th style="width: 145px; text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kegiatan as $index => $item)
                            @php
                                $isCompleted = in_array(strtolower($item->status), ['selesai', 'sudah selesai']);
                            @endphp
                            <tr class="{{ $isCompleted ? 'row-completed' : '' }}">
                                <td style="text-align: center;" class="col-num">
                                    <span class="num-badge">{{ $index + 1 }}</span>
                                </td>
                                <td>
                                    <div class="item-name {{ $isCompleted ? 'item-name-done' : '' }}">
                                        {{ $item->nama_kegiatan }}
                                    </div>
                                </td>
                                <td>
                                    @if($item->deskripsi)
                                        <div class="item-desc">{{ $item->deskripsi }}</div>
                                    @else
                                        <span class="item-desc-empty">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="item-date-badge">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                            <line x1="16" y1="2" x2="16" y2="6"></line>
                                            <line x1="8" y1="2" x2="8" y2="6"></line>
                                            <line x1="3" y1="10" x2="21" y2="10"></line>
                                        </svg>
                                        <span>{{ \Carbon\Carbon::parse($item->tanggal_pelaksanaan)->translatedFormat('d M Y') }}</span>
                                    </div>
                                </td>
                                <td style="text-align: center;">
                                    <form action="{{ route('kegiatan.status', $item->id) }}" method="POST" style="margin: 0; display: inline;">
                                        @csrf
                                        @method('PATCH')
                                        @if($isCompleted)
                                            <button type="submit" class="status-pill status-pill-completed" title="Klik untuk mengubah menjadi Belum Selesai">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                    <polyline points="20 6 9 17 4 12"></polyline>
                                                </svg>
                                                <span>Selesai</span>
                                            </button>
                                        @else
                                            <button type="submit" class="status-pill status-pill-pending" title="Klik untuk mengubah menjadi Selesai">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                    <circle cx="12" cy="12" r="10"></circle>
                                                    <polyline points="12 6 12 12 16 14"></polyline>
                                                </svg>
                                                <span>Belum Selesai</span>
                                            </button>
                                        @endif
                                    </form>
                                </td>
                                <td style="text-align: center;">
                                    <div class="action-btn-group">
                                        <a href="{{ route('kegiatan.edit', $item->id) }}" class="btn-action-pill btn-action-edit" title="Edit Kegiatan">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M12 20h9"></path>
                                                <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path>
                                            </svg>
                                            <span>Edit</span>
                                        </a>

                                        <form action="{{ route('kegiatan.destroy', $item->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kegiatan ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-action-pill btn-action-delete" title="Hapus Kegiatan">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                    <polyline points="3 6 5 6 21 6"></polyline>
                                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                </svg>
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
    /* =========================================
       Header Banner Aesthetic
       ========================================= */
    .welcome-banner {
        background: linear-gradient(135deg, #df5a7c 0%, #ea7392 45%, #f6938a 100%);
        border-radius: var(--radius-lg);
        padding: 34px 38px;
        color: #ffffff;
        position: relative;
        overflow: hidden;
        margin-bottom: 28px;
        box-shadow: 0 12px 30px -6px rgba(223, 90, 124, 0.36);
        border: 1px solid rgba(255, 255, 255, 0.25);
    }

    .banner-ornament {
        position: absolute;
        pointer-events: none;
        z-index: 1;
    }

    .banner-ornament-right {
        right: -20px;
        bottom: -20px;
    }

    .banner-content {
        position: relative;
        z-index: 2;
        max-width: 650px;
    }

    .banner-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: rgba(255, 255, 255, 0.22);
        backdrop-filter: blur(8px);
        padding: 5px 14px;
        border-radius: var(--radius-full);
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        margin-bottom: 12px;
        border: 1px solid rgba(255, 255, 255, 0.35);
    }

    .banner-title {
        font-family: var(--font-serif);
        font-size: 30px;
        font-weight: 700;
        line-height: 1.15;
        margin-bottom: 8px;
        letter-spacing: -0.01em;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.08);
    }

    .banner-desc {
        font-size: 14.5px;
        line-height: 1.6;
        color: rgba(255, 255, 255, 0.95);
        margin-bottom: 22px;
    }

    .banner-actions {
        display: flex;
        align-items: center;
        gap: 14px;
        flex-wrap: wrap;
    }

    .btn-banner-add {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #ffffff;
        color: #b93758;
        padding: 10px 22px;
        border-radius: var(--radius-full);
        font-size: 13.5px;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.12);
        transition: all 0.2s ease;
    }

    .btn-banner-add:hover {
        background: #fff5f7;
        color: #9c2544;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.16);
    }

    .banner-today-chip {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: rgba(0, 0, 0, 0.12);
        backdrop-filter: blur(6px);
        padding: 8px 16px;
        border-radius: var(--radius-full);
        font-size: 13px;
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.25);
    }

    /* =========================================
       Grid Statistik Cantik (Harmonis Pink/Peach)
       ========================================= */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 20px;
        margin-bottom: 28px;
    }

    .stat-card {
        border-radius: var(--radius-lg);
        padding: 22px 24px;
        box-shadow: var(--shadow-card);
        position: relative;
        overflow: hidden;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-hover);
    }

    .stat-card-total {
        background: linear-gradient(135deg, #fff3f6 0%, #ffe6ed 100%);
        border: 1.5px solid #f9bfce;
    }

    .stat-card-pending {
        background: linear-gradient(135deg, #fff7f2 0%, #ffeedd 100%);
        border: 1.5px solid #ffd2ba;
    }

    .stat-card-completed {
        background: linear-gradient(135deg, #f2fbf6 0%, #e3f7ed 100%);
        border: 1.5px solid #b6edd2;
    }

    .stat-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
    }

    .stat-badge-title {
        font-size: 12.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--text-muted);
    }

    .stat-icon-wrap {
        width: 36px;
        height: 36px;
        border-radius: var(--radius-sm);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .stat-icon-total {
        background: rgba(214, 88, 121, 0.15);
        color: #a72d4c;
    }

    .stat-icon-pending {
        background: rgba(224, 115, 65, 0.16);
        color: #b2481b;
    }

    .stat-icon-completed {
        background: rgba(23, 122, 78, 0.15);
        color: #12633e;
    }

    .stat-value {
        font-family: var(--font-serif);
        font-size: 34px;
        font-weight: 700;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    .text-total {
        color: #8c2a44;
    }

    .text-pending {
        color: #a84218;
    }

    .text-completed {
        color: #116840;
    }

    .stat-footer-text {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 12.5px;
        color: var(--text-muted);
    }

    .stat-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
    }

    .stat-dot-total { background: #d65879; }
    .stat-dot-pending { background: #df642e; }
    .stat-dot-completed { background: #177a4e; }

    /* =========================================
       Filter Toolbar Aesthetic
       ========================================= */
    .filter-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
        padding: 14px 18px;
        background: #fff8fa;
        border: 1.5px dashed var(--rose-border);
        border-radius: var(--radius-md);
        margin-bottom: 22px;
    }

    .filter-form {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .filter-label-wrap {
        display: flex;
        align-items: center;
        gap: 6px;
        color: var(--rose-dark);
    }

    .filter-label {
        font-size: 13px;
        font-weight: 700;
        white-space: nowrap;
    }

    .filter-input {
        width: auto;
        min-width: 160px;
        padding: 7px 12px;
        font-size: 13px;
        border-radius: var(--radius-full);
    }

    .filter-indicator {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        color: var(--rose-dark);
        background: var(--blush-pastel);
        padding: 6px 14px;
        border-radius: var(--radius-full);
        border: 1px solid var(--rose-border);
    }

    .table-legend {
        font-size: 12px;
        color: var(--text-muted);
        font-style: italic;
    }

    /* =========================================
       Tabel Aesthetic & Elegan
       ========================================= */
    .table-responsive {
        width: 100%;
        overflow-x: auto;
        border: 1.5px solid var(--border-soft);
        border-radius: var(--radius-md);
        background: #ffffff;
    }

    .table-aesthetic {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }

    .table-aesthetic th {
        background: linear-gradient(90deg, #fff2f5 0%, #fff6f2 100%);
        color: var(--rose-dark);
        font-family: var(--font-sans);
        font-weight: 700;
        font-size: 12.5px;
        letter-spacing: 0.03em;
        text-transform: uppercase;
        padding: 13px 16px;
        border-bottom: 1.5px solid var(--border-soft);
        white-space: nowrap;
    }

    .table-aesthetic td {
        padding: 15px 16px;
        border-bottom: 1px solid var(--border-subtle);
        vertical-align: middle;
        transition: background 0.15s ease;
    }

    .table-aesthetic tr:last-child td {
        border-bottom: none;
    }

    .table-aesthetic tr:hover td {
        background-color: #fffbfc;
    }

    .row-completed td {
        background-color: rgba(247, 252, 249, 0.6);
    }

    .num-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 24px;
        height: 24px;
        background: var(--rose-light);
        color: var(--rose-dark);
        border-radius: 50%;
        font-size: 12px;
        font-weight: 600;
    }

    .item-name {
        font-weight: 600;
        color: var(--text-heading);
        font-size: 14px;
    }

    .item-name-done {
        color: var(--text-subtle);
        text-decoration: line-through;
    }

    .item-desc {
        font-size: 13px;
        color: var(--text-muted);
        line-height: 1.45;
        max-width: 320px;
    }

    .item-desc-empty {
        color: var(--text-subtle);
    }

    .item-date-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 10px;
        background: #fff8fa;
        border: 1px solid var(--border-soft);
        border-radius: var(--radius-full);
        font-size: 12.5px;
        color: var(--rose-dark);
        font-weight: 500;
        white-space: nowrap;
    }

    /* Status Pills */
    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: var(--radius-full);
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        border: 1.5px solid transparent;
        transition: all 0.2s ease;
        line-height: 1.2;
    }

    .status-pill-pending {
        background: var(--status-pending-bg);
        color: var(--status-pending-text);
        border-color: var(--status-pending-border);
    }

    .status-pill-pending:hover {
        background: #ffe9d9;
        transform: scale(1.03);
    }

    .status-pill-completed {
        background: var(--status-completed-bg);
        color: var(--status-completed-text);
        border-color: var(--status-completed-border);
    }

    .status-pill-completed:hover {
        background: #dff6ea;
        transform: scale(1.03);
    }

    /* Action Buttons */
    .action-btn-group {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-action-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 11px;
        font-size: 12px;
        font-weight: 600;
        border-radius: var(--radius-full);
        text-decoration: none;
        cursor: pointer;
        transition: all 0.15s ease;
        border: 1px solid transparent;
    }

    .btn-action-edit {
        background: #fff0f4;
        color: var(--rose-dark);
        border-color: var(--rose-border);
    }

    .btn-action-edit:hover {
        background: var(--rose-primary);
        color: #ffffff;
        border-color: var(--rose-primary);
    }

    .btn-action-delete {
        background: #fff5f5;
        color: #c53030;
        border-color: #fed7d7;
    }

    .btn-action-delete:hover {
        background: #e53e3e;
        color: #ffffff;
        border-color: #e53e3e;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 48px 24px;
    }

    .empty-illustration {
        margin: 0 auto 16px;
    }

    .empty-title {
        font-family: var(--font-serif);
        font-size: 19px;
        font-weight: 700;
        color: var(--rose-dark);
        margin-bottom: 6px;
    }

    .empty-desc {
        font-size: 13.5px;
        color: var(--text-muted);
        max-width: 440px;
        margin: 0 auto 16px;
        line-height: 1.5;
    }

    .empty-btn-group {
        display: flex;
        gap: 10px;
        justify-content: center;
        flex-wrap: wrap;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .welcome-banner {
            padding: 24px 20px;
        }
        .banner-title {
            font-size: 24px;
        }
        .banner-actions {
            flex-direction: column;
            align-items: stretch;
        }
        .btn-banner-add {
            justify-content: center;
        }
        .filter-bar {
            flex-direction: column;
            align-items: stretch;
        }
        .filter-form {
            flex-direction: column;
            align-items: stretch;
        }
        .filter-input {
            width: 100%;
        }
    }
</style>
@endsection
