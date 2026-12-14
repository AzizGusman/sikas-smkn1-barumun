<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SMK NEGERI 1 BARUMUN')</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #0d1527 100%);
            background-attachment: fixed;
            color: #f8fafc;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            font-size: 14.5px;
            line-height: 1.5;
            min-height: 100vh;
            overflow-x: hidden;
            margin: 0;
        }

        /* Grid & Spacing Fallback (agar row & col tetap rapi walau tanpa Bootstrap) */
        .row {
            display: flex;
            flex-wrap: wrap;
            margin-left: -10px;
            margin-right: -10px;
        }
        .row > [class*="col-"] {
            padding-left: 10px;
            padding-right: 10px;
            width: 100%;
        }
        @media (min-width: 768px) {
            .col-md-2 { width: 16.6667%; }
            .col-md-3 { width: 25%; }
            .col-md-4 { width: 33.3333%; }
            .col-md-5 { width: 41.6667%; }
            .col-md-6 { width: 50%; }
            .col-md-7 { width: 58.3333%; }
            .col-md-8 { width: 66.6667%; }
            .col-md-12 { width: 100%; }
        }
        .g-2 { row-gap: 10px; }
        .g-3 { row-gap: 16px; }
        .g-4 { row-gap: 20px; }
        .mb-0 { margin-bottom: 0 !important; }
        .mb-2 { margin-bottom: 8px !important; }
        .mb-3 { margin-bottom: 14px !important; }
        .mb-4 { margin-bottom: 20px !important; }
        .mt-2 { margin-top: 8px !important; }
        .mt-3 { margin-top: 14px !important; }
        .p-3 { padding: 16px !important; }

        /* Tata letak utama */
        .sikas-wrapper {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        /* Sidebar kiri vertikal */
        .sikas-sidebar {
            width: 245px;
            min-width: 245px;
            background: rgba(15, 23, 42, 0.9);
            backdrop-filter: blur(14px);
            border-right: 1px solid rgba(255, 255, 255, 0.14);
            transition: margin-left 0.25s ease;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            z-index: 1030;
        }
        .sikas-sidebar.collapsed {
            margin-left: -245px;
        }
        .sikas-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
        }
        .sikas-brand img {
            height: 42px;
            width: 42px;
            object-fit: contain;
            background: #ffffff;
            padding: 4px;
            border-radius: 10px;
            flex-shrink: 0;
        }

        .sikas-nav-list {
            display: flex;
            flex-direction: column;
            padding: 12px 10px;
            gap: 5px;
        }
        .sikas-sidebar .nav-link {
            display: block;
            width: 100%;
            color: #e2e8f0;
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
            padding: 10px 14px;
            border-radius: 10px;
            transition: all 0.2s ease;
        }
        .sikas-sidebar .nav-link:hover {
            background: rgba(56, 189, 248, 0.16);
            color: #38bdf8;
        }
        .sikas-sidebar .nav-link.active {
            background: linear-gradient(45deg, #38bdf8, #2563eb);
            color: #ffffff;
            font-weight: 600;
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.35);
        }
        .sikas-sidebar-footer {
            padding: 12px;
            border-top: 1px solid rgba(255, 255, 255, 0.12);
        }

        /* Area kanan */
        .sikas-main {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }
        .sikas-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: rgba(15, 23, 42, 0.78);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.14);
            height: 62px;
            padding: 0 20px;
            position: sticky;
            top: 0;
            z-index: 1020;
        }
        .sikas-topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .sikas-topbar-right {
            text-align: right;
            line-height: 1.25;
        }
        .sikas-content {
            padding: 20px 24px;
            flex: 1;
        }

        /* Kartu & Tipografi proporsional */
        .card {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 16px;
            color: #f8fafc;
            box-shadow: 0 12px 26px rgba(0, 0, 0, 0.22);
            padding: 16px 18px;
            margin-bottom: 16px;
        }
        .card-body {
            padding: 2px 0;
        }
        .card-header {
            background: rgba(15, 23, 42, 0.55);
            border-bottom: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 10px;
            padding: 10px 14px;
            margin-bottom: 12px;
            color: #f8fafc;
            font-size: 14px;
            font-weight: 600;
        }
        h3 {
            font-size: 22px;
            line-height: 1.25;
        }
        .stat-label {
            font-size: 13px;
            color: #cbd5e1;
            margin-bottom: 6px;
        }
        .stat-value {
            font-size: 32px;
            font-weight: 700;
            line-height: 1.15;
            color: #ffffff;
        }
        .stat-sub {
            font-size: 12px;
            color: #94a3b8;
            margin-top: 4px;
        }

        /* Tombol kompak & proporsional */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: auto;
            padding: 8px 15px;
            font-size: 13.5px;
            font-weight: 600;
            line-height: 1.3;
            text-align: center;
            text-decoration: none;
            border-radius: 9px;
            border: 1px solid transparent;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .btn-sm {
            padding: 5px 10px;
            font-size: 12.5px;
        }
        .btn-primary {
            background: linear-gradient(45deg, #38bdf8, #2563eb);
            color: #ffffff;
        }
        .btn-primary:hover {
            background: linear-gradient(45deg, #0ea5e9, #1d4ed8);
            color: #ffffff;
        }
        .btn-outline-light {
            color: #f8fafc;
            border-color: rgba(248, 250, 252, 0.45);
            background: rgba(15, 23, 42, 0.45);
        }
        .btn-outline-light:hover {
            background: rgba(56, 189, 248, 0.2);
            color: #ffffff;
            border-color: #38bdf8;
        }
        .btn-outline-secondary {
            color: #e2e8f0;
            border-color: rgba(226, 232, 240, 0.35);
            background: rgba(15, 23, 42, 0.45);
        }
        .btn-outline-secondary:hover {
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
        }
        .btn-outline-danger, .btn-danger {
            color: #ffffff;
            background: #dc2626;
            border-color: #dc2626;
        }
        .btn-warning {
            color: #0f172a;
            background: #facc15;
            border-color: #facc15;
        }
        .w-100 {
            width: 100% !important;
        }

        /* Input & Select */
        .form-label {
            display: block;
            margin-bottom: 6px;
            font-size: 13.5px;
            font-weight: 600;
            color: #e2e8f0;
        }
        .form-control, .form-select {
            width: 100%;
            padding: 8px 12px;
            font-size: 14px;
            border-radius: 9px;
            background-color: rgba(15, 23, 42, 0.8);
            border: 1px solid rgba(255, 255, 255, 0.22);
            color: #ffffff;
        }
        .form-control:focus, .form-select:focus {
            outline: none;
            background-color: rgba(15, 23, 42, 0.96);
            border-color: #38bdf8;
            color: #ffffff;
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.22);
        }
        .form-control::placeholder,
        .form-control::-webkit-input-placeholder {
            color: #94a3b8;
            opacity: 1;
        }
        .form-control::-moz-placeholder {
            color: #94a3b8;
            opacity: 1;
        }
        .form-select option {
            background-color: #0f172a;
            color: #ffffff;
        }

        /* Tabel */
        .table {
            width: 100%;
            border-collapse: collapse;
            color: #f8fafc;
            font-size: 13.5px;
        }
        .table thead th {
            background-color: rgba(15, 23, 42, 0.85);
            color: #38bdf8;
            border: 1px solid rgba(255, 255, 255, 0.16);
            padding: 9px 12px;
            text-align: left;
            font-weight: 600;
        }
        .table tbody td {
            color: #f1f5f9;
            border: 1px solid rgba(255, 255, 255, 0.12);
            padding: 9px 12px;
            vertical-align: middle;
        }

        .badge {
            display: inline-block;
            padding: 3px 8px;
            font-size: 11px;
            font-weight: 700;
            border-radius: 6px;
        }
        .alert {
            padding: 11px 15px;
            border-radius: 10px;
            margin-bottom: 14px;
            font-size: 13.5px;
            background: rgba(15, 23, 42, 0.88);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #f8fafc;
        }
        .alert-success {
            border-color: #22c55e;
            color: #86efac;
        }
        .alert-danger {
            border-color: #ef4444;
            color: #fca5a5;
        }

        @media (max-width: 768px) {
            .sikas-sidebar {
                position: fixed;
                top: 0;
                bottom: 0;
                left: 0;
            }
            .sikas-sidebar.collapsed {
                margin-left: -245px;
            }
        }
    </style>
</head>
<body>
    @auth
    <div class="sikas-wrapper">
        <aside class="sikas-sidebar" id="sidebarMenu">
            <div>
                <div class="sikas-brand">
                    <img src="{{ asset('img/logo-smk.png') }}" alt="Logo SMK Negeri 1 Barumun">
                    <div>
                        <div style="font-weight: 700; font-size: 13px; color: #ffffff;">SMK NEGERI 1 BARUMUN</div>
                        <div style="font-size: 11px; color: #38bdf8;">SIKAS • Kehadiran Siswa</div>
                    </div>
                </div>

                <nav class="sikas-nav-list">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                        Home
                    </a>
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        Dashboard
                    </a>
                    <a class="nav-link {{ request()->routeIs('kelas.*') ? 'active' : '' }}" href="{{ route('kelas.index') }}">
                        Data Kelas
                    </a>
                    <a class="nav-link {{ request()->routeIs('siswa.*') ? 'active' : '' }}" href="{{ route('siswa.index') }}">
                        Data Siswa
                    </a>
                    <a class="nav-link {{ request()->routeIs('kehadiran.create') ? 'active' : '' }}" href="{{ route('kehadiran.create') }}">
                        Input Kehadiran
                    </a>
                    <a class="nav-link {{ request()->routeIs('kehadiran.rekap') ? 'active' : '' }}" href="{{ route('kehadiran.rekap') }}">
                        Rekap &amp; PDF
                    </a>
                </nav>
            </div>

            <div class="sikas-sidebar-footer">
                <form action="{{ route('logout') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin keluar dari sistem?')">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger w-100">
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <div class="sikas-main">
            <header class="sikas-topbar">
                <div class="sikas-topbar-left">
                    <button class="btn btn-outline-light btn-sm" type="button" id="btnToggleSidebar" title="Buka/Tutup Menu">
                        &#9776;
                    </button>
                    <span style="font-weight: 700; font-size: 15px; color: #ffffff;">SMK NEGERI 1 BARUMUN</span>
                </div>

                <div class="sikas-topbar-right">
                    <div style="font-size: 13px; font-weight: 600; color: #ffffff;">{{ auth()->user()->name }}</div>
                    <span class="badge" style="background: #38bdf8; color: #0f172a; text-transform: uppercase;">
                        {{ auth()->user()->role }}
                    </span>
                </div>
            </header>

            <main class="sikas-content">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul style="margin: 0; padding-left: 18px;">
                            @foreach($errors->all() as$error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
    @else
    <main style="min-height: 100vh; display: flex; flex-direction: column; justify-content: center; padding: 28px 16px;">
        @if(session('success'))
            <div class="alert alert-success" style="max-width: 480px; width: 100%; margin: 0 auto 14px;">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger" style="max-width: 480px; width: 100%; margin: 0 auto 14px;">{{ session('error') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger" style="max-width: 480px; width: 100%; margin: 0 auto 14px;">
                <ul style="margin: 0; padding-left: 18px;">
                    @foreach($errors->all() as$error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
    @endauth

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    @auth
    <script>
        $('#btnToggleSidebar').on('click', function () {
            $('#sidebarMenu').toggleClass('collapsed');
        });
    </script>
    @endauth
    @stack('scripts')
</body>
</html>