<?php
$user = auth()->user();
$role = $user->role ?? 'guru';
$isAdmin = strtolower((string) $role) === 'admin';
$userName = $user->name ?? ($user->username ?? 'Pengguna');
$kelasList = $kelasList ?? collect();
$siswaList = $siswaList ?? collect();
$selectedSiswa = $selectedSiswa ?? null;
$totalKelas = $totalKelas ?? (is_countable($kelasList) ? count($kelasList) : 0);
$totalSiswa = $totalSiswa ?? (is_countable($siswaList) ? count($siswaList) : 0);
$rekap = $rekap ?? ['Hadir' => 0, 'Izin' => 0, 'Sakit' => 0, 'Alpa' => 0];
$chartData = $chartData ?? [$rekap['Hadir'] ?? 0, $rekap['Izin'] ?? 0, $rekap['Sakit'] ?? 0, $rekap['Alpa'] ?? 0];
$selectedKelasId = (string) ($kelasId ?? request('kelas_id', ''));
$selectedSiswaId = (string) ($siswaId ?? request('siswa_id', ''));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard SIKAS - SMK NEGERI 1 BARUMUN</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh; font-family: system-ui, -apple-system, sans-serif;
            color: #f8fafc; background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%); padding: 24px;
        }
        .wrap { max-width: 1180px; margin: 0 auto; }
        .topbar, .card {
            background: rgba(15, 23, 42, 0.78); border: 1px solid rgba(148, 163, 184, 0.25);
            backdrop-filter: blur(12px); border-radius: 16px; padding: 18px 20px; margin-bottom: 16px;
        }
        .topbar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; }
        .user-box { display: flex; align-items: center; gap: 14px; flex-wrap: wrap; }
        .nav { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 16px; }
        .nav a {
            text-decoration: none; color: #f8fafc; background: rgba(15, 23, 42, 0.72);
            border: 1px solid rgba(148, 163, 184, 0.28); padding: 9px 14px; border-radius: 10px; font-size: 13px; font-weight: 600;
        }
        .nav a.active, .nav a:hover { background: #2563eb; border-color: #60a5fa; }
        .badge {
            display: inline-block; margin-top: 4px; padding: 3px 10px; border-radius: 999px;
            font-size: 11px; font-weight: 700; text-transform: uppercase;
            background: rgba(56, 189, 248, 0.2); color: #7dd3fc; border: 1px solid rgba(56, 189, 248, 0.45);
        }
        .filter-form { display: flex; flex-wrap: wrap; align-items: flex-end; gap: 12px; }
        .field { flex: 1 1 220px; min-width: 190px; }
        label { display: block; font-size: 12.5px; color: #cbd5e1; margin-bottom: 6px; }
        select {
            width: 100%; padding: 10px 12px; border-radius: 10px;
            border: 1px solid rgba(148, 163, 184, 0.35); background: #0f172a; color: #f8fafc; font-size: 13.5px;
        }
        .btn {
            display: inline-block; padding: 10px 15px; border-radius: 10px; font-size: 13px; font-weight: 600;
            text-decoration: none; cursor: pointer; border: 1px solid transparent;
        }
        .btn-primary { background: #2563eb; color: #fff; }
        .btn-success { background: #16a34a; color: #fff; }
        .btn-logout { background: rgba(220, 38, 38, 0.2); color: #fca5a5; border-color: rgba(248, 113, 113, 0.5); padding: 8px 13px; }
        .btn-logout:hover { background: #dc2626; color: #fff; }
        .btn-outline { background: transparent; color: #e2e8f0; border-color: rgba(148, 163, 184, 0.4); }
        .grid-2 { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px; margin-bottom: 16px; }
        .grid-4 { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; margin-bottom: 16px; }
        .grid-main { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 16px; }
        .stat-label { font-size: 13px; font-weight: 600; color: #cbd5e1; }
        .stat-value { font-size: 30px; font-weight: 700; color: #fff; margin: 6px 0; }
        .stat-sub { font-size: 12px; color: #94a3b8; }
        table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
        th, td { padding: 10px 12px; text-align: left; border-bottom: 1px solid rgba(148, 163, 184, 0.16); }
        th { color: #93c5fd; }
    </style>
</head>
<body>
<div class="wrap">
    <div class="topbar">
        <div>
            <h1 style="margin: 0; font-size: 22px; font-weight: 700;">SIKAS • Dashboard Kehadiran</h1>
            <div style="font-size: 13px; color: #38bdf8; margin-top: 4px;">SMK NEGERI 1 BARUMUN • Sistem Informasi Kehadiran Siswa</div>
        </div>
        <div class="user-box">
            <div style="text-align: right; font-size: 13px;">
                <div>Login sebagai: <strong><?php echo e($userName); ?></strong></div>
                <span class="badge">Role: <?php echo e($role); ?></span>
            </div>
            <form method="POST" action="<?php echo e(route('logout')); ?>" style="margin: 0;">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-logout">Logout</button>
            </form>
        </div>
    </div>

    <div class="nav">
        <a href="<?php echo e(route('dashboard')); ?>" class="active">Dashboard</a>
        <a href="<?php echo e(route('kelas.index')); ?>">Data Kelas</a>
        <a href="<?php echo e(route('siswa.index')); ?>">Data Siswa</a>
        <a href="<?php echo e(route('kehadiran.index')); ?>">Input Kehadiran</a>
        <a href="<?php echo e(route('rekap.index')); ?>">Rekap &amp; PDF</a>
        <a href="<?php echo e(route('rekap.pdf', request()->only(['kelas_id', 'siswa_id']))); ?>" target="_blank" style="background: #dc2626; border-color: #f87171;">Export PDF</a>
    </div>

    <?php if ($isAdmin) { ?>
    <div class="card" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
        <div>
            <strong>Kelola Data Master (Admin)</strong>
            <div style="font-size: 12.5px; color: #cbd5e1;">Tambah atau kelola data kelas dan siswa SMK Negeri 1 Barumun.</div>
        </div>
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="<?php echo e(route('kelas.index')); ?>" class="btn btn-primary">+ Kelola / Tambah Kelas</a>
            <a href="<?php echo e(route('siswa.index')); ?>" class="btn btn-success">+ Kelola / Tambah Siswa</a>
        </div>
    </div>
    <?php } ?>

    <div class="card">
        <form method="GET" action="<?php echo e(route('dashboard')); ?>" class="filter-form">
            <div class="field">
                <label for="kelas_id">Filter Kelas</label>
                <select name="kelas_id" id="kelas_id" onchange="this.form.submit()">
                    <option value=""><?php echo e($isAdmin ? '-- Semua Kelas --' : '-- Semua Kelas Saya --'); ?></option>
                    <?php foreach ($kelasList as $k) { ?>
                        <option value="<?php echo e($k->id); ?>" <?php echo $selectedKelasId === (string) $k->id ? 'selected' : ''; ?>>
                            <?php echo e($k->nama_kelas); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="field">
                <label for="siswa_id">Rekap per Siswa</label>
                <select name="siswa_id" id="siswa_id" onchange="this.form.submit()">
                    <option value="">-- Pilih Siswa Tertentu --</option>
                    <?php foreach ($siswaList as $s) { ?>
                        <option value="<?php echo e($s->id); ?>" <?php echo $selectedSiswaId === (string) $s->id ? 'selected' : ''; ?>>
                            <?php echo e($s->nis ?? '-'); ?> - <?php echo e($s->nama); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div style="display: flex; gap: 8px;">
                <button type="submit" class="btn btn-primary">Terapkan</button>
                <a href="<?php echo e(route('dashboard')); ?>" class="btn btn-outline">Reset</a>
            </div>
        </form>
    </div>

    <div class="grid-2">
        <div class="card">
            <div class="stat-label">Total Kelas Terpantau</div>
            <div class="stat-value"><?php echo e($totalKelas); ?></div>
            <div class="stat-sub"><?php echo e($isAdmin ? 'Seluruh kelas di sekolah' : 'Kelas yang diampu'); ?></div>
        </div>
        <div class="card">
            <div class="stat-label">Total Siswa Terpantau</div>
            <div class="stat-value"><?php echo e($totalSiswa); ?></div>
            <div class="stat-sub">Data siswa aktif</div>
        </div>
    </div>

    <div class="grid-4">
        <div class="card">
            <div class="stat-label" style="color: #4ade80;">Hadir</div>
            <div class="stat-value"><?php echo e($rekap['Hadir'] ?? 0); ?></div>
        </div>
        <div class="card">
            <div class="stat-label" style="color: #38bdf8;">Izin</div>
            <div class="stat-value"><?php echo e($rekap['Izin'] ?? 0); ?></div>
        </div>
        <div class="card">
            <div class="stat-label" style="color: #facc15;">Sakit</div>
            <div class="stat-value"><?php echo e($rekap['Sakit'] ?? 0); ?></div>
        </div>
        <div class="card">
            <div class="stat-label" style="color: #f87171;">Alpa</div>
            <div class="stat-value"><?php echo e($rekap['Alpa'] ?? 0); ?></div>
        </div>
    </div>

    <div class="grid-main">
        <div class="card">
            <div style="font-weight: 700; margin-bottom: 12px;">Grafik Kehadiran</div>
            <div style="position: relative; height: 240px;">
                <canvas id="diagramKehadiran"></canvas>
            </div>
        </div>
        <div class="card">
            <div style="font-weight: 700; margin-bottom: 12px;">
                <?php echo e($selectedSiswa ? 'Rekap Siswa: ' . $selectedSiswa->nama : 'Ringkasan Status Kehadiran'); ?>
            </div>
            <table>
                <thead>
                    <tr><th>Status</th><th>Jumlah</th></tr>
                </thead>
                <tbody>
                    <tr><td>Hadir</td><td><?php echo e($rekap['Hadir'] ?? 0); ?></td></tr>
                    <tr><td>Izin</td><td><?php echo e($rekap['Izin'] ?? 0); ?></td></tr>
                    <tr><td>Sakit</td><td><?php echo e($rekap['Sakit'] ?? 0); ?></td></tr>
                    <tr><td>Alpa</td><td><?php echo e($rekap['Alpa'] ?? 0); ?></td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
(function () {
    var el = document.getElementById('diagramKehadiran');
    if (!el || typeof Chart === 'undefined') return;
    new Chart(el.getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: ['Hadir', 'Izin', 'Sakit', 'Alpa'],
            datasets: [{
                data: <?php echo json_encode($chartData); ?>,
                backgroundColor: ['#16a34a', '#38bdf8', '#facc15', '#ef4444'],
                borderColor: 'rgba(15, 23, 42, 0.85)',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom', labels: { color: '#f8fafc' } } }
        }
    });
})();
</script>
</body>
</html>