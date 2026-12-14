<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RekapPdfController extends Controller
{
    private function isAdmin(): bool
    {
        return strtolower((string) (auth()->user()->role ?? '')) === 'admin';
    }

    private function detectKehadiranTable(): ?string
    {
        foreach (['kehadiran', 'absensis', 'absensi', 'rekap_kehadiran'] as $table) {
            if (Schema::hasTable($table)) {
                return $table;
            }
        }
        return null;
    }

    private function buildRekapData(Request $request): array
    {
        $user = auth()->user();
        $isAdmin =$this->isAdmin();
        $kelasId =$request->input('kelas_id');
        $siswaId =$request->input('siswa_id');

        $kelasList = collect();
        if (Schema::hasTable('kelas')) {
            $kq = DB::table('kelas');
            if (!$isAdmin && Schema::hasColumn('kelas', 'guru_id')) {
                $kq->where('guru_id',$user->id);
            }
            if (Schema::hasColumn('kelas', 'nama_kelas')) {
                $kq->orderBy('nama_kelas');
            }
            $kelasList =$kq->get();
        }
        $allowedKelasIds =$kelasList->pluck('id')->all();

        $siswaList = collect();
        if (Schema::hasTable('siswa')) {
            $sq = DB::table('siswa');
            if (Schema::hasColumn('siswa', 'kelas_id')) {
                if (!$isAdmin) {$sq->whereIn('kelas_id', empty($allowedKelasIds) ? [-1] :$allowedKelasIds);
                }
                if (!empty($kelasId)) {
                    $sq->where('kelas_id',$kelasId);
                }
            }
            if (Schema::hasColumn('siswa', 'nama')) {
                $sq->orderBy('nama');
            }
            $siswaList =$sq->get();
        }

        $rows = collect();$rekap = ['Hadir' => 0, 'Izin' => 0, 'Sakit' => 0, 'Alpa' => 0];
        $table =$this->detectKehadiranTable();

        if ($table) {$q = DB::table($table . ' as a');$selects = ['a.*'];

            if (Schema::hasTable('siswa') && Schema::hasColumn($table, 'siswa_id')) {
                $q->leftJoin('siswa as s', 'a.siswa_id', '=', 's.id');$selects[] = 's.nama as nama_siswa';
                $selects[] = 's.nis as nis_siswa';$selects[] = 's.kelas_id as siswa_kelas_id';

                if (Schema::hasTable('kelas') && Schema::hasColumn('siswa', 'kelas_id')) {
                    $q->leftJoin('kelas as k', 's.kelas_id', '=', 'k.id');$selects[] = 'k.nama_kelas';
                }

                if (!$isAdmin && Schema::hasColumn('siswa', 'kelas_id')) {$q->whereIn('s.kelas_id', empty($allowedKelasIds) ? [-1] :$allowedKelasIds);
                }
                if (!empty($kelasId) && Schema::hasColumn('siswa', 'kelas_id')) {
                    $q->where('s.kelas_id',$kelasId);
                }
            }

            if (!empty($siswaId) && Schema::hasColumn($table, 'siswa_id')) {
                $q->where('a.siswa_id',$siswaId);
            }

            $rows = $q->select($selects)->get();

            foreach ($rows as$row) {
                $st = strtolower(trim((string) ($row->status ?? '')));
                if (in_array($st, ['hadir', 'h']))$rekap['Hadir']++;
                elseif (in_array($st, ['izin', 'i']))$rekap['Izin']++;
                elseif (in_array($st, ['sakit', 's']))$rekap['Sakit']++;
                elseif (in_array($st, ['alpa', 'alpha', 'a']))$rekap['Alpa']++;
            }
        }

        return [
            'kelasList' => $kelasList,
            'siswaList' => $siswaList,
            'rows'      => $rows,
            'rekap'     => $rekap,
            'kelasId'   => $kelasId,
            'siswaId'   => $siswaId,
            'isAdmin'   => $isAdmin,
        ];
    }

    public function index(Request $request)
    {
        return view('rekap.index', $this->buildRekapData($request));
    }

    public function exportPdf(Request $request)
    {
        $data = $this->buildRekapData($request);
        $pdf = Pdf::loadView('rekap.pdf',$data)->setPaper('a4', 'portrait');
        return $pdf->stream('rekap-kehadiran-smkn1-barumun.pdf');
    }
}