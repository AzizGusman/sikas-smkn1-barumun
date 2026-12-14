<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    private function ensureAdmin(): void
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Hanya admin yang dapat menambah, mengubah, atau menghapus data siswa.');
        }
    }

    public function index(Request $request)
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            $kelasList = Kelas::orderBy('nama_kelas')->get();
            $query = Siswa::with('kelas');
        } else {
            $kelasList = Kelas::where('guru_id', $user->id)->orderBy('nama_kelas')->get();
            $query = Siswa::with('kelas')->whereIn('kelas_id', $kelasList->pluck('id'));
        }

        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nis', 'like', "%{$search}%")
                  ->orWhere('nama', 'like', "%{$search}%");
            });
        }

        $siswaList = $query->orderBy('nama')->get();

        return view('siswa.index', compact('siswaList', 'kelasList'));
    }

    public function create()
    {
        $this->ensureAdmin();

        $kelasList = Kelas::orderBy('nama_kelas')->get();

        return view('siswa.create', compact('kelasList'));
    }

    public function store(Request $request)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'nis'           => ['required', 'string', 'max:30', 'unique:siswa,nis'],
            'nama'          => ['required', 'string', 'max:120'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'kelas_id'      => ['required', 'exists:kelas,id'],
        ]);

        Siswa::create($validated);

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function edit(Siswa $siswa)
    {
        $this->ensureAdmin();

        $kelasList = Kelas::orderBy('nama_kelas')->get();

        return view('siswa.edit', compact('siswa', 'kelasList'));
    }

    public function update(Request $request, Siswa $siswa)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'nis'           => ['required', 'string', 'max:30', 'unique:siswa,nis,' . $siswa->id],
            'nama'          => ['required', 'string', 'max:120'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'kelas_id'      => ['required', 'exists:kelas,id'],
        ]);

        $siswa->update($validated);

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa)
    {
        $this->ensureAdmin();

        $siswa->delete();

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }
}