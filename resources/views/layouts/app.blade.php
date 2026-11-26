<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pink Planner - To-Do List Kegiatan')</title>

    <!-- Google Fonts: Plus Jakarta Sans & Quicksand -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Quicksand:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            /* Palette Pink Creative Planner */
            --pink-deep: #b8335a;
            --pink-primary: #e84374;
            --pink-vibrant: #ff5e8e;
            --pink-soft: #f8a5c2;
            --pink-blush: #ffd3e0;
            --pink-pastel: #ffeef3;
            --pink-light: #fff5f8;

            --mauve-soft: #c56cf0;
            --peach-soft: #ffbe76;
            --mint-soft: #55efc4;

            --text-main: #341f27;
            --text-body: #5a3d46;
            --text-muted: #8d6b75;

            --card-bg: rgba(255, 255, 255, 0.94);
            --card-border: #ffdbe6;
            --shadow-subtle: 0 4px 20px rgba(232, 67, 116, 0.08);
            --shadow-elevated: 0 10px 30px rgba(232, 67, 116, 0.14);
            --shadow-glow: 0 0 20px rgba(255, 94, 142, 0.35);

            --font-display: 'Quicksand', 'Plus Jakarta Sans', sans-serif;
            --font-body: 'Plus Jakarta Sans', -apple-system, sans-serif;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: var(--font-body);
            -webkit-font-smoothing: antialiased;
        }

        /* Background Pattern & Aesthetic Gradient */
        body {
            background-color: #fff4f7;
            background-image: 
                radial-gradient(circle at 15% 15%, rgba(255, 182, 193, 0.45) 0%, transparent 45%),
                radial-gradient(circle at 85% 20%, rgba(248, 165, 194, 0.4) 0%, transparent 40%),
                radial-gradient(circle at 50% 85%, rgba(255, 214, 226, 0.5) 0%, transparent 50%),
                radial-gradient(#f8a5c2 0.75px, transparent 0.75px);
            background-size: 100% 100%, 100% 100%, 100% 100%, 24px 24px;
            color: var(--text-body);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            position: relative;
            overflow-x: hidden;
        }

        /* Floating Aesthetic Background Orbs */
        .bg-orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(60px);
            pointer-events: none;
            z-index: 0;
            opacity: 0.6;
        }
        .bg-orb-1 {
            width: 380px;
            height: 380px;
            background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%);
            top: -80px;
            right: -80px;
        }
        .bg-orb-2 {
            width: 320px;
            height: 320px;
            background: linear-gradient(135deg, #fbc2eb 0%, #a6c1ee 100%);
            bottom: -50px;
            left: -60px;
        }

        /* Top Bar / Navigasi Planner */
        .navbar {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 2px solid #ffdbe6;
            padding: 14px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 4px 18px rgba(232, 67, 116, 0.06);
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .brand-badge {
            width: 38px;
            height: 38px;
            background: linear-gradient(135deg, #ff758c 0%, #ff7eb3 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(255, 117, 140, 0.35);
            transform: rotate(-3deg);
            transition: transform 0.2s ease;
        }

        .navbar-brand:hover .brand-badge {
            transform: rotate(4deg) scale(1.05);
        }

        .brand-text {
            display: flex;
            flex-direction: column;
        }

        .brand-title {
            font-family: var(--font-display);
            font-size: 19px;
            font-weight: 700;
            background: linear-gradient(135deg, #d8315b 0%, #ff5e8e 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -0.01em;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .brand-subtitle {
            font-size: 11px;
            color: var(--text-muted);
            font-weight: 600;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .navbar-menu {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .user-pill {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 6px 14px 6px 7px;
            background: #fff0f5;
            border: 1.5px solid #fec4d2;
            border-radius: 999px;
            box-shadow: 0 2px 8px rgba(232, 67, 116, 0.08);
            font-size: 13.5px;
            color: var(--text-main);
            font-weight: 600;
        }

        .user-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: linear-gradient(135deg, #ff758c 0%, #ff7eb3 100%);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 700;
            box-shadow: 0 2px 6px rgba(255, 117, 140, 0.3);
        }

        .btn-logout {
            background: #ffffff;
            border: 1.5px solid #ffdbe6;
            color: var(--pink-deep);
            padding: 7px 16px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            display: inline-flex;
            align-items: center;
            gap: 6px;
            box-shadow: 0 2px 6px rgba(232, 67, 116, 0.05);
        }

        .btn-logout:hover {
            background: linear-gradient(135deg, #ff758c 0%, #ff7eb3 100%);
            color: #ffffff;
            border-color: transparent;
            transform: translateY(-2px);
            box-shadow: 0 4px 14px rgba(255, 117, 140, 0.35);
        }

        /* Kontainer Utama */
        .main-container {
            max-width: 1040px;
            margin: 0 auto;
            width: 100%;
            padding: 32px 20px 60px;
            position: relative;
            z-index: 10;
        }

        /* Kartu & Container Kreatif */
        .card-planner {
            background: var(--card-bg);
            border-radius: 20px;
            border: 2px solid #ffdbe6;
            padding: 28px 30px;
            box-shadow: var(--shadow-elevated);
            position: relative;
            overflow: hidden;
            margin-bottom: 26px;
            backdrop-filter: blur(8px);
        }

        .card-planner-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
            padding-bottom: 16px;
            border-bottom: 2px dashed #ffe1eb;
            flex-wrap: wrap;
            gap: 14px;
        }

        .card-planner-title {
            font-family: var(--font-display);
            font-size: 20px;
            font-weight: 700;
            color: var(--pink-deep);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Tombol & Aksi Manis */
        .btn-planner-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 24px;
            background: linear-gradient(135deg, #ff6584 0%, #ff8e53 100%);
            border: none;
            border-radius: 999px;
            color: #ffffff;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(255, 101, 132, 0.35);
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .btn-planner-primary:hover {
            transform: translateY(-2px) scale(1.02);
            box-shadow: 0 6px 20px rgba(255, 101, 132, 0.45);
            filter: brightness(1.05);
        }

        .btn-planner-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 10px 20px;
            background: #ffffff;
            border: 2px solid #ffdbe6;
            border-radius: 999px;
            color: var(--pink-deep);
            font-size: 13.5px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(232, 67, 116, 0.06);
            transition: all 0.2s ease;
        }

        .btn-planner-secondary:hover {
            background: #fff0f5;
            border-color: #fca5bb;
            color: var(--pink-primary);
            transform: translateY(-1px);
        }

        /* Form Inputs yang Imut & Bersih */
        .form-group {
            margin-bottom: 22px;
        }

        .form-label {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 13.5px;
            font-weight: 700;
            margin-bottom: 8px;
            color: var(--text-main);
        }

        .form-input {
            width: 100%;
            padding: 12px 16px;
            font-size: 14px;
            border: 2px solid #fed8e3;
            border-radius: 14px;
            background: #fffdfd;
            color: var(--text-main);
            outline: none;
            transition: all 0.25s ease;
            box-shadow: inset 0 2px 4px rgba(232, 67, 116, 0.02);
        }

        .form-input:focus {
            border-color: var(--pink-vibrant);
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(255, 94, 142, 0.2);
        }

        textarea.form-input {
            resize: vertical;
            min-height: 105px;
            line-height: 1.5;
        }

        select.form-input {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23e84374' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 14px center;
            background-size: 16px;
            padding-right: 40px;
        }

        .error-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #fff0f3;
            color: #d63031;
            border: 1px solid #ffccd5;
            padding: 4px 10px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            margin-top: 6px;
        }

        /* Alert Notifikasi Cantik */
        .alert-planner {
            padding: 14px 20px;
            border-radius: 16px;
            margin-bottom: 24px;
            font-size: 14px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 12px;
            background: linear-gradient(135deg, #eef9f2 0%, #d8f5e1 100%);
            border: 2px solid #b7ebd0;
            color: #1b683b;
            box-shadow: 0 4px 15px rgba(46, 204, 113, 0.12);
        }

        /* Mobile Adjustments */
        @media (max-width: 768px) {
            .navbar {
                padding: 12px 16px;
            }
            .brand-title {
                font-size: 17px;
            }
            .main-container {
                padding: 20px 14px 40px;
            }
            .card-planner {
                padding: 22px 18px;
                border-radius: 16px;
            }
        }
    </style>
</head>
<body>
    <!-- Background Gradient Orbs -->
    <div class="bg-orb bg-orb-1"></div>
    <div class="bg-orb bg-orb-2"></div>

    @auth
        <nav class="navbar">
            <a href="{{ route('dashboard') }}" class="navbar-brand">
                <div class="brand-badge">
                    <span style="font-size: 18px;">🎀</span>
                </div>
                <div class="brand-text">
                    <span class="brand-title">To-Do List Kegiatan 🌸</span>
                    <span class="brand-subtitle">Pink Creative Planner</span>
                </div>
            </a>

            <div class="navbar-menu">
                <div class="user-profile-badge user-pill">
                    <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                    <span>Halo, <strong>{{ Auth::user()->name }}</strong> ✨</span>
                </div>

                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn-logout" title="Keluar">
                        <span>Logout</span>
                        <span>👋</span>
                    </button>
                </form>
            </div>
        </nav>
    @endauth

    @yield('content')
</body>
</html>
