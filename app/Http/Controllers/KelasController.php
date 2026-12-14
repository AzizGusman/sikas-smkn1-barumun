<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\User;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    private function ensureAdmin(): void
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Hanya admin yang dapat menambah, mengubah, atau menghapus data kelas.');
        }
    }

    public function index(Request $request)
    {
        $user = auth()->user();

        $query = Kelas::with(['guru'])->withCount('siswa');

        if ($user->role !== 'admin') {
            $query->where('guru_id', $user->id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_kelas', 'like', "%{$search}%")
                  ->orWhere('nama_kelas', 'like', "%{$search}%")
                  ->orWhere('wali_kelas', 'like', "%{$search}%")
                  ->orWhereHas('guru', function ($qg) use ($search) {
                      $qg->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $kelasList = $query->orderBy('nama_kelas')->get();

        return view('kelas.index', compact('kelasList'));
    }

    public function create()
    {
        $this->ensureAdmin();

        $guruList = User::where('role', 'guru')->orderBy('name')->get();

        return view('kelas.create', compact('guruList'));
    }

    public function store(Request $request)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'kode_kelas' => ['required', 'string', 'max:50', 'unique:kelas,kode_kelas'],
            'nama_kelas' => ['required', 'string', 'max:100'],
            'guru_id'    => ['nullable', 'exists:users,id'],
        ]);

        $guru = !empty($validated['guru_id']) ? User::find($validated['guru_id']) : null;
        $validated['wali_kelas'] = $guru ? $guru->name : '-';

        Kelas::create($validated);

        return redirect()->route('kelas.index')
            ->with('success', 'Data kelas berhasil ditambahkan dan dihubungkan ke guru.');
    }

    public function edit(Kelas $kelas)
    {
        $this->ensureAdmin();

        $guruList = User::where('role', 'guru')->orderBy('name')->get();

        return view('kelas.edit', compact('kelas', 'guruList'));
    }

    public function update(Request $request, Kelas $kelas)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'kode_kelas' => ['required', 'string', 'max:50', 'unique:kelas,kode_kelas,' . $kelas->id],
            'nama_kelas' => ['required', 'string', 'max:100'],
            'guru_id'    => ['nullable', 'exists:users,id'],
        ]);

        $guru = !empty($validated['guru_id']) ? User::find($validated['guru_id']) : null;
        $validated['wali_kelas'] = $guru ? $guru->name : ($kelas->wali_kelas ?? '-');

        $kelas->update($validated);

        return redirect()->route('kelas.index')
            ->with('success', 'Data kelas berhasil diperbarui.');
    }

    public function destroy(Kelas $kelas)
    {
        $this->ensureAdmin();

        $kelas->delete();

        return redirect()->route('kelas.index')
            ->with('success', 'Data kelas berhasil dihapus.');
    }
}         