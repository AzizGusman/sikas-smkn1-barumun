<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SikasMainController extends Controller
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

    private function getAllowedKelas($user, bool $isAdmin)
    {
        if (!Schema::hasTable('kelas')) {
            return collect();
        }
        $q = DB::table('kelas');
        if (!$isAdmin && Schema::hasColumn('kelas', 'guru_id')) {
            $q->where('guru_id', $user->id);
        }
        if (Schema::hasColumn('kelas', 'nama_kelas')) {
            $q->orderBy('nama_kelas');
        }
        return $q->get();
    }

    public function dashboard(Request $request)
    {
        $user = auth()->user();
        $isAdmin = $this->isAdmin();
        $kelasId = $request->input('kelas_id');
        $siswaId = $request->input('siswa_id');

        $kelasList = $this->getAllowedKelas($user, $isAdmin);
        $allowedKelasIds = $kelasList->pluck('id')->all();

        $siswaList = collect();
        if (Schema::hasTable('siswa')) {
            $sq = DB::table('siswa');
            if (Schema::hasColumn('siswa', 'kelas_id')) {
                if (!$isAdmin) {
                    $sq->whereIn('kelas_id', empty($allowedKelasIds) ? [-1] : $allowedKelasIds);
                }
                if (!empty($kelasId)) {
                    $sq->where('kelas_id', $kelasId);
                }
            }
            if (Schema::hasColumn('siswa', 'nama')) {
                $sq->orderBy('nama');
            }
            $siswaList = $sq->get();
        }

        $rekap = ['Hadir' => 0, 'Izin' => 0, 'Sakit' => 0, 'Alpa' => 0];
        $table = $this->detectKehadiranTable();

        if ($table) {
            $aq = DB::table($table . ' as a');
            if (Schema::hasTable('siswa') && Schema::hasColumn($table, 'siswa_id')) {
                $aq->leftJoin('siswa as s', 'a.siswa_id', '=', 's.id');
                if (!$isAdmin && Schema::hasColumn('siswa', 'kelas_id')) {
                    $aq->whereIn('s.kelas_id', empty($allowedKelasIds) ? [-1] : $allowedKelasIds);
                }
                if (!empty($kelasId) && Schema::hasColumn('siswa', 'kelas_id')) {
                    $aq->where('s.kelas_id', $kelasId);
                }
            }
            if (!empty($siswaId) && Schema::hasColumn($table, 'siswa_id')) {
                $aq->where('a.siswa_id', $siswaId);
            }

            foreach ($aq->get() as $row) {
                $st = strtolower(trim((string) ($row->status ?? '')));
                if (in_array($st, ['hadir', 'h'])) $rekap['Hadir']++;
                elseif (in_array($st, ['izin', 'i'])) $rekap['Izin']++;
                elseif (in_array($st, ['sakit', 's'])) $rekap['Sakit']++;
                elseif (in_array($st, ['alpa', 'alpha', 'a'])) $rekap['Alpa']++;
            }
        }

        $selectedSiswa = null;
        if (!empty($siswaId) && Schema::hasTable('siswa')) {
            $selectedSiswa = DB::table('siswa')->where('id', $siswaId)->first();
        }

        return view('dashboard.index', [
            'kelasList'     => $kelasList,
            'siswaList'     => $siswaList,
            'selectedSiswa' => $selectedSiswa,
            'totalKelas'    => $kelasList->count(),
            'totalSiswa'    => $siswaList->count(),
            'rekap'         => $rekap,
            'chartData'     => [$rekap['Hadir'], $rekap['Izin'], $rekap['Sakit'], $rekap['Alpa']],
            'kelasId'       => $kelasId,
            'siswaId'       => $siswaId,
            'isAdmin'       => $isAdmin,
        ]);
    }

    public function kelasIndex()
    {
        $user = auth()->user();
        $isAdmin = $this->isAdmin();
        $kelasList = $this->getAllowedKelas($user, $isAdmin);

        $guruList = collect();
        if (Schema::hasTable('users')) {
            $gq = DB::table('users');
            if (Schema::hasColumn('users', 'role')) {
                $gq->where('role', 'guru');
            }
            $guruList = $gq->get();
        }

        return view('kelas.index', [
            'kelasList' => $kelasList,
            'guruList'  => $guruList,
            'isAdmin'   => $isAdmin,
        ]);
    }

    public function kelasStore(Request $request)
    {
        if (!$this->isAdmin()) {
            abort(403, 'Hanya Admin yang boleh menambah kelas.');
        }

        $request->validate([
            'nama_kelas' => 'required|string|max:120',
        ]);

        $payload = ['nama_kelas' => $request->input('nama_kelas')];
        if (Schema::hasColumn('kelas', 'kode_kelas')) {
            $payload['kode_kelas'] = $request->input('kode_kelas') ?: strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $request->input('nama_kelas')), 0, 8));
        }
        if (Schema::hasColumn('kelas', 'wali_kelas')) {
            $payload['wali_kelas'] = $request->input('wali_kelas') ?: '-';
        }
        if (Schema::hasColumn('kelas', 'guru_id') && $request->filled('guru_id')) {
            $payload['guru_id'] = $request->input('guru_id');
        }
        if (Schema::hasColumn('kelas', 'created_at')) {
            $payload['created_at'] = now();
        }
        if (Schema::hasColumn('kelas', 'updated_at')) {
            $payload['updated_at'] = now();
        }

        DB::table('kelas')->insert($payload);

        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function kelasDestroy($id)
    {
        if (!$this->isAdmin()) {
            abort(403, 'Hanya Admin yang boleh menghapus kelas.');
        }
        DB::table('kelas')->where('id', $id)->delete();
        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil dihapus.');
    }

    public function siswaIndex(Request $request)
    {
        $user = auth()->user();
        $isAdmin = $this->isAdmin();
        $kelasList = $this->getAllowedKelas($user, $isAdmin);
        $allowedKelasIds = $kelasList->pluck('id')->all();

        $siswaList = collect();
        if (Schema::hasTable('siswa')) {
            $sq = DB::table('siswa as s');
            $selects = ['s.*'];
            if (Schema::hasTable('kelas') && Schema::hasColumn('siswa', 'kelas_id')) {
                $sq->leftJoin('kelas as k', 's.kelas_id', '=', 'k.id');
                $selects[] = 'k.nama_kelas';
                if (!$isAdmin) {
                    $sq->whereIn('s.kelas_id', empty($allowedKelasIds) ? [-1] : $allowedKelasIds);
                }
                if ($request->filled('kelas_id')) {
                    $sq->where('s.kelas_id', $request->input('kelas_id'));
                }
            }
            if (Schema::hasColumn('siswa', 'nama')) {
                $sq->orderBy('s.nama');
            }
            $siswaList = $sq->select($selects)->get();
        }

        return view('siswa.index', [
            'siswaList' => $siswaList,
            'kelasList' => $kelasList,
            'kelasId'   => $request->input('kelas_id'),
            'isAdmin'   => $isAdmin,
        ]);
    }

    public function siswaStore(Request $request)
    {
        if (!$this->isAdmin()) {
            abort(403, 'Hanya Admin yang boleh menambah siswa.');
        }

        $request->validate([
            'nama'     => 'required|string|max:120',
            'kelas_id' => 'required',
        ]);

        $payload = ['nama' => $request->input('nama')];
        if (Schema::hasColumn('siswa', 'nis')) {
            $payload['nis'] = $request->input('nis') ?: ('NIS-' . rand(1000, 9999));
        }
        if (Schema::hasColumn('siswa', 'kelas_id')) {
            $payload['kelas_id'] = $request->input('kelas_id');
        }
        if (Schema::hasColumn('siswa', 'jenis_kelamin') && $request->filled('jenis_kelamin')) {
            $payload['jenis_kelamin'] = $request->input('jenis_kelamin');
        }
        if (Schema::hasColumn('siswa', 'created_at')) {
            $payload['created_at'] = now();
        }
        if (Schema::hasColumn('siswa', 'updated_at')) {
            $payload['updated_at'] = now();
        }

        DB::table('siswa')->insert($payload);

        return redirect()->route('siswa.index')->with('success', 'Siswa berhasil ditambahkan.');
    }

    public function siswaDestroy($id)
    {
        if (!$this->isAdmin()) {
            abort(403, 'Hanya Admin yang boleh menghapus siswa.');
        }
        DB::table('siswa')->where('id', $id)->delete();
        return redirect()->route('siswa.index')->with('success', 'Siswa berhasil dihapus.');
    }

    public function kehadiranIndex(Request $request)
    {
        $user = auth()->user();
        $isAdmin = $this->isAdmin();
        $kelasList = $this->getAllowedKelas($user, $isAdmin);
        $allowedKelasIds = $kelasList->pluck('id')->all();
        $kelasId = $request->input('kelas_id') ?: ($kelasList->first()->id ?? null);
        $tanggal = $request->input('tanggal') ?: now()->toDateString();

        $siswaList = collect();
        if (Schema::hasTable('siswa')) {
            $sq = DB::table('siswa');
            if (Schema::hasColumn('siswa', 'kelas_id')) {
                if (!$isAdmin) {
                    $sq->whereIn('kelas_id', empty($allowedKelasIds) ? [-1] : $allowedKelasIds);
                }
                if (!empty($kelasId)) {
                    $sq->where('kelas_id', $kelasId);
                }
            }
            if (Schema::hasColumn('siswa', 'nama')) {
                $sq->orderBy('nama');
            }
            $siswaList = $sq->get();
        }

        $existingStatus = [];
        $existingKeterangan = [];
        $table = $this->detectKehadiranTable();

        if ($table && $siswaList->count() > 0 && Schema::hasColumn($table, 'siswa_id')) {
            $dateColumn = Schema::hasColumn($table, 'tanggal')
                ? 'tanggal'
                : (Schema::hasColumn($table, 'tgl') ? 'tgl' : null);

            $eq = DB::table($table)->whereIn('siswa_id', $siswaList->pluck('id')->all());
            if ($dateColumn && !empty($tanggal)) {
                $eq->where($dateColumn, $tanggal);
            }

            foreach ($eq->get() as $item) {
                $existingStatus[(string) $item->siswa_id] = $item->status ?? 'Hadir';
                $existingKeterangan[(string) $item->siswa_id] = $item->keterangan ?? '';
            }
        }

        return view('kehadiran.index', [
            'kelasList'          => $kelasList,
            'siswaList'          => $siswaList,
            'kelasId'            => $kelasId,
            'tanggal'            => $tanggal,
            'isAdmin'            => $isAdmin,
            'existingStatus'     => $existingStatus,
            'existingKeterangan' => $existingKeterangan,
        ]);
    }

    public function kehadiranStore(Request $request)
    {
        $table = $this->detectKehadiranTable();
        if (!$table) {
            return back()->with('error', 'Tabel kehadiran belum ditemukan di database.');
        }

        $tanggal = $request->input('tanggal') ?: now()->toDateString();
        $statuses = $request->input('status', []);
        $keteranganList = $request->input('keterangan', []);

        $dateColumn = Schema::hasColumn($table, 'tanggal')
            ? 'tanggal'
            : (Schema::hasColumn($table, 'tgl') ? 'tgl' : null);

        foreach ($statuses as $siswaId => $status) {
            if (empty($status)) {
                continue;
            }

            $where = [];
            if (Schema::hasColumn($table, 'siswa_id')) {
                $where['siswa_id'] = $siswaId;
            }
            if ($dateColumn) {
                $where[$dateColumn] = $tanggal;
            }

            $values = [
                'status' => $status,
            ];

            if (Schema::hasColumn($table, 'keterangan')) {
                $values['keterangan'] = $keteranganList[$siswaId] ?? null;
            }
            if (Schema::hasColumn($table, 'updated_at')) {
                $values['updated_at'] = now();
            }

            if (!empty($where)) {
                $exists = DB::table($table)->where($where)->exists();
                if (!$exists && Schema::hasColumn($table, 'created_at')) {
                    $values['created_at'] = now();
                }
                DB::table($table)->updateOrInsert($where, $values);
            } else {
                if (Schema::hasColumn($table, 'created_at')) {
                    $values['created_at'] = now();
                }
                DB::table($table)->insert($values);
            }
        }

        return redirect()->route('rekap.index')->with('success', 'Kehadiran berhasil disimpan / diperbarui.');
    }
}