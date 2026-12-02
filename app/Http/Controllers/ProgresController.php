<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use App\Models\Kegiatan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ProgresController extends Controller
{
    private function resolveProgresTable(): ?string
    {
        foreach (['progres_kegiatan', 'progres', 'progress', 'progres_kegiatans'] as $tbl) {
            if (Schema::hasTable($tbl)) {
                return $tbl;
            }
        }
        return null;
    }

    private function resolveKegiatanTable(): ?string
    {
        foreach (['kegiatans', 'kegiatan'] as $tbl) {
            if (Schema::hasTable($tbl)) {
                return $tbl;
            }
        }
        return null;
    }

    private function kegiatanDiizinkan(User $user)
    {
        $kegTable = $this->resolveKegiatanTable() ?? 'kegiatans';
        $query = (new Kegiatan())->setTable($kegTable)->orderBy('id');

        if ($user->isOperator() && !empty($user->bidang_id)) {
            $query->where('bidang_id', (int) $user->bidang_id);
        }

        return $query->get();
    }

    public function index(Request $request)
    {
        /** @var User $user */
        $user = $request->user();
        $kegiatanDiizinkan = $this->kegiatanDiizinkan($user);
        $kegiatanById = $kegiatanDiizinkan->keyBy('id');

        $tbl = $this->resolveProgresTable();
        if ($tbl) {
            $rows = DB::table($tbl)->orderByDesc('id')->get();
            $progresList = collect($rows)->map(function ($row) use ($kegiatanById) {
                $obj = (object) (array) $row;
                $obj->kegiatan = $kegiatanById->get($obj->kegiatan_id ?? null);
                return $obj;
            });

            $keyword = trim((string) ($request->q ?? $request->search ?? ''));
            if ($keyword !== '') {
                $lower = mb_strtolower($keyword);
                $progresList = $progresList->filter(function ($item) use ($lower) {
                    $ket = mb_strtolower((string) ($item->keterangan ?? ''));
                    $namaKeg = mb_strtolower((string) ($item->kegiatan->nama_kegiatan ?? $item->kegiatan->nama ?? ''));
                    $kodeKeg = mb_strtolower((string) ($item->kegiatan->kode_sub_kegiatan ?? $item->kegiatan->kode ?? ''));
                    return str_contains($ket, $lower) || str_contains($namaKeg, $lower) || str_contains($kodeKeg, $lower);
                })->values();
            }

            $bidangFilter = $request->bidang_id ?? $request->bidang ?? null;
            if (!empty($bidangFilter) && $bidangFilter !== 'semua') {
                $progresList = $progresList->filter(function ($item) use ($bidangFilter) {
                    $keg = $item->kegiatan ?? null;
                    if (!$keg) return false;
                    if (is_numeric($bidangFilter)) {
                        return (int) ($keg->bidang_id ?? 0) === (int) $bidangFilter;
                    }
                    return stripos((string) ($keg->bidang ?? ''), (string) $bidangFilter) !== false;
                })->values();
            }
        } else {
            $progresList = collect();
        }

        $bidangs = Schema::hasTable('bidangs') ? Bidang::orderBy('id')->get() : collect();

        return view('progres.index', compact('progresList', 'bidangs', 'kegiatanDiizinkan'));
    }

    public function create(Request $request)
    {
        $this->__enforceUscRole();
        $this->__enforceOpWriteRole();
        /** @var User $user */
        $user = $request->user();
        if ($user && $user->isPimpinan()) {
            abort(403);
        }

        $kegiatanList = $this->kegiatanDiizinkan($user);

        return view('progres.create', compact('kegiatanList'));
    }

    public function store(Request $request)
    {
        $this->__enforceUscRole();
        $this->__enforceOpWriteRole();
        $this->guardOperationalWrite();
        /** @var User $user */
        $user = $request->user();
        if ($user && $user->isPimpinan()) {
            abort(403);
        }

        $validated = $request->validate([
            'kegiatan_id' => ['required', 'integer'],
            'progres' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'persentase' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'tanggal' => ['nullable', 'date'],
            'tanggal_progres' => ['nullable', 'date'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $kegTable = $this->resolveKegiatanTable() ?? 'kegiatans';
        $kegiatan = DB::table($kegTable)->where('id', (int) $validated['kegiatan_id'])->first();
        if (!$kegiatan) {
            return back()->withInput()->withErrors(['kegiatan_id' => 'Kegiatan tidak ditemukan.']);
        }

        if ($user && $user->isOperator() && !empty($user->bidang_id) && (int) ($kegiatan->bidang_id ?? 0) !== (int) $user->bidang_id) {
            return back()->withInput()->withErrors(['kegiatan_id' => 'Kegiatan ini berada di luar bidang akun Anda.']);
        }

        $nilaiPersen = (float) ($validated['progres'] ?? $validated['persentase'] ?? 0);
        $tglFinal = $validated['tanggal'] ?? $validated['tanggal_progres'] ?? date('Y-m-d');
        $ketFinal = $validated['keterangan'] ?? '-';

        $tbl = $this->resolveProgresTable() ?? 'progres_kegiatan';
        $cols = Schema::hasTable($tbl) ? Schema::getColumnListing($tbl) : [];

        $payload = [
            'kegiatan_id' => (int) $kegiatan->id,
        ];

        foreach (['progres', 'persentase', 'capaian_persen', 'nilai'] as $colName) {
            if (in_array($colName, $cols)) {
                $payload[$colName] = $nilaiPersen;
            }
        }

        foreach (['tanggal', 'tanggal_progres'] as $tglCol) {
            if (in_array($tglCol, $cols)) {
                $payload[$tglCol] = $tglFinal;
            }
        }

        if (in_array('keterangan', $cols)) {
            $payload['keterangan'] = $ketFinal;
        }

        if (in_array('user_id', $cols) && $user) {
            $payload['user_id'] = $user->id;
        }

        $now = now();
        if (in_array('created_at', $cols)) {
            $payload['created_at'] = $now;
        }
        if (in_array('updated_at', $cols)) {
            $payload['updated_at'] = $now;
        }

        if (DB::getDriverName() === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF;');
        }
        DB::table($tbl)->insert($payload);
        if (DB::getDriverName() === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = ON;');
        }

        return redirect()->route('progres.index')->with('success', 'Progres kegiatan berhasil disimpan.');
    }

    public function destroy(Request $request, $id)
    {
        $this->__enforceUscRole(['administrator']);
        $this->__enforceOpWriteRole();
        $this->guardOperationalWrite();
        /** @var User $user */
        $user = $request->user();
        if ($user && $user->isPimpinan()) {
            abort(403);
        }

        $tbl = $this->resolveProgresTable() ?? 'progres_kegiatan';
        if (DB::getDriverName() === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF;');
        }
        DB::table($tbl)->where('id', (int) $id)->delete();
        if (DB::getDriverName() === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = ON;');
        }

        return redirect()->route('progres.index')->with('success', 'Data progres berhasil dihapus.');
    }

    private function isPimpinanRole(): bool
    {
        $raw = strtolower(trim((string) (auth()->user()->role ?? '')));
        $norm = match ($raw) {
            'admin', 'administrator', 'superadmin', 'super_admin' => 'administrator',
            'operator', 'operator_bidang', 'operator bidang', 'op_bidang' => 'operator',
            'pimpinan', 'kepala_dinas', 'kadis' => 'pimpinan',
            default => str_replace(' ', '_', $raw),
        };
        return $norm === 'pimpinan';
    }

    private function guardOperationalWrite(): void
    {
        if ($this->isPimpinanRole()) {
            abort(403, 'Pimpinan hanya memiliki akses lihat/baca pada modul ini.');
        }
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

    private function __enforceUscRole(array $allowed = ['administrator', 'operator']): void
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
