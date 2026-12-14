<?php

namespace App\Http\Controllers;

use App\Models\Kehadiran;
use App\Models\Kelas;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class KehadiranController extends Controller
{
    private function allowedKelasQuery($user)
    {
        if ($user->role === 'admin') {
            return Kelas::query();
        }

        return Kelas::where('guru_id', $user->id);
    }

    public function create(Request $request)
    {
        $user = auth()->user();
        $kelasList = $this->allowedKelasQuery($user)->orderBy('nama_kelas')->get();
        $kelasId = $request->get('kelas_id', $kelasList->first()->id ?? null);
        $tanggal = $request->get('tanggal', date('Y-m-d'));

        $siswaList = collect();
        $existingKehadiran = collect();

        if ($kelasId) {
            $kelasDipilih = $this->allowedKelasQuery($user)->findOrFail($kelasId);
            $siswaList = Siswa::where('kelas_id', $kelasDipilih->id)->orderBy('nama')->get();

            $existingKehadiran = Kehadiran::whereIn('siswa_id', $siswaList->pluck('id'))
                ->whereDate('tanggal', $tanggal)
                ->get()
                ->keyBy('siswa_id');
        }

        return view('kehadiran.create', compact(
            'kelasList',
            'kelasId',
            'tanggal',
            'siswaList',
            'existingKehadiran'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => ['required', 'date'],
            'status' => ['required', 'array'],
            'status.*' => ['required', 'in:Hadir,Izin,Sakit,Alpa'],
            'keterangan' => ['nullable', 'array'],
        ]);

        $user = auth()->user();
        $allowedSiswaIds = Siswa::whereIn(
            'kelas_id',
            $this->allowedKelasQuery($user)->pluck('id')
        )->pluck('id')->flip();

        foreach ($request->input('status', []) as $siswaId => $status) {
            if (! $allowedSiswaIds->has((int) $siswaId)) {
                continue;
            }

            Kehadiran::updateOrCreate(
                [
                    'siswa_id' => $siswaId,
                    'tanggal' => $request->tanggal,
                ],
                [
                    'status' => $status,
                    'keterangan' => $request->input("keterangan.$siswaId"),
                    'user_id' => $user->id,
                ]
            );
        }

        return redirect()
            ->route('kehadiran.rekap', ['tanggal_mulai' => $request->tanggal, 'tanggal_selesai' => $request->tanggal])
            ->with('success', 'Data kehadiran berhasil disimpan.');
    }

    private function buildFilteredQuery(Request $request)
    {
        $user = auth()->user();
        $allowedKelasIds = $this->allowedKelasQuery($user)->pluck('id');

        $query = Kehadiran::with(['siswa.kelas'])
            ->whereHas('siswa', function ($q) use ($allowedKelasIds, $request) {
                $q->whereIn('kelas_id', $allowedKelasIds);

                if ($request->filled('kelas_id')) {
                    $q->where('kelas_id', $request->kelas_id);
                }

                if ($request->filled('siswa_id')) {
                    $q->where('id', $request->siswa_id);
                }
            });

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_selesai);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return $query->orderByDesc('tanggal')->orderBy('id', 'desc');
    }

    public function rekap(Request $request)
    {
        $user = auth()->user();
        $kelasList = $this->allowedKelasQuery($user)->orderBy('nama_kelas')->get();

        $siswaQuery = Siswa::with('kelas')
            ->whereIn('kelas_id', $kelasList->pluck('id'))
            ->orderBy('nama');

        if ($request->filled('kelas_id')) {
            $siswaQuery->where('kelas_id', $request->kelas_id);
        }

        $siswaList = $siswaQuery->get();
        $kehadiranList = $this->buildFilteredQuery($request)->get();

        $ringkasan = [
            'Hadir' => $kehadiranList->where('status', 'Hadir')->count(),
            'Izin'  => $kehadiranList->where('status', 'Izin')->count(),
            'Sakit' => $kehadiranList->where('status', 'Sakit')->count(),
            'Alpa'  => $kehadiranList->where('status', 'Alpa')->count(),
        ];

        return view('kehadiran.rekap', compact(
            'kelasList',
            'siswaList',
            'kehadiranList',
            'ringkasan'
        ));
    }

    public function exportPdf(Request $request)
    {
        $kehadiranList = $this->buildFilteredQuery($request)->get();
        $judul = 'Laporan Rekapitulasi Kehadiran Siswa (Terfilter)';

        $pdf = Pdf::loadView('kehadiran.pdf', compact('kehadiranList', 'judul'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('rekap-kehadiran-smkn1-barumun.pdf');
    }

    public function exportAllPdf()
    {
        $user = auth()->user();
        $allowedKelasIds = $this->allowedKelasQuery($user)->pluck('id');

        $kehadiranList = Kehadiran::with(['siswa.kelas'])
            ->whereHas('siswa', function ($q) use ($allowedKelasIds) {
                $q->whereIn('kelas_id', $allowedKelasIds);
            })
            ->orderByDesc('tanggal')
            ->get();

        $judul = 'Laporan Rekapitulasi Kehadiran Siswa (Semua Data)';

        $pdf = Pdf::loadView('kehadiran.pdf', compact('kehadiranList', 'judul'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('rekap-kehadiran-semua-smkn1-barumun.pdf');
    }
}