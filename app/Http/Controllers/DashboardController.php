<?php

namespace App\Http\Controllers;

use App\Models\Kehadiran;
use App\Models\Kelas;
use App\Models\Siswa;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $today = Carbon::today()->toDateString();

        $kelasQuery = Kelas::orderBy('nama_kelas');
        if (!$user->isAdmin()) {
            $kelasQuery->where('guru_id', $user->id);
        }
        $kelasList = $kelasQuery->get();
        $allowedKelasIds = $kelasList->pluck('id');

        $selectedKelasId = $request->get('kelas_id');
        if ($selectedKelasId && !$allowedKelasIds->contains((int) $selectedKelasId)) {
            $selectedKelasId = null;
        }

        $siswaQuery = Siswa::with('kelas')->whereIn('kelas_id', $allowedKelasIds);
        if ($selectedKelasId) {
            $siswaQuery->where('kelas_id', $selectedKelasId);
        }
        $siswaList = $siswaQuery->orderBy('nama')->get();
        $siswaIds = $siswaList->pluck('id');

        $selectedSiswaId = $request->get('siswa_id');
        $siswaDetail = null;
        $rekapSiswa = [
            'Hadir' => 0,
            'Izin' => 0,
            'Sakit' => 0,
            'Alpa' => 0,
        ];

        if ($selectedSiswaId && $siswaIds->contains((int) $selectedSiswaId)) {
            $siswaDetail = Siswa::with('kelas')->find($selectedSiswaId);
            $countsSiswa = Kehadiran::where('siswa_id', $selectedSiswaId)
                ->selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status');

            foreach (['Hadir', 'Izin', 'Sakit', 'Alpa'] as $st) {
                $rekapSiswa[$st] = (int) ($countsSiswa[$st] ?? 0);
            }
        }

        $kehadiranDasar = Kehadiran::whereIn('siswa_id', $siswaIds);

        $chartCounts = (clone $kehadiranDasar)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $chartData = [
            (int) ($chartCounts['Hadir'] ?? 0),
            (int) ($chartCounts['Izin'] ?? 0),
            (int) ($chartCounts['Sakit'] ?? 0),
            (int) ($chartCounts['Alpa'] ?? 0),
        ];

        return view('dashboard.index', [
            'kelasList' => $kelasList,
            'siswaList' => $siswaList,
            'selectedKelasId' => $selectedKelasId,
            'selectedSiswaId' => $selectedSiswaId,
            'siswaDetail' => $siswaDetail,
            'rekapSiswa' => $rekapSiswa,
            'totalKelas' => $selectedKelasId ? 1 : $kelasList->count(),
            'totalSiswa' => $siswaList->count(),
            'hadirHariIni' => (clone $kehadiranDasar)->whereDate('tanggal', $today)->where('status', 'Hadir')->count(),
            'izinHariIni' => (clone $kehadiranDasar)->whereDate('tanggal', $today)->where('status', 'Izin')->count(),
            'sakitHariIni' => (clone $kehadiranDasar)->whereDate('tanggal', $today)->where('status', 'Sakit')->count(),
            'alpaHariIni' => (clone $kehadiranDasar)->whereDate('tanggal', $today)->where('status', 'Alpa')->count(),
            'chartData' => $chartData,
        ]);
    }
}