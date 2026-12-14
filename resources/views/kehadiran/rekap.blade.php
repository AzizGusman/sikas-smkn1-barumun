@extends('layouts.app')

@section('title', 'Rekapitulasi Kehadiran - SMK NEGERI 1 BARUMUN')

@section('content')
@php
    $kelasList = $kelasList ?? collect();
    $siswaList = $siswaList ?? collect();
    $kehadiranList = $kehadiranList ?? collect();
    $ringkasan = $ringkasan ?? [
        'Hadir' => $kehadiranList->where('status', 'Hadir')->count(),
        'Izin'  => $kehadiranList->where('status', 'Izin')->count(),
        'Sakit' => $kehadiranList->where('status', 'Sakit')->count(),
        'Alpa'  => $kehadiranList->where('status', 'Alpa')->count(),
    ];
    $selectedKelas = (string) request('kelas_id', '');
    $selectedSiswa = (string) request('siswa_id', '');
    $selectedStatus = (string) request('status', '');
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h3 class="mb-0 fw-bold">Rekapitulasi Kehadiran</h3>
        <small class="text-info">SMK NEGERI 1 BARUMUN • Filter Data &amp; Cetak PDF</small>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('kehadiran.pdf', request()->query()) }}" target="_blank" class="btn btn-danger">
            Cetak Laporan PDF
        </a>
        @if(\Illuminate\Support\Facades\Route::has('kehadiran.export.all.pdf'))
            <a href="{{ route('kehadiran.export.all.pdf') }}" target="_blank" class="btn btn-outline-light">
                Cetak Semua PDF
            </a>
        @endif
    </div>
</div>

<div class="row g-2 mb-3">
    <div class="col-6 col-md-3">
        <div class="card p-3 mb-0">
            <div class="small text-success fw-semibold">Hadir</div>
            <div class="fs-4 fw-bold">{{ $ringkasan['Hadir'] ?? 0 }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card p-3 mb-0">
            <div class="small text-info fw-semibold">Izin</div>
            <div class="fs-4 fw-bold">{{ $ringkasan['Izin'] ?? 0 }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card p-3 mb-0">
            <div class="small text-warning fw-semibold">Sakit</div>
            <div class="fs-4 fw-bold">{{ $ringkasan['Sakit'] ?? 0 }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card p-3 mb-0">
            <div class="small text-danger fw-semibold">Alpa</div>
            <div class="fs-4 fw-bold">{{ $ringkasan['Alpa'] ?? 0 }}</div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">Filter Rekap Kehadiran</div>
    <div class="card-body">
        <form method="GET" action="{{ route('kehadiran.rekap') }}" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label for="kelas_id" class="form-label small fw-semibold">Kelas</label>
                <select name="kelas_id" id="kelas_id" class="form-select">
                    <option value="">-- Semua Kelas --</option>
                    @foreach($kelasList as $k)
                        <option value="{{ $k->id }}" {{ $selectedKelas === (string) $k->id ? 'selected' : '' }}>
                            {{ $k->nama_kelas }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label for="siswa_id" class="form-label small fw-semibold">Siswa</label>
                <select name="siswa_id" id="siswa_id" class="form-select">
                    <option value="">-- Semua Siswa --</option>
                    @foreach($siswaList as $s)
                        <option value="{{ $s->id }}" {{ $selectedSiswa === (string) $s->id ? 'selected' : '' }}>
                            {{ $s->nis }} - {{ $s->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <label for="status" class="form-label small fw-semibold">Status</label>
                <select name="status" id="status" class="form-select">
                    <option value="">-- Semua --</option>
                    @foreach(['Hadir', 'Izin', 'Sakit', 'Alpa'] as $st)
                        <option value="{{ $st }}" {{ $selectedStatus === $st ? 'selected' : '' }}>
                            {{ $st }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <label for="tanggal_mulai" class="form-label small fw-semibold">Dari Tanggal</label>
                <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control"
                       value="{{ request('tanggal_mulai') }}">
            </div>

            <div class="col-md-2">
                <label for="tanggal_selesai" class="form-label small fw-semibold">Sampai Tanggal</label>
                <input type="date" name="tanggal_selesai" id="tanggal_selesai" class="form-control"
                       value="{{ request('tanggal_selesai') }}">
            </div>

            <div class="col-12 d-flex gap-2 mt-3">
                <button type="submit" class="btn btn-primary">Terapkan Filter</button>
                <a href="{{ route('kehadiran.rekap') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">Data Rekapitulasi Kehadiran</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Tanggal</th>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kehadiranList as $index => $item)
                        @php
                            $badgeStyle = match($item->status) {
                                'Hadir' => 'background:#16a34a;color:#ffffff;',
                                'Izin'  => 'background:#0284c7;color:#ffffff;',
                                'Sakit' => 'background:#eab308;color:#0f172a;',
                                'Alpa'  => 'background:#dc2626;color:#ffffff;',
                                default => 'background:#475569;color:#ffffff;',
                            };
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->tanggal }}</td>
                            <td>{{ $item->siswa->nis ?? '-' }}</td>
                            <td>{{ $item->siswa->nama ?? '-' }}</td>
                            <td>{{ $item->siswa->kelas->nama_kelas ?? '-' }}</td>
                            <td>
                                <span class="badge" style="{{ $badgeStyle }}">{{ $item->status }}</span>
                            </td>
                            <td>{{ $item->keterangan ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Belum ada data kehadiran sesuai filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection