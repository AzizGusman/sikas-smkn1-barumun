<?php
$siswaList = $siswaList ?? collect();
$kelasList = $kelasList ?? collect();
$isAdmin = $isAdmin ?? false;
$no = 1;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa - SIKAS SMK NEGERI 1 BARUMUN</title>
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
        .btn-success { background: #16a34a; }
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
            <h2 style="margin: 0;">Data Siswa • SMK NEGERI 1 BARUMUN</h2>
            <div style="font-size: 13px; color: #38bdf8; margin-top: 4px;">Kelola data siswa per kelas</div>
        </div>
        <form method="POST" action="<?php echo e(route('logout')); ?>" style="margin: 0;">
            <?php echo csrf_field(); ?>
            <button type="submit" class="btn btn-logout">Logout</button>
        </form>
    </div>

    <div class="nav">
        <a href="<?php echo e(route('dashboard')); ?>">Dashboard</a>
        <a href="<?php echo e(route('kelas.index')); ?>">Data Kelas</a>
        <a href="<?php echo e(route('siswa.index')); ?>" class="active">Data Siswa</a>
        <a href="<?php echo e(route('kehadiran.index')); ?>">Input Kehadiran</a>
        <a href="<?php echo e(route('rekap.index')); ?>">Rekap &amp; PDF</a>
        <a href="<?php echo e(route('rekap.pdf')); ?>" target="_blank" style="background: #dc2626;">Export PDF</a>
    </div>

    <?php if (session('success')) { ?>
        <div class="alert"><?php echo e(session('success')); ?></div>
    <?php } ?>

    <?php if ($isAdmin) { ?>
    <div class="card">
        <h3 style="margin: 0 0 12px; font-size: 16px;">+ Tambah Siswa Baru</h3>
        <form method="POST" action="<?php echo e(route('siswa.store')); ?>">
            <?php echo csrf_field(); ?>
            <div class="grid-form">
                <div>
                    <label for="nis">NIS</label>
                    <input type="text" name="nis" id="nis" placeholder="Contoh: 2026001">
                </div>
                <div>
                    <label for="nama">Nama Lengkap Siswa *</label>
                    <input type="text" name="nama" id="nama" placeholder="Nama siswa" required>
                </div>
                <div>
                    <label for="kelas_id">Kelas *</label>
                    <select name="kelas_id" id="kelas_id" required>
                        <option value="">-- Pilih Kelas --</option>
                        <?php foreach ($kelasList as $k) { ?>
                            <option value="<?php echo e($k->id); ?>"><?php echo e($k->nama_kelas); ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div>
                    <label for="jenis_kelamin">Jenis Kelamin</label>
                    <select name="jenis_kelamin" id="jenis_kelamin">
                        <option value="L">Laki-laki (L)</option>
                        <option value="P">Perempuan (P)</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-success">Simpan Siswa</button>
        </form>
    </div>
    <?php } ?>

    <div class="card">
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <?php if ($isAdmin) { ?><th>Aksi</th><?php } ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($siswaList) > 0) { ?>
                        <?php foreach ($siswaList as $s) { ?>
                        <tr>
                            <td><?php echo e($no++); ?></td>
                            <td><?php echo e($s->nis ?? '-'); ?></td>
                            <td><?php echo e($s->nama); ?></td>
                            <td><?php echo e($s->nama_kelas ?? '-'); ?></td>
                            <?php if ($isAdmin) { ?>
                            <td>
                                <form method="POST" action="<?php echo e(route('siswa.destroy', $s->id)); ?>" onsubmit="return confirm('Hapus siswa ini?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-danger">Hapus</button>
                                </form>
                            </td>
                            <?php } ?>
                        </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr><td colspan="<?php echo e($isAdmin ? 5 : 4); ?>" style="text-align: center;">Belum ada data siswa.</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>