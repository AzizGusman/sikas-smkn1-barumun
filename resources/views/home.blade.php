<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - SMK NEGERI 1 BARUMUN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
            color: #f8fafc;
            font-family: 'Segoe UI', system-ui, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .hero-card {
            background: rgba(255, 255, 255, 0.07);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 20px;
        }
        .logo-img {
            max-width: 130px;
            filter: drop-shadow(0 8px 16px rgba(37, 99, 235, 0.4));
        }
        .btn-enter {
            background: linear-gradient(45deg, #2563eb, #1d4ed8);
            border: none;
            transition: all 0.3s ease;
        }
        .btn-enter:hover {
            transform: translateY(-3px) scale(1.03);
            box-shadow: 0 10px 20px rgba(37, 99, 235, 0.4);
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center text-center">
            <div class="col-md-7">
                <div class="hero-card p-5 shadow-lg">
                    <img src="{{ asset('img/logo-smk.png') }}" alt="Logo SMK" class="logo-img mb-4">
                    <h1 class="fw-bold mb-2">SMK NEGERI 1 BARUMUN</h1>
                    <p class="text-info tracking-wider mb-4 small fw-semibold">SISTEM INFORMASI KEHADIRAN SISWA (SIKAS)</p>
                    <p class="text-secondary mb-5">Selamat datang di portal absensi terpadu siswa SMK Negeri 1 Barumun. Silakan masuk untuk mengelola data kelas, siswa, dan rekapitulasi kehadiran.</p>
                    <div class="d-flex justify-content-center gap-3">
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn btn-enter btn-lg text-white px-5 py-3 fw-semibold">Buka Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-enter btn-lg text-white px-5 py-3 fw-semibold">Masuk Portal</a>
                            <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg px-4 py-3 fw-semibold">Daftar Akun</a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>