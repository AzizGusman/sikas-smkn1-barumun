<?php
$kelasList = $kelasList ?? collect();
$siswaList = $siswaList ?? collect();
$rows = $rows ?? collect();
$rekap = $rekap ?? ['Hadir' => 0, 'Izin' => 0, 'Sakit' => 0, 'Alpa' => 0];
$kelasId = (string) ($kelasId ?? '');
$siswaId = (string) ($siswaId ?? '');
$no = 1;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap &amp; PDF - SIKAS SMK NEGERI 1 BARUMUN</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh; font-family: system-ui, sans-serif;
            color: #f8fafc; background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%); padding: 24px;
        }
        .wrap { max-width: 1120px; margin: 0 auto; }
        .card {
            background: rgba(15, 23, 42, 0.78); border: 1px solid rgba(148, 163, 184, 0.25);
            border-radius: 16px; padding: 18px 20px; margin-bottom: 16px;
        }
        .header-row { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; }
        .nav { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 16px; }
        .nav a {
            text-decoration: none; color: #f8fafc; background: rgba(15, 23, 42, 0.72);
            border: 1px solid rgba(148, 163, 184, 0.28); padding: 9px 14px; border-radius: 10px; font-size: 13px; font-weight: 600;
        }
        .nav a.active, .nav a:hover { background: #2563eb; border-color: #60a5fa; }
        .filter-row { display: flex; flex-wrap: wrap; gap: 12px; align-items: flex-end; }
        label { display: block; font-size: 12.5px; color: #cbd5e1; margin-bottom: 5px; }
        select { padding: 9px 12px; border-radius: 10px; border: 1px solid rgba(148, 163, 184, 0.35); background: #0f172a; color: #f8fafc; font-size: 13.5px; }
        .btn { display: inline-block; padding: 9px 14px; border-radius: 10px; font-size: 13px; font-weight: 600; text-decoration: none; border: none; cursor: pointer; color: #fff; }
        .btn-primary { background: #2563eb; }
        .btn-danger { background: #dc2626; }
        .btn-logout { background: rgba(220, 38, 38, 0.2); color: #fca5a5; border: 1px solid rgba(248, 113, 113, 0.5); padding: 8px 13px; }
        .btn-logout:hover { background: #dc2626; color: #fff; }
        table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
        th, td { padding: 10px 12px; text-align: left; border-bottom: 1px solid rgba(148, 163, 184, 0.16); }
        th { color: #93c5fd; }
    </style>
</head>
<body>
<div class="wrap">
    <div class="card header-row">
        <div>
            <h2 style="margin: 0;">Rekap &amp; Export PDF • SMK NEGERI 1 BARUMUN</h2>
            <div style="font-size: 13px; color: #38bdf8; margin-top: 4px;">Hadir: <?php echo e($rekap['Hadir']); ?> • Izin: <?php echo e($rekap['Izin']); ?> • Sakit: <?php echo e($rekap['Sakit']); ?> • Alpa: <?php echo e($rekap['Alpa']); ?></div>
        </div>
        <form method="POST" action="<?php echo e(route('logout')); ?>" style="margin: 0;">
            <?php echo csrf_field(); ?>
            <button type="submit" class="btn btn-logout">Logout</button>
        </form>
    </div>

    <div class="nav">
        <a href="<?php echo e(route('dashboard')); ?>">Dashboard</a>
        <a href="<?php echo e(route('kelas.index')); ?>">Data Kelas</a>
        <a href="<?php echo e(route('siswa.index')); ?>">Data Siswa</a>
        <a href="<?php echo e(route('kehadiran.index')); ?>">Input Kehadiran</a>
        <a href="<?php echo e(route('rekap.index')); ?>" class="active">Rekap &amp; PDF</a>
        <a href="<?php echo e(route('rekap.pdf', request()->only(['kelas_id', 'siswa_id']))); ?>" target="_blank" style="background: #dc2626;">Export PDF</a>
    </div>

    <div class="card">
        <form method="GET" action="<?php echo e(route('rekap.index')); ?>" class="filter-row">
            <div>
                <label for="kelas_id">Kelas</label>
                <select name="kelas_id" id="kelas_id">
                    <option value="">-- Semua Kelas --</option>
                    <?php foreach ($kelasList as $k) { ?>
                        <option value="<?php echo e($k->id); ?>" <?php echo $kelasId === (string) $k->id ? 'selected' : ''; ?>><?php echo e($k->nama_kelas); ?></option>
                    <?php } ?>
                </select>
            </div>
            <div>
                <label for="siswa_id">Siswa</label>
                <select name="siswa_id" id="siswa_id">
                    <option value="">-- Semua Siswa --</option>
                    <?php foreach ($siswaList as $s) { ?>
                        <option value="<?php echo e($s->id); ?>" <?php echo $siswaId === (string) $s->id ? 'selected' : ''; ?>><?php echo e($s->nama); ?></option>
                    <?php } ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="<?php echo e(route('rekap.pdf', request()->only(['kelas_id', 'siswa_id']))); ?>" target="_blank" class="btn btn-danger">Cetak / Download PDF</a>
        </form>
    </div>

    <div class="card">
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($rows) > 0) { ?>
                        <?php foreach ($rows as $r) { ?>
                        <tr>
                            <td><?php echo e($no++); ?></td>
                            <td><?php echo e($r->tanggal ?? ($r->tgl ?? '-')); ?></td>
                            <td><?php echo e($r->nis_siswa ?? '-'); ?></td>
                            <td><?php echo e($r->nama_siswa ?? '-'); ?></td>
                            <td><?php echo e($r->nama_kelas ?? '-'); ?></td>
                            <td><?php echo e($r->status ?? '-'); ?></td>
                            <td><?php echo e($r->keterangan ?? '-'); ?></td>
                        </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr><td colspan="7" style="text-align: center;">Belum ada data kehadiran tercatat.</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>