@extends('layouts.app')

@section('title', 'Input Kehadiran')

@section('content')
<h3 class="mb-3">Pencatatan Kehadiran Siswa</h3>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('kehadiran.create') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label for="filter_kelas" class="form-label">Pilih Kelas</label>
                <select name="kelas_id" id="filter_kelas" class="form-select" onchange="this.form.submit()">
                    @foreach($kelasList as $k)
                        <option value="{{ $k->id }}" {{ $selectedKelasId == $k->id ? 'selected' : '' }}>
                            {{ $k->nama_kelas }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label for="filter_tanggal" class="form-label">Tanggal</label>
                <input type="date" name="tanggal" id="filter_tanggal" class="form-control" value="{{ $tanggal }}" onchange="this.form.submit()">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-secondary">Tampilkan</button>
            </div>
        </form>
    </div>
</div>

@if($selectedKelasId && $siswaList->count() > 0)
<form action="{{ route('kehadiran.store') }}" method="POST">
    @csrf
    <input type="hidden" name="kelas_id" value="{{ $selectedKelasId }}">
    <input type="hidden" name="tanggal" value="{{ $tanggal }}">

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="fw-semibold">Daftar Siswa ({{ $siswaList->count() }} siswa)</span>
                <button type="button" id="btnHadirSemua" class="btn btn-sm btn-success">
                    ✓ Set Hadir Semua
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="60">No</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th width="340">Status Kehadiran</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($siswaList as $index => $s)
                        @php
                            $currentStatus = $kehadiranExisting[$s->id]->status ?? 'Hadir';
                            $currentKet = $kehadiranExisting[$s->id]->keterangan ?? '';
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $s->nis }}</td>
                            <td>{{ $s->nama }}</td>
                            <td>
                                @foreach(['Hadir', 'Izin', 'Sakit', 'Alpa'] as $st)
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input status-radio" type="radio"
                                        name="absensi[{{ $s->id }}][status]"
                                        id="status_{{ $s->id }}_{{ $st }}"
                                        value="{{ $st }}"
                                        {{ $currentStatus === $st ? 'checked' : '' }}>
                                    <label class="form-check-label" for="status_{{ $s->id }}_{{ $st }}">{{ $st }}</label>
                                </div>
                                @endforeach
                            </td>
                            <td>
                                <input type="text" name="absensi[{{ $s->id }}][keterangan]" class="form-control form-control-sm ket-input" value="{{ $currentKet }}" placeholder="Opsional">
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <button type="submit" class="btn btn-primary mt-2">Simpan Kehadiran</button>
        </div>
    </div>
</form>
@else
<div class="alert alert-info">Tidak ada data siswa pada kelas yang dipilih.</div>
@endif
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        $('#btnHadirSemua').on('click', function () {
            $('input.status-radio[value="Hadir"]').prop('checked', true);
            $('.ket-input').val('');
        });
    });
</script>
@endpush