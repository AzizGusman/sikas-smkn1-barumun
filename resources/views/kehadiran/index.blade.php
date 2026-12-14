<?php
$kelasList = $kelasList ?? collect();
$siswaList = $siswaList ?? collect();
$kelasId = $kelasId ?? '';
$tanggal = $tanggal ?? date('Y-m-d');
$existingStatus = $existingStatus ?? [];
$existingKeterangan = $existingKeterangan ?? [];
$no = 1;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Kehadiran - SIKAS SMK NEGERI 1 BARUMUN</title>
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
        .row-filter { display: flex; flex-wrap: wrap; gap: 12px; align-items: flex-end; }
        label { display: block; font-size: 12.5px; color: #cbd5e1; margin-bottom: 5px; }
        input, select {
            padding: 9px 12px; border-radius: 10px;
            border: 1px solid rgba(148, 163, 184, 0.35); background: #0f172a; color: #f8fafc; font-size: 13.5px;
        }
        .btn { padding: 10px 16px; border-radius: 10px; font-size: 13px; font-weight: 600; border: none; cursor: pointer; color: #fff; background: #2563eb; }
        .btn-logout { background: rgba(220, 38, 38, 0.2); color: #fca5a5; border: 1px solid rgba(248, 113, 113, 0.5); padding: 8px 13px; }
        .btn-logout:hover { background: #dc2626; color: #fff; }
        table { width: 100%; border-collapse: collapse; font-size: 13.5px; margin-top: 12px; }
        th, td { padding: 10px 12px; text-align: left; border-bottom: 1px solid rgba(148, 163, 184, 0.16); }
        th { color: #93c5fd; }
    </style>
</head>
<body>
<div class="wrap">
    <div class="card header-row">
        <div>
            <h2 style="margin: 0;">Input Kehadiran Siswa • SMK NEGERI 1 BARUMUN</h2>
            <div style="font-size: 13px; color: #38bdf8; margin-top: 4px;">Catat atau perbarui kehadiran Hadir, Izin, Sakit, atau Alpa</div>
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
        <a href="<?php echo e(route('kehadiran.index')); ?>" class="active">Input Kehadiran</a>
        <a href="<?php echo e(route('rekap.index')); ?>">Rekap &amp; PDF</a>
        <a href="<?php echo e(route('rekap.pdf')); ?>" target="_blank" style="background: #dc2626;">Export PDF</a>
    </div>

    <div class="card">
        <form method="GET" action="<?php echo e(route('kehadiran.index')); ?>" class="row-filter">
            <div>
                <label for="kelas_id">Pilih Kelas</label>
                <select name="kelas_id" id="kelas_id" onchange="this.form.submit()">
                    <?php foreach ($kelasList as $k) { ?>
                        <option value="<?php echo e($k->id); ?>" <?php echo (string) $kelasId === (string) $k->id ? 'selected' : ''; ?>>
                            <?php echo e($k->nama_kelas); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div>
                <label for="tanggal">Tanggal</label>
                <input type="date" name="tanggal" id="tanggal" value="<?php echo e($tanggal); ?>" onchange="this.form.submit()">
            </div>
        </form>
    </div>

    <div class="card">
        <form method="POST" action="<?php echo e(route('kehadiran.store')); ?>">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="tanggal" value="<?php echo e($tanggal); ?>">
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Status Kehadiran</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($siswaList) > 0) { ?>
                            <?php foreach ($siswaList as $s) { ?>
                            <?php
                            $sid = (string) $s->id;
                            $curStatus = $existingStatus[$sid] ?? 'Hadir';
                            $curKet = $existingKeterangan[$sid] ?? '';
                            ?>
                            <tr>
                                <td><?php echo e($no++); ?></td>
                                <td><?php echo e($s->nis ?? '-'); ?></td>
                                <td><?php echo e($s->nama); ?></td>
                                <td>
                                    <select name="status[<?php echo e($s->id); ?>]">
                                        <option value="Hadir" <?php echo $curStatus === 'Hadir' ? 'selected' : ''; ?>>Hadir</option>
                                        <option value="Izin" <?php echo $curStatus === 'Izin' ? 'selected' : ''; ?>>Izin</option>
                                        <option value="Sakit" <?php echo $curStatus === 'Sakit' ? 'selected' : ''; ?>>Sakit</option>
                                        <option value="Alpa" <?php echo $curStatus === 'Alpa' ? 'selected' : ''; ?>>Alpa</option>
                                    </select>
                                </td>
                                <td>
                                    <input type="text" name="keterangan[<?php echo e($s->id); ?>]" value="<?php echo e($curKet); ?>" placeholder="Opsional">
                                </td>
                            </tr>
                            <?php } ?>
                        <?php } else { ?>
                            <tr><td colspan="5" style="text-align: center;">Tidak ada siswa pada kelas terpilih.</td></tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            <div style="margin-top: 14px;">
                <button type="submit" class="btn">Simpan Kehadiran</button>
            </div>
        </form>
    </div>
</div>
</body>
</html>