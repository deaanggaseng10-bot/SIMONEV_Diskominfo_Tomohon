<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use App\Models\Evaluasi;
use App\Models\Kegiatan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class EvaluasiController extends Controller
{
    private function resolveEvaluasiTable(): ?string
    {
        foreach (['evaluasis', 'evaluasi_kegiatan', 'evaluasi_kegiatans'] as $tbl) {
            if (Schema::hasTable($tbl)) {
                return $tbl;
            }
        }
        return null;
    }

    public function index(Request $request)
    {
        /** @var User $user */
        $user = $request->user();

        $query = Kegiatan::with('bidangRelasi');

        if ($user && $user->isOperator() && !empty($user->bidang_id)) {
            $query->where('bidang_id', (int) $user->bidang_id);
        }

        $qText = trim((string) ($request->q ?? $request->search ?? ''));
        if ($qText !== '') {
            $query->where(function ($sub) use ($qText) {
                $sub->where('nama_kegiatan', 'like', "%{$qText}%")
                    ->orWhere('kode', 'like', "%{$qText}%")
                    ->orWhere('kode_sub_kegiatan', 'like', "%{$qText}%")
                    ->orWhere('bidang', 'like', "%{$qText}%");
            });
        }

        $bidangFilter = $request->bidang_id ?? $request->bidang ?? null;
        if (!empty($bidangFilter) && $bidangFilter !== 'semua') {
            if (is_numeric($bidangFilter)) {
                $query->where('bidang_id', (int) $bidangFilter);
            } else {
                $query->where('bidang', 'like', "%{$bidangFilter}%");
            }
        }

        $kegiatan = $query->orderBy('id')->get()->values();
        $bidangs = Schema::hasTable('bidangs') ? Bidang::orderBy('id')->get() : collect();

        $evaluasiTable = $this->resolveEvaluasiTable();
        $evaluasis = $evaluasiTable
            ? Evaluasi::with('kegiatan')->orderByDesc('id')->get()
            : collect();

        return view('evaluasi.index', compact('kegiatan', 'bidangs', 'evaluasis'));
    }

    public function create(Request $request)
    {
        $this->__enforceUscRole();
        $this->__enforceEvalWriteRole();
        $this->guardEvaluasiWrite();
        /** @var User $user */
        $user = $request->user();
        if ($user && $user->isPimpinan()) {
            abort(403);
        }

        $kegiatanQuery = Kegiatan::orderBy('nama_kegiatan');
        if ($user && $user->isOperator() && !empty($user->bidang_id)) {
            $kegiatanQuery->where('bidang_id', (int) $user->bidang_id);
        }
        $kegiatanList = $kegiatanQuery->get();

        return view('evaluasi.create', compact('kegiatanList'));
    }

    public function store(Request $request)
    {
        $this->__enforceUscRole();
        $this->__enforceEvalWriteRole();
        $this->guardEvaluasiWrite();
        /** @var User $user */
        $user = $request->user();
        if ($user && $user->isPimpinan()) {
            abort(403);
        }

        $validated = $request->validate([
            'kegiatan_id' => ['required', 'integer'],
            'evaluasi' => ['required', 'string'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $kegiatan = Kegiatan::findOrFail($validated['kegiatan_id']);

        Evaluasi::create([
            'kegiatan_id' => $kegiatan->id,
            'evaluasi' => $validated['evaluasi'],
            'keterangan' => $validated['keterangan'] ?? null,
        ]);

        return redirect()->route('evaluasi.index')->with('success', 'Catatan evaluasi berhasil disimpan.');
    }

    public function destroy(Request $request, $id)
    {
        $this->__enforceUscRole(['administrator']);
        $this->__enforceEvalWriteRole();
        $this->guardEvaluasiWrite();
        /** @var User $user */
        $user = $request->user();
        if ($user && $user->isPimpinan()) {
            abort(403);
        }

        $evaluasi = Evaluasi::findOrFail($id);
        $evaluasi->delete();

        return redirect()->route('evaluasi.index')->with('success', 'Catatan evaluasi dihapus.');
    }

    private function guardEvaluasiWrite(): void
    {
        $raw = strtolower(trim((string) (auth()->user()->role ?? '')));
        $norm = match ($raw) {
            'admin', 'administrator', 'superadmin', 'super_admin' => 'administrator',
            'operator', 'operator_bidang', 'operator bidang', 'op_bidang' => 'operator',
            'pimpinan', 'kepala_dinas', 'kadis' => 'pimpinan',
            default => str_replace(' ', '_', $raw),
        };
        if (! in_array($norm, ['administrator', 'pimpinan'], true)) {
            abort(403, 'Operator Bidang tidak memiliki hak akses mengubah Evaluasi.');
        }
    }

    private function __enforceEvalWriteRole(): void
    {
        $raw = strtolower(trim((string) (auth()->user()->role ?? '')));
        $norm = match ($raw) {
            'admin', 'administrator', 'superadmin', 'super_admin' => 'administrator',
            'operator', 'operator_bidang', 'operator bidang', 'op_bidang' => 'operator',
            'pimpinan', 'kepala_dinas', 'kadis' => 'pimpinan',
            default => str_replace(' ', '_', $raw),
        };
        if (! in_array($norm, ['administrator', 'pimpinan'], true)) {
            abort(403, 'Akses ditolak: hanya Administrator dan Pimpinan yang dapat mengubah Evaluasi.');
        }
    }

    private function __enforceUscRole(array $allowed = ['administrator', 'pimpinan']): void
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
