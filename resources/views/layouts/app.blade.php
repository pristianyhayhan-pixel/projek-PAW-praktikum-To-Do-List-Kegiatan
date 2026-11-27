<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'To-Do List Kegiatan')</title>

    <!-- Google Fonts: Playfair Display (Serif Elegan) & Plus Jakarta Sans (Body Modern) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,400;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            /* Palette Aesthetic Pink, Peach, Dusty Rose, Blush & Vanilla */
            --bg-page: #fdf0f4;
            --bg-surface: #ffffff;
            --bg-surface-trans: rgba(255, 255, 255, 0.94);
            
            --rose-primary: #d65578;
            --rose-hover: #c04265;
            --rose-dark: #88243e;
            --rose-light: #fff0f3;
            --rose-border: #f8bed0;
            
            --blush-pastel: #ffe5ed;
            --blush-dark: #b63d5e;
            --peach-pastel: #fff0e6;
            --peach-dark: #b85433;
            --peach-border: #fecdb3;

            --text-heading: #2d202b;
            --text-body: #4c3d4b;
            --text-muted: #7d6b7c;
            --text-subtle: #ad9bad;

            --border-soft: #f7cad6;
            --border-subtle: #fce2eb;

            --status-pending-bg: #fff5eb;
            --status-pending-text: #ad4b1b;
            --status-pending-border: #fcd9be;

            --status-completed-bg: #f0fbf5;
            --status-completed-text: #177a4e;
            --status-completed-border: #bbf0d3;

            --radius-sm: 8px;
            --radius-md: 14px;
            --radius-lg: 18px;
            --radius-full: 9999px;

            --shadow-subtle: 0 4px 14px rgba(214, 85, 120, 0.06), 0 1px 3px rgba(0, 0, 0, 0.02);
            --shadow-card: 0 12px 28px -5px rgba(214, 85, 120, 0.1), 0 6px 12px -3px rgba(0, 0, 0, 0.03);
            --shadow-hover: 0 16px 32px -4px rgba(214, 85, 120, 0.18), 0 8px 16px -3px rgba(0, 0, 0, 0.04);

            --font-serif: 'Playfair Display', Georgia, serif;
            --font-sans: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: var(--font-sans);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        body {
            background-color: var(--bg-page);
            background-image: 
                radial-gradient(circle at 10% 12%, rgba(253, 213, 226, 0.75) 0%, transparent 45%),
                radial-gradient(circle at 90% 85%, rgba(255, 226, 211, 0.8) 0%, transparent 50%),
                radial-gradient(circle at 50% 40%, rgba(255, 238, 244, 0.9) 0%, transparent 65%),
                linear-gradient(135deg, #fcecee 0%, #fef3f6 30%, #fff7f2 70%, #fde8ee 100%);
            background-attachment: fixed;
            color: var(--text-body);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            line-height: 1.5;
            position: relative;
        }

        /* Pattern Titik-Titik Halus & Elemen Botani di Latar Belakang */
        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: radial-gradient(rgba(214, 85, 120, 0.06) 1.2px, transparent 1.2px);
            background-size: 26px 26px;
            pointer-events: none;
            z-index: 0;
        }

        /* Navigasi Cantik & Feminin */
        .navbar {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(14px);
            border-bottom: 1.5px solid var(--border-soft);
            padding: 14px 38px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 50;
            box-shadow: 0 4px 18px rgba(214, 85, 120, 0.07);
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .brand-icon-box {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, var(--rose-primary), #ec7996);
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(214, 85, 120, 0.35);
            transform: rotate(-3deg);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .navbar-brand:hover .brand-icon-box {
            transform: rotate(0deg) scale(1.06);
            box-shadow: 0 6px 16px rgba(214, 85, 120, 0.45);
        }

        .brand-text {
            display: flex;
            flex-direction: column;
        }

        .brand-title {
            font-family: var(--font-serif);
            font-size: 19px;
            font-weight: 700;
            color: var(--rose-dark);
            letter-spacing: -0.01em;
            line-height: 1.1;
        }

        .brand-subtitle {
            font-size: 11px;
            font-weight: 700;
            color: var(--rose-primary);
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .navbar-menu {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .user-greeting {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 7px 16px;
            background: linear-gradient(135deg, #fff2f6 0%, #ffe9f0 100%);
            border: 1.5px solid var(--border-soft);
            border-radius: var(--radius-full);
            font-size: 13px;
            color: var(--rose-dark);
            font-weight: 500;
            box-shadow: 0 2px 8px rgba(214, 85, 120, 0.08);
        }

        .user-greeting strong {
            font-weight: 700;
            color: var(--rose-dark);
        }

        .user-avatar-dot {
            width: 8px;
            height: 8px;
            background: var(--rose-primary);
            border-radius: 50%;
            display: inline-block;
            box-shadow: 0 0 0 2px rgba(214, 85, 120, 0.25);
        }

        .btn-logout {
            background: #ffffff;
            border: 1.5px solid var(--border-soft);
            color: var(--rose-dark);
            padding: 7px 16px;
            border-radius: var(--radius-full);
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-logout:hover {
            background: var(--rose-light);
            border-color: var(--rose-primary);
            color: var(--rose-primary);
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(214, 85, 120, 0.15);
        }

        /* Kontainer Utama */
        .main-container {
            max-width: 1040px;
            margin: 0 auto;
            width: 100%;
            padding: 34px 24px 60px;
            flex: 1;
            position: relative;
            z-index: 1;
        }

        /* Layout Kartu & Permukaan */
        .card {
            background: var(--bg-surface-trans);
            backdrop-filter: blur(10px);
            border-radius: var(--radius-lg);
            border: 1.5px solid var(--border-soft);
            padding: 30px;
            box-shadow: var(--shadow-card);
            margin-bottom: 28px;
            position: relative;
        }

        .card-header-flex {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
            padding-bottom: 16px;
            border-bottom: 1.5px dashed var(--border-subtle);
            flex-wrap: wrap;
            gap: 14px;
        }

        .card-title {
            font-family: var(--font-serif);
            font-size: 21px;
            font-weight: 700;
            color: var(--rose-dark);
            letter-spacing: -0.01em;
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .card-subtitle {
            font-size: 13.5px;
            color: var(--text-muted);
            margin-top: 3px;
        }

        /* Form Controls Cantik */
        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 7px;
            color: var(--rose-dark);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .form-input {
            width: 100%;
            padding: 11px 16px;
            font-size: 14px;
            border: 1.5px solid var(--border-soft);
            border-radius: var(--radius-md);
            background: #ffffff;
            color: var(--text-heading);
            outline: none;
            transition: all 0.2s ease;
        }

        .form-input:focus {
            border-color: var(--rose-primary);
            box-shadow: 0 0 0 3.5px rgba(214, 85, 120, 0.2);
            background: #fffdfd;
        }

        .form-input::placeholder {
            color: var(--text-subtle);
        }

        textarea.form-input {
            resize: vertical;
            min-height: 105px;
            line-height: 1.6;
        }

        select.form-input {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23d65578' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 14px center;
            background-size: 15px;
            padding-right: 40px;
        }

        .error-message {
            color: #d13054;
            font-size: 12.5px;
            font-weight: 600;
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        /* Tombol & Aksi Aesthetic */
        .btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 24px;
            background: linear-gradient(135deg, var(--rose-primary) 0%, #c43e62 100%);
            border: 1px solid var(--rose-primary);
            border-radius: var(--radius-full);
            color: #ffffff;
            font-size: 13.5px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            box-shadow: 0 4px 14px rgba(214, 85, 120, 0.32);
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #e06385 0%, #b23154 100%);
            box-shadow: 0 6px 20px rgba(214, 85, 120, 0.42);
            transform: translateY(-1.5px);
            color: #ffffff;
        }

        .btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 10px 22px;
            background: #ffffff;
            border: 1.5px solid var(--border-soft);
            border-radius: var(--radius-full);
            color: var(--rose-dark);
            font-size: 13.5px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-secondary:hover {
            background: var(--rose-light);
            border-color: var(--rose-primary);
            color: var(--rose-primary);
            transform: translateY(-1px);
        }

        .btn-sm {
            padding: 7px 16px;
            font-size: 12.5px;
        }

        .form-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 26px;
            padding-top: 18px;
            border-top: 1.5px dashed var(--border-subtle);
        }

        /* Alert Notifikasi Cantik */
        .alert {
            padding: 13px 18px;
            border-radius: var(--radius-md);
            margin-bottom: 24px;
            font-size: 13.5px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: var(--shadow-subtle);
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-8px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-success {
            background: linear-gradient(135deg, #eefdf5 0%, #e1f8ec 100%);
            color: #12633e;
            border: 1.5px solid #aef0cc;
        }

        /* Footer Dekoratif Sederhana */
        .app-footer {
            margin-top: auto;
            text-align: center;
            padding: 24px 20px;
            font-size: 12.5px;
            color: var(--text-muted);
            border-top: 1.5px solid rgba(247, 202, 214, 0.7);
            background: rgba(255, 255, 255, 0.6);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .app-footer-dot {
            width: 4px;
            height: 4px;
            background: var(--rose-border);
            border-radius: 50%;
        }

        /* Responsive Breakpoints */
        @media (max-width: 680px) {
            .navbar {
                padding: 12px 18px;
            }
            .main-container {
                padding: 20px 16px 44px;
            }
            .card {
                padding: 20px 18px;
            }
        }
    </style>
</head>
<body>
    @auth
        <nav class="navbar">
            <a href="{{ route('dashboard') }}" class="navbar-brand">
                <div class="brand-icon-box">
                    {{-- SVG Pita/Bow Cantik --}}
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="3"></circle>
                        <path d="M12 9C9 4 4 6 4 9c0 3 5 3 8 3"></path>
                        <path d="M12 9c3-5 8-3 8 0 0 3-5 3-8 3"></path>
                        <path d="M10 14c-1 3-3 6-5 6"></path>
                        <path d="M14 14c1 3 3 6 5 6"></path>
                    </svg>
                </div>
                <div class="brand-text">
                    <span class="brand-title">To-Do Planner</span>
                    <span class="brand-subtitle">Activity & Target</span>
                </div>
            </a>

            <div class="navbar-menu">
                <div class="user-greeting">
                    <span class="user-avatar-dot"></span>
                    <span>Halo, <strong>{{ Auth::user()->name }}</strong></span>
                </div>

                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn-logout" title="Keluar dari akun">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                            <polyline points="16 17 21 12 16 7"></polyline>
                            <line x1="21" y1="12" x2="9" y2="12"></line>
                        </svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </nav>
    @endauth

    @yield('content')

    <footer class="app-footer">
        <span>To-Do List Kegiatan</span>
        <span class="app-footer-dot"></span>
        <span>Aesthetic Planner</span>
        <span class="app-footer-dot"></span>
        <span>&copy; {{ date('Y') }}</span>
    </footer>
</body>
</html>
