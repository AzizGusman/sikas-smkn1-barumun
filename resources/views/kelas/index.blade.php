<?php
$kelasList = $kelasList ?? collect();
$guruList = $guruList ?? collect();
$isAdmin = $isAdmin ?? false;
$no = 1;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kelas - SIKAS SMK NEGERI 1 BARUMUN</title>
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
        .grid-form { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 12px; margin-bottom: 12px; }
        label { display: block; font-size: 12.5px; color: #cbd5e1; margin-bottom: 5px; }
        input, select {
            width: 100%; padding: 9px 12px; border-radius: 10px;
            border: 1px solid rgba(148, 163, 184, 0.35); background: #0f172a; color: #f8fafc; font-size: 13.5px;
        }
        .btn { padding: 9px 14px; border-radius: 10px; font-size: 13px; font-weight: 600; border: none; cursor: pointer; color: #fff; }
        .btn-primary { background: #2563eb; }
        .btn-danger { background: #dc2626; padding: 6px 10px; font-size: 12px; }
        .btn-logout { background: rgba(220, 38, 38, 0.2); color: #fca5a5; border: 1px solid rgba(248, 113, 113, 0.5); padding: 8px 13px; }
        .btn-logout:hover { background: #dc2626; color: #fff; }
        table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
        th, td { padding: 10px 12px; text-align: left; border-bottom: 1px solid rgba(148, 163, 184, 0.16); }
        th { color: #93c5fd; }
        .alert { padding: 12px 14px; border-radius: 10px; background: rgba(22, 163, 74, 0.22); border: 1px solid #4ade80; margin-bottom: 14px; }
    </style>
</head>
<body>
<div class="wrap">
    <div class="card header-row">
        <div>
            <h2 style="margin: 0;">Data Kelas • SMK NEGERI 1 BARUMUN</h2>
            <div style="font-size: 13px; color: #38bdf8; margin-top: 4px;">Kelola kelas &amp; guru pengampu</div>
        </div>
        <form method="POST" action="<?php echo e(route('logout')); ?>" style="margin: 0;">
            <?php echo csrf_field(); ?>
            <button type="submit" class="btn btn-logout">Logout</button>
        </form>
    </div>

    <div class="nav">
        <a href="<?php echo e(route('dashboard')); ?>">Dashboard</a>
        <a href="<?php echo e(route('kelas.index')); ?>" class="active">Data Kelas</a>
        <a href="<?php echo e(route('siswa.index')); ?>">Data Siswa</a>
        <a href="<?php echo e(route('kehadiran.index')); ?>">Input Kehadiran</a>
        <a href="<?php echo e(route('rekap.index')); ?>">Rekap &amp; PDF</a>
        <a href="<?php echo e(route('rekap.pdf')); ?>" target="_blank" style="background: #dc2626;">Export PDF</a>
    </div>

    <?php if (session('success')) { ?>
        <div class="alert"><?php echo e(session('success')); ?></div>
    <?php } ?>

    <?php if ($isAdmin) { ?>
    <div class="card">
        <h3 style="margin: 0 0 12px; font-size: 16px;">+ Tambah Kelas Baru</h3>
        <form method="POST" action="<?php echo e(route('kelas.store')); ?>">
            <?php echo csrf_field(); ?>
            <div class="grid-form">
                <div>
                    <label for="kode_kelas">Kode Kelas</label>
                    <input type="text" name="kode_kelas" id="kode_kelas" placeholder="Contoh: X-TKJ-1">
                </div>
                <div>
                    <label for="nama_kelas">Nama Kelas *</label>
                    <input type="text" name="nama_kelas" id="nama_kelas" placeholder="Contoh: X Teknik Komputer dan Jaringan 1" required>
                </div>
                <div>
                    <label for="wali_kelas">Wali Kelas</label>
                    <input type="text" name="wali_kelas" id="wali_kelas" placeholder="Nama wali kelas">
                </div>
                <?php if (count($guruList) > 0) { ?>
                <div>
                    <label for="guru_id">Hubungkan ke Akun Guru</label>
                    <select name="guru_id" id="guru_id">
                        <option value="">-- Pilih Guru --</option>
                        <?php foreach ($guruList as $g) { ?>
                            <option value="<?php echo e($g->id); ?>"><?php echo e($g->name ?? ($g->username ?? 'Guru')); ?></option>
                        <?php } ?>
                    </select>
                </div>
                <?php } ?>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Kelas</button>
        </form>
    </div>
    <?php } ?>

    <div class="card">
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Kelas</th>
                        <th>Wali Kelas</th>
                        <?php if ($isAdmin) { ?><th>Aksi</th><?php } ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($kelasList) > 0) { ?>
                        <?php foreach ($kelasList as $k) { ?>
                        <tr>
                            <td><?php echo e($no++); ?></td>
                            <td><?php echo e($k->kode_kelas ?? '-'); ?></td>
                            <td><?php echo e($k->nama_kelas); ?></td>
                            <td><?php echo e($k->wali_kelas ?? '-'); ?></td>
                            <?php if ($isAdmin) { ?>
                            <td>
                                <form method="POST" action="<?php echo e(route('kelas.destroy', $k->id)); ?>" onsubmit="return confirm('Hapus kelas ini?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-danger">Hapus</button>
                                </form>
                            </td>
                            <?php } ?>
                        </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr><td colspan="<?php echo e($isAdmin ? 5 : 4); ?>" style="text-align: center;">Belum ada data kelas.</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>