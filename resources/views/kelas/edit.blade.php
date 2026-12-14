@extends('layouts.app')

@section('title', 'Edit Kelas - SMK NEGERI 1 BARUMUN')

@section('content')
<div class="card" style="max-width: 620px;">
    <div class="card-header">Edit Data Kelas</div>
    <div class="card-body">
        <form action="{{ route('kelas.update', $kelas->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 14px;">
                <label class="form-label" style="display: block; margin-bottom: 6px;">Kode Kelas</label>
                <input type="text" name="kode_kelas" class="form-control w-100"
                       value="{{ old('kode_kelas', $kelas->kode_kelas) }}" required>
            </div>

            <div style="margin-bottom: 14px;">
                <label class="form-label" style="display: block; margin-bottom: 6px;">Nama Kelas</label>
                <input type="text" name="nama_kelas" class="form-control w-100"
                       value="{{ old('nama_kelas', $kelas->nama_kelas) }}" required>
            </div>

            <div style="margin-bottom: 18px;">
                <label class="form-label" style="display: block; margin-bottom: 6px;">Hubungkan ke Akun Guru (Wali Kelas)</label>
                <select name="guru_id" class="form-select w-100">
                    <option value="">-- Pilih Guru Pengampu --</option>
                    @foreach($guruList as $g)
                        <option value="{{ $g->id }}" {{ (string) old('guru_id', $kelas->guru_id) === (string) $g->id ? 'selected' : '' }}>
                            {{ $g->name }} ({{ $g->username }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="display: flex; gap: 8px;">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('kelas.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection