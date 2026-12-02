<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RealisasiController extends Controller
{
    public function index(Request $request)
    {
        $table = $this->resolveRealisasiTable();
        $rows = $table ? DB::table($table)->orderByDesc('id')->get() : collect();

        return view('realisasi.index', [
            'realisasis' => $rows,
            'data' => $rows,
        ]);
    }

    public function create()
    {
        $this->__enforceRealisasiAccess();

        $kegTable = $this->resolveKegiatanTable();
        $kegiatans = $kegTable ? DB::table($kegTable)->orderBy('id')->get() : collect();

        if (view()->exists('realisasi.create')) {
            return view('realisasi.create', compact('kegiatans'));
        }

        return redirect()->route('realisasi.index');
    }

    public function store(Request $request)
    {
        $this->__enforceRealisasiAccess();

        $validated = $request->validate([
            'kegiatan_id' => 'nullable|integer',
            'nama_kegiatan' => 'nullable|string|max:255',
            'bidang' => 'nullable|string|max:255',
            'kinerja_pegawai' => 'nullable|string|max:255',
            'nilai_capaian' => 'required|numeric|min:0|max:100',
            'tanggal' => 'nullable|date',
            'keterangan' => 'nullable|string',
        ]);

        $table = $this->resolveRealisasiTable();
        if ($table) {
            $cols = Schema::getColumnListing($table);
            $kegTable = $this->resolveKegiatanTable();
            $keg = (!empty($validated['kegiatan_id']) && $kegTable)
                ? DB::table($kegTable)->where('id', $validated['kegiatan_id'])->first()
                : null;

            $nama = $validated['nama_kegiatan'] ?? ($keg->nama_kegiatan ?? $keg->nama ?? 'Kegiatan Diskominfo');
            $bidang = $validated['bidang'] ?? ($keg->bidang ?? 'Sekretariat');
            $kinerja = $validated['kinerja_pegawai'] ?? ($keg->kinerja_pegawai ?? 'Kinerja Pegawai Diskominfo');
            $nilai = (float) $validated['nilai_capaian'];

            $payload = [];
            foreach (['kegiatan_id', 'id_kegiatan'] as $fk) {
                if (in_array($fk, $cols, true) && !empty($validated['kegiatan_id'])) {
                    $payload[$fk] = (int) $validated['kegiatan_id'];
                }
            }
            if (in_array('nama_kegiatan', $cols, true)) $payload['nama_kegiatan'] = $nama;
            if (in_array('nama', $cols, true)) $payload['nama'] = $nama;
            if (in_array('bidang', $cols, true)) $payload['bidang'] = $bidang;
            if (in_array('kinerja_pegawai', $cols, true)) $payload['kinerja_pegawai'] = $kinerja;
            foreach (['nilai_capaian', 'capaian_kinerja', 'nilai_realisasi', 'capaian', 'realisasi'] as $c) {
                if (in_array($c, $cols, true)) {
                    $payload[$c] = $nilai;
                }
            }
            if (in_array('tanggal', $cols, true)) $payload['tanggal'] = $validated['tanggal'] ?? date('Y-m-d');
            if (in_array('keterangan', $cols, true)) $payload['keterangan'] = $validated['keterangan'] ?? $kinerja;
            if (in_array('created_at', $cols, true)) $payload['created_at'] = now();
            if (in_array('updated_at', $cols, true)) $payload['updated_at'] = now();

            if (!empty($payload)) {
                DB::table($table)->insert($payload);
            }

            if ($keg && $kegTable && Schema::hasColumn($kegTable, 'nilai_capaian')) {
                DB::table($kegTable)->where('id', $keg->id)->update(['nilai_capaian' => $nilai]);
            }
        }

        return redirect()->route('realisasi.index')->with('success', 'Data capaian kinerja berhasil disimpan.');
    }

    public function show($id)
    {
        $this->__enforceAdminOrPimpinanRealisasi();

        $record = $this->findRecordByIdOrKegiatan($id);
        abort_if(! $record, 404);

        if (view()->exists('realisasi.show')) {
            return view('realisasi.show', ['realisasi' => $record, 'item' => $record]);
        }

        return view('realisasi.edit', ['realisasi' => $record, 'item' => $record, 'readOnly' => true]);
    }

    public function edit($id)
    {
        $this->__enforceAdminOrPimpinanRealisasi();

        $record = $this->findRecordByIdOrKegiatan($id);
        abort_if(! $record, 404);

        if (view()->exists('realisasi.edit')) {
            return view('realisasi.edit', ['realisasi' => $record, 'item' => $record]);
        }

        return redirect()->route('realisasi.index');
    }

    public function update(Request $request, $id)
    {
        $this->__enforceAdminOrPimpinanRealisasi();

        $validated = $request->validate([
            'nama_kegiatan' => 'nullable|string|max:255',
            'bidang' => 'nullable|string|max:255',
            'kinerja_pegawai' => 'nullable|string|max:255',
            'nilai_capaian' => 'required|numeric|min:0|max:100',
            'tanggal' => 'nullable|date',
            'keterangan' => 'nullable|string',
        ]);

        $nilai = (float) $validated['nilai_capaian'];
        $table = $this->resolveRealisasiTable();
        $kegTable = $this->resolveKegiatanTable();

        $realRow = $table ? DB::table($table)->where('id', $id)->first() : null;
        if (!$realRow && $table) {
            $cols = Schema::getColumnListing($table);
            $fk = in_array('kegiatan_id', $cols, true) ? 'kegiatan_id' : (in_array('id_kegiatan', $cols, true) ? 'id_kegiatan' : null);
            if ($fk) {
                $realRow = DB::table($table)->where($fk, $id)->first();
            }
        }

        if ($realRow && $table) {
            $cols = Schema::getColumnListing($table);
            $upd = [];
            if (!empty($validated['nama_kegiatan'])) {
                if (in_array('nama_kegiatan', $cols, true)) $upd['nama_kegiatan'] = $validated['nama_kegiatan'];
                if (in_array('nama', $cols, true)) $upd['nama'] = $validated['nama_kegiatan'];
            }
            if (!empty($validated['bidang']) && in_array('bidang', $cols, true)) {
                $upd['bidang'] = $validated['bidang'];
            }
            if (!empty($validated['kinerja_pegawai']) && in_array('kinerja_pegawai', $cols, true)) {
                $upd['kinerja_pegawai'] = $validated['kinerja_pegawai'];
            }
            foreach (['nilai_capaian', 'capaian_kinerja', 'nilai_realisasi', 'capaian', 'realisasi'] as $c) {
                if (in_array($c, $cols, true)) {
                    $upd[$c] = $nilai;
                }
            }
            if (!empty($validated['tanggal']) && in_array('tanggal', $cols, true)) {
                $upd['tanggal'] = $validated['tanggal'];
            }
            if (array_key_exists('keterangan', $validated) && in_array('keterangan', $cols, true)) {
                $upd['keterangan'] = $validated['keterangan'];
            }
            if (in_array('updated_at', $cols, true)) {
                $upd['updated_at'] = now();
            }
            if (!empty($upd)) {
                DB::table($table)->where('id', $realRow->id)->update($upd);
            }
        }

        $kegId = $realRow->kegiatan_id ?? ($realRow->id_kegiatan ?? $id);
        if ($kegTable) {
            $keg = DB::table($kegTable)->where('id', $kegId)->first();
            if ($keg) {
                $kCols = Schema::getColumnListing($kegTable);
                $kUpd = [];
                if (in_array('nilai_capaian', $kCols, true)) $kUpd['nilai_capaian'] = $nilai;
                if (!empty($validated['kinerja_pegawai']) && in_array('kinerja_pegawai', $kCols, true)) {
                    $kUpd['kinerja_pegawai'] = $validated['kinerja_pegawai'];
                }
                if (in_array('updated_at', $kCols, true)) $kUpd['updated_at'] = now();
                if (!empty($kUpd)) {
                    DB::table($kegTable)->where('id', $keg->id)->update($kUpd);
                }
            }
        }

        return redirect()->route('realisasi.index')->with('success', 'Capaian kinerja berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $this->__enforceAdminOrPimpinanRealisasi();

        $table = $this->resolveRealisasiTable();
        if ($table) {
            $deleted = DB::table($table)->where('id', $id)->delete();
            if (!$deleted) {
                $cols = Schema::getColumnListing($table);
                $fk = in_array('kegiatan_id', $cols, true) ? 'kegiatan_id' : (in_array('id_kegiatan', $cols, true) ? 'id_kegiatan' : null);
                if ($fk) {
                    DB::table($table)->where($fk, $id)->delete();
                }
            }
        }

        return redirect()->route('realisasi.index')->with('success', 'Data realisasi berhasil dihapus.');
    }

    private function findRecordByIdOrKegiatan($id): ?object
    {
        $table = $this->resolveRealisasiTable();
        $kegTable = $this->resolveKegiatanTable();

        $real = $table ? DB::table($table)->where('id', $id)->first() : null;
        if (!$real && $table) {
            $cols = Schema::getColumnListing($table);
            $fk = in_array('kegiatan_id', $cols, true) ? 'kegiatan_id' : (in_array('id_kegiatan', $cols, true) ? 'id_kegiatan' : null);
            if ($fk) {
                $real = DB::table($table)->where($fk, $id)->first();
            }
        }

        $kegId = $real->kegiatan_id ?? ($real->id_kegiatan ?? $id);
        $keg = $kegTable ? DB::table($kegTable)->where('id', $kegId)->first() : null;

        if (!$real && !$keg) {
            return null;
        }

        $nilai = $real->nilai_capaian
            ?? ($real->capaian_kinerja
            ?? ($real->nilai_realisasi
            ?? ($keg->nilai_capaian ?? 85)));

        return (object) [
            'id' => $real->id ?? ($keg->id ?? $id),
            'kegiatan_id' => $keg->id ?? $kegId,
            'kode' => $keg->kode ?? $keg->kode_kegiatan ?? ($real->kode ?? '-'),
            'nama_kegiatan' => $real->nama_kegiatan ?? ($real->nama ?? ($keg->nama_kegiatan ?? ($keg->nama ?? '-'))),
            'bidang' => $real->bidang ?? ($keg->bidang ?? 'Sekretariat'),
            'kinerja_pegawai' => $real->kinerja_pegawai ?? ($keg->kinerja_pegawai ?? 'Kinerja Pegawai Diskominfo'),
            'nilai_capaian' => (float) $nilai,
            'tanggal' => $real->tanggal ?? date('Y-m-d'),
            'keterangan' => $real->keterangan ?? ($keg->kinerja_pegawai ?? ''),
        ];
    }

    private function resolveRealisasiTable(): ?string
    {
        if (Schema::hasTable('realisasis')) return 'realisasis';
        if (Schema::hasTable('realisasi')) return 'realisasi';
        return null;
    }

    private function resolveKegiatanTable(): ?string
    {
        if (Schema::hasTable('kegiatans')) return 'kegiatans';
        if (Schema::hasTable('kegiatan')) return 'kegiatan';
        return null;
    }

    private function normalizeRole(): string
    {
        $raw = strtolower(trim((string) (auth()->user()->role ?? '')));
        return match ($raw) {
            'admin', 'administrator', 'superadmin', 'super_admin' => 'administrator',
            'operator', 'operator_bidang', 'operator bidang', 'op_bidang' => 'operator',
            'pimpinan', 'kepala_dinas', 'kadis' => 'pimpinan',
            default => str_replace(' ', '_', $raw),
        };
    }

    private function __enforceAdminOrPimpinanRealisasi(): void
    {
        if (! in_array($this->normalizeRole(), ['administrator', 'pimpinan'], true)) {
            abort(403, 'Akses ditolak: hanya Administrator dan Pimpinan yang dapat melihat detail, mengedit, atau menghapus data realisasi.');
        }
    }

    private function __enforceRealisasiAccess(): void
    {
        if (! in_array($this->normalizeRole(), ['administrator', 'operator', 'pimpinan'], true)) {
            abort(403, 'Akses ditolak.');
        }
    }
}