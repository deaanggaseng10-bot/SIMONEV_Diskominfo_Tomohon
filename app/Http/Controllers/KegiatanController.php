<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class KegiatanController extends Controller
{
    public function index(Request $request)
    {
        $table = $this->resolveTable();
        $query = DB::table($table)->orderBy('id');

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $cols = Schema::hasTable($table) ? Schema::getColumnListing($table) : [];
            $query->where(function ($q) use ($search, $cols) {
                $first = true;
                foreach (['kode', 'kode_kegiatan', 'nama_kegiatan', 'nama', 'bidang', 'kinerja_pegawai'] as $col) {
                    if (in_array($col, $cols, true)) {
                        if ($first) {
                            $q->where($col, 'like', "%{$search}%");
                            $first = false;
                        } else {
                            $q->orWhere($col, 'like', "%{$search}%");
                        }
                    }
                }
            });
        }

        if ($request->filled('bidang')) {
            $bidang = trim((string) $request->input('bidang'));
            if (Schema::hasColumn($table, 'bidang')) {
                $query->where('bidang', $bidang);
            }
        }

        $kegiatans = $query->paginate(15)->withQueryString();

        $bidangs = Schema::hasColumn($table, 'bidang')
            ? DB::table($table)->whereNotNull('bidang')->where('bidang', '!=', '')->distinct()->pluck('bidang')
            : collect();

        return view('kegiatan.index', compact('kegiatans', 'bidangs'));
    }

    public function create()
    {
        $this->__enforceUscRole();
        $this->__enforceOpWriteRole();

        return view('kegiatan.create');
    }

    public function store(Request $request)
    {
        $this->__enforceUscRole();
        $this->__enforceOpWriteRole();

        $validated = $request->validate([
            'kode'            => 'nullable|string|max:100',
            'nama_kegiatan'   => 'required|string|max:255',
            'bidang'          => 'nullable|string|max:255',
            'kinerja_pegawai' => 'required|string|max:255',
            'nilai_capaian'   => 'required|numeric|min:0|max:100',
            'status'          => 'nullable|string|max:100',
            'keterangan'      => 'nullable|string',
        ]);

        $table = $this->resolveTable();
        $cols = Schema::hasTable($table) ? Schema::getColumnListing($table) : [];
        $now = now();

        $candidates = [
            'kode'            => $validated['kode'] ?? null,
            'kode_kegiatan'   => $validated['kode'] ?? null,
            'nama_kegiatan'   => $validated['nama_kegiatan'],
            'nama'            => $validated['nama_kegiatan'],
            'bidang'          => $validated['bidang'] ?? 'Sekretariat',
            'kinerja_pegawai' => $validated['kinerja_pegawai'],
            'nilai_capaian'   => (float) $validated['nilai_capaian'],
            'status'          => $validated['status'] ?? 'Berjalan',
            'keterangan'      => $validated['keterangan'] ?? null,
            'created_at'      => $now,
            'updated_at'      => $now,
        ];

        $payload = [];
        foreach ($candidates as $col => $val) {
            if (in_array($col, $cols, true)) {
                $payload[$col] = $val;
            }
        }

        DB::table($table)->insert($payload);

        return redirect()->route('kegiatan.index')->with('success', 'Data kegiatan dan kinerja pegawai berhasil ditambahkan.');
    }

    public function show($id)
    {
        $table = $this->resolveTable();
        $kegiatan = DB::table($table)->where('id', $id)->first();
        abort_if(! $kegiatan, 404);

        return view('kegiatan.show', compact('kegiatan'));
    }

    public function edit($id)
    {
        $this->__enforceUscRole();
        $this->__enforceOpWriteRole();

        $table = $this->resolveTable();
        $kegiatan = DB::table($table)->where('id', $id)->first();
        abort_if(! $kegiatan, 404);

        return view('kegiatan.edit', compact('kegiatan'));
    }

    public function update(Request $request, $id)
    {
        $this->__enforceUscRole();
        $this->__enforceOpWriteRole();

        $validated = $request->validate([
            'kode'            => 'nullable|string|max:100',
            'nama_kegiatan'   => 'required|string|max:255',
            'bidang'          => 'nullable|string|max:255',
            'kinerja_pegawai' => 'required|string|max:255',
            'nilai_capaian'   => 'required|numeric|min:0|max:100',
            'status'          => 'nullable|string|max:100',
            'keterangan'      => 'nullable|string',
        ]);

        $table = $this->resolveTable();
        $exists = DB::table($table)->where('id', $id)->first();
        abort_if(! $exists, 404);

        $cols = Schema::hasTable($table) ? Schema::getColumnListing($table) : [];

        $candidates = [
            'kode'            => $validated['kode'] ?? null,
            'kode_kegiatan'   => $validated['kode'] ?? null,
            'nama_kegiatan'   => $validated['nama_kegiatan'],
            'nama'            => $validated['nama_kegiatan'],
            'bidang'          => $validated['bidang'] ?? 'Sekretariat',
            'kinerja_pegawai' => $validated['kinerja_pegawai'],
            'nilai_capaian'   => (float) $validated['nilai_capaian'],
            'status'          => $validated['status'] ?? 'Berjalan',
            'keterangan'      => $validated['keterangan'] ?? null,
            'updated_at'      => now(),
        ];

        $payload = [];
        foreach ($candidates as $col => $val) {
            if (in_array($col, $cols, true)) {
                $payload[$col] = $val;
            }
        }

        DB::table($table)->where('id', $id)->update($payload);

        return redirect()->route('kegiatan.index')->with('success', 'Data kegiatan dan kinerja pegawai berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $this->__enforceUscRole(['administrator']);
        $this->__enforceOpWriteRole();

        $table = $this->resolveTable();
        DB::table($table)->where('id', $id)->delete();

        return redirect()->route('kegiatan.index')->with('success', 'Data kegiatan berhasil dihapus.');
    }

    private function resolveTable(): string
    {
        if (Schema::hasTable('kegiatans')) {
            return 'kegiatans';
        }
        if (Schema::hasTable('kegiatan')) {
            return 'kegiatan';
        }
        return (new Kegiatan())->getTable();
    }

    private function __enforceOpWriteRole(): void
    {
        $raw = strtolower(trim((string) (auth()->user()->role ?? '')));
        $norm = match ($raw) {
            'admin', 'administrator', 'superadmin', 'super_admin' => 'administrator',
            'operator', 'operator_bidang', 'operator bidang', 'op_bidang' => 'operator',
            'pimpinan', 'kepala_dinas', 'kadis' => 'pimpinan',
            default => str_replace(' ', '_', $raw),
        };
        if (! in_array($norm, ['administrator', 'operator'], true)) {
            abort(403, 'Akses ditolak: hanya Administrator dan Operator Bidang yang dapat mengubah data modul ini.');
        }
    }

    private function __enforceUscRole(array $allowed = ['administrator']): void
    {
        $raw = strtolower(trim((string) (auth()->user()->role ?? '')));
        $norm = match ($raw) {
            'admin', 'administrator', 'superadmin', 'super_admin' => 'administrator',
            'operator', 'operator_bidang', 'operator bidang', 'op_bidang' => 'operator',
            'pimpinan', 'kepala_dinas', 'kadis' => 'pimpinan',
            default => str_replace(' ', '_', $raw),
        };
        if (! in_array($norm, $allowed, true)) {
            abort(403, 'Akses ditolak: role Anda tidak memiliki izin untuk aksi ini sesuai Use Case SIMONEV.');
        }
    }
}
