@extends('layouts.app')

@section('title', 'Edit Siswa - SMK NEGERI 1 BARUMUN')

@section('content')
<div style="margin-bottom: 16px;">
    <h3 style="margin: 0; font-weight: 700;">Edit Siswa</h3>
    <small style="color: #38bdf8;">SMK NEGERI 1 BARUMUN • Perbarui Data Peserta Didik</small>
</div>

<div class="card" style="max-width: 660px;">
    <div class="card-header">Form Edit Data Siswa</div>
    <div class="card-body">
        <form action="{{ route('siswa.update', $siswa->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 14px;">
                <label for="nis" style="display: block; margin-bottom: 6px; font-weight: 600;">NIS</label>
                <input type="text" id="nis" name="nis" class="form-control w-100"
                       value="{{ old('nis', $siswa->nis) }}" required>
            </div>

            <div style="margin-bottom: 14px;">
                <label for="nama" style="display: block; margin-bottom: 6px; font-weight: 600;">Nama Siswa</label>
                <input type="text" id="nama" name="nama" class="form-control w-100"
                       value="{{ old('nama', $siswa->nama) }}" required>
            </div>

            <div style="margin-bottom: 14px;">
                <label for="jenis_kelamin" style="display: block; margin-bottom: 6px; font-weight: 600;">Jenis Kelamin</label>
                <select id="jenis_kelamin" name="jenis_kelamin" class="form-select w-100" required>
                    <option value="">-- Pilih --</option>
                    <option value="L" {{ old('jenis_kelamin', $siswa->jenis_kelamin) === 'L' ? 'selected' : '' }}>Laki-laki (L)</option>
                    <option value="P" {{ old('jenis_kelamin', $siswa->jenis_kelamin) === 'P' ? 'selected' : '' }}>Perempuan (P)</option>
                </select>
            </div>

            <div style="margin-bottom: 14px;">
                <label for="kelas_id" style="display: block; margin-bottom: 6px; font-weight: 600;">Kelas</label>
                <select id="kelas_id" name="kelas_id" class="form-select w-100" required>
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($kelasList as $k)
                        <option value="{{ $k->id }}" {{ (string) old('kelas_id', $siswa->kelas_id) === (string) $k->id ? 'selected' : '' }}>
                            {{ $k->nama_kelas }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom: 18px;">
                <label for="alamat" style="display: block; margin-bottom: 6px; font-weight: 600;">Alamat</label>
                <textarea id="alamat" name="alamat" rows="3" class="form-control w-100"
                          style="resize: vertical; min-height: 84px;"
                          placeholder="Masukkan alamat siswa (opsional)">{{ old('alamat', $siswa->alamat) }}</textarea>
            </div>

            <div style="display: flex; align-items: center; gap: 10px;">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('siswa.index') }}" class="btn btn-outline-light">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection