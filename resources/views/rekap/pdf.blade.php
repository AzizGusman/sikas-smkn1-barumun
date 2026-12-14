<?php
$rows = $rows ?? collect();
$rekap = $rekap ?? ['Hadir' => 0, 'Izin' => 0, 'Sakit' => 0, 'Alpa' => 0];
$no = 1;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Kehadiran PDF - SMK NEGERI 1 BARUMUN</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111827; }
        h2, p { margin: 0 0 6px 0; text-align: center; }
        .ringkasan { margin: 12px 0; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #374151; padding: 6px 8px; text-align: left; }
        th { background: #e5e7eb; }
    </style>
</head>
<body>
    <h2>REKAP KEHADIRAN SISWA - SIKAS</h2>
    <p>SMK NEGERI 1 BARUMUN</p>
    <div class="ringkasan">
        Hadir: <?php echo e($rekap['Hadir']); ?> |
        Izin: <?php echo e($rekap['Izin']); ?> |
        Sakit: <?php echo e($rekap['Sakit']); ?> |
        Alpa: <?php echo e($rekap['Alpa']); ?>
    </div>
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
                <tr><td colspan="7" style="text-align: center;">Tidak ada data kehadiran.</td></tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>