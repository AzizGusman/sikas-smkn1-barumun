<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kehadiran Siswa</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222; }
        h2 { text-align: center; margin-bottom: 4px; }
        .meta { text-align: center; margin-bottom: 16px; font-size: 11px; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #444; padding: 6px 8px; text-align: left; }
        th { background-color: #f0f0f0; }
    </style>
</head>
<body>
    <h2>LAPORAN KEHADIRAN SISWA</h2>
    <div class="meta">
        Kelas: <strong>{{ $kelas->nama_kelas ?? 'Semua Kelas' }}</strong> |
        Periode: <strong>{{ $tanggalMulai }}</strong> s/d <strong>{{ $tanggalSelesai }}</strong>
    </div>

    <table>
        <thead>
            <tr>
                <th width="35">No</th>
                <th>Tanggal</th>
                <th>NIS</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Status</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $i => $row)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $row->tanggal }}</td>
                <td>{{ $row->siswa->nis ?? '-' }}</td>
                <td>{{ $row->siswa->nama ?? '-' }}</td>
                <td>{{ $row->siswa->kelas->nama_kelas ?? '-' }}</td>
                <td>{{ $row->status }}</td>
                <td>{{ $row->keterangan ?? '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center;">Tidak ada data kehadiran.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>