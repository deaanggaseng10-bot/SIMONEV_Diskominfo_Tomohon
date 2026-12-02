<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use App\Models\Kegiatan;
use App\Models\Target;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class TargetController extends Controller
{
    private function kegiatanDiizinkan(User $user)
    {
        $query = Kegiatan::with('bidangRelasi')->orderBy('nama_kegiatan');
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
        $kegiatanIds = $kegiatanDiizinkan->pluck('id');

        $targetTable = Schema::hasTable('targets') ? 'targets' : (Schema::hasTable('target') ? 'target' : null);

        if ($targetTable) {
            $query = Target::with('kegiatan.bidangRelasi')
                ->whereIn('kegiatan_id', $kegiatanIds);

            $keyword = $request->filled('q')
                ? trim((string) $request->q)
                : ($request->filled('search') ? trim((string) $request->search) : '');

            if ($keyword !== '') {
                $query->where(function ($sub) use ($keyword) {
                    $sub->where('uraian_target', 'like', "%{$keyword}%")
                        ->orWhereHas('kegiatan', function ($kq) use ($keyword) {
                            $kq->where('nama_kegiatan', 'like', "%{$keyword}%")
                                ->orWhere('kode', 'like', "%{$keyword}%")
                                ->orWhere('kode_sub_kegiatan', 'like', "%{$keyword}%");
                        });
                });
            }

            if ($request->filled('bidang_id') && $request->bidang_id !== 'semua') {
                $bidangFilterId = (int) $request->bidang_id;
                $query->whereHas('kegiatan', function ($kq) use ($bidangFilterId) {
                    $kq->where('bidang_id', $bidangFilterId);
                });
            } elseif ($request->filled('bidang') && $request->bidang !== 'semua') {
                $bidangFilter = trim((string) $request->bidang);
                $query->whereHas('kegiatan', function ($kq) use ($bidangFilter) {
                    $kq->where('bidang', 'like', "%{$bidangFilter}%")
                        ->orWhereHas('bidangRelasi', function ($bq) use ($bidangFilter) {
                            $bq->where('nama', 'like', "%{$bidangFilter}%");
                        });
                });
            }

            $targets = $query->orderByDesc('id')->get();
        } else {
            $targets = collect();
        }

        $bidangs = Schema::hasTable('bidangs') ? Bidang::orderBy('id')->get() : collect();

        return view('target.index', compact('targets', 'bidangs', 'kegiatanDiizinkan'));
    }

    public function create(Request $request)
    {
        $this->__enforceUscRole();
        $this->__enforceOpWriteRole();
        /** @var User $user */
        $user = $request->user();
        if ($user->isPimpinan()) {
            abort(403);
        }

        $kegiatanList = $this->kegiatanDiizinkan($user);
        return view('target.create', compact('kegiatanList'));
    }

    public function store(Request $request)
    {
        $this->__enforceUscRole();
        $this->__enforceOpWriteRole();
        $this->guardOperationalWrite();
        /** @var User $user */
        $user = $request->user();
        if ($user->isPimpinan()) {
            abort(403);
        }

        $validated = $request->validate([
            'kegiatan_id' => ['required', 'integer'],
            'uraian_target' => ['nullable', 'string', 'max:255'],
            'target_volume' => ['nullable', 'numeric', 'min:0'],
            'nilai' => ['nullable', 'numeric', 'min:0'],
            'satuan' => ['nullable', 'string', 'max:100'],
            'tw1' => ['nullable', 'numeric', 'min:0'],
            'tw2' => ['nullable', 'numeric', 'min:0'],
            'tw3' => ['nullable', 'numeric', 'min:0'],
            'tw4' => ['nullable', 'numeric', 'min:0'],
            'status' => ['nullable', 'string', 'max:50'],
        ]);

        $kegiatan = Kegiatan::findOrFail($validated['kegiatan_id']);
        $this->authorize('update', $kegiatan);

        $volumeFinal = $validated['target_volume'] ?? $validated['nilai'] ?? 0;
        $satuanFinal = $validated['satuan'] ?? ($kegiatan->satuan ?: 'Unit');
        $uraian = $validated['uraian_target'] ?: ($kegiatan->nama_kegiatan . ' - Target ' . $volumeFinal . ' ' . $satuanFinal);

        Target::create([
            'kegiatan_id' => $kegiatan->id,
            'uraian_target' => $uraian,
            'target_volume' => $volumeFinal,
            'nilai' => $volumeFinal,
            'satuan' => $satuanFinal,
            'tw1' => $validated['tw1'] ?? null,
            'tw2' => $validated['tw2'] ?? null,
            'tw3' => $validated['tw3'] ?? null,
            'tw4' => $validated['tw4'] ?? null,
            'status' => $validated['status'] ?? 'Aktif',
        ]);

        if ($kegiatan->target_volume === null || (float) $kegiatan->target_volume <= 0) {
            $kegiatan->update([
                'target_volume' => $volumeFinal,
                'satuan' => $kegiatan->satuan ?: $satuanFinal,
            ]);
        }

        return redirect()->route('target.index')->with('success', 'Target indikator berhasil disimpan.');
    }

    public function edit(Request $request, $id)
    {
        $this->__enforceUscRole();
        $this->__enforceOpWriteRole();
        /** @var User $user */
        $user = $request->user();
        if ($user->isPimpinan()) {
            abort(403);
        }

        $target = Target::findOrFail($id);
        if ($target->kegiatan) {
            $this->authorize('update', $target->kegiatan);
        }

        $kegiatanList = $this->kegiatanDiizinkan($user);
        return view('target.edit', compact('target', 'kegiatanList'));
    }

    public function update(Request $request, $id)
    {
        $this->__enforceUscRole();
        $this->__enforceOpWriteRole();
        $this->guardOperationalWrite();
        /** @var User $user */
        $user = $request->user();
        if ($user->isPimpinan()) {
            abort(403);
        }

        $target = Target::findOrFail($id);
        $kegiatan = Kegiatan::findOrFail($request->kegiatan_id ?? $target->kegiatan_id);
        $this->authorize('update', $kegiatan);

        $validated = $request->validate([
            'kegiatan_id' => ['required', 'integer'],
            'uraian_target' => ['nullable', 'string', 'max:255'],
            'target_volume' => ['nullable', 'numeric', 'min:0'],
            'nilai' => ['nullable', 'numeric', 'min:0'],
            'satuan' => ['nullable', 'string', 'max:100'],
            'tw1' => ['nullable', 'numeric', 'min:0'],
            'tw2' => ['nullable', 'numeric', 'min:0'],
            'tw3' => ['nullable', 'numeric', 'min:0'],
            'tw4' => ['nullable', 'numeric', 'min:0'],
            'status' => ['nullable', 'string', 'max:50'],
        ]);

        $volumeFinal = $validated['target_volume'] ?? $validated['nilai'] ?? $target->nilai ?? 0;
        $satuanFinal = $validated['satuan'] ?? ($target->satuan ?: ($kegiatan->satuan ?: 'Unit'));

        $target->update([
            'kegiatan_id' => $kegiatan->id,
            'uraian_target' => $validated['uraian_target'] ?: ($kegiatan->nama_kegiatan . ' - Target ' . $volumeFinal . ' ' . $satuanFinal),
            'target_volume' => $volumeFinal,
            'nilai' => $volumeFinal,
            'satuan' => $satuanFinal,
            'tw1' => $validated['tw1'] ?? null,
            'tw2' => $validated['tw2'] ?? null,
            'tw3' => $validated['tw3'] ?? null,
            'tw4' => $validated['tw4'] ?? null,
            'status' => $validated['status'] ?? 'Aktif',
        ]);

        return redirect()->route('target.index')->with('success', 'Target indikator berhasil diperbarui.');
    }

    public function destroy(Request $request, $id)
    {
        $this->__enforceUscRole(['administrator']);
        $this->__enforceOpWriteRole();
        $this->guardOperationalWrite();
        /** @var User $user */
        $user = $request->user();
        if ($user->isPimpinan()) {
            abort(403);
        }

        $target = Target::findOrFail($id);
        if ($target->kegiatan) {
            $this->authorize('update', $target->kegiatan);
        }

        $target->delete();

        return redirect()->route('target.index')->with('success', 'Target kegiatan berhasil dihapus.');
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
