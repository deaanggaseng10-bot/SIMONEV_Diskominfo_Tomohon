<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use App\Models\RealisasiKegiatan;
use App\Models\TargetKegiatan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RealisasiController extends Controller
{
    public function index(Request $request): View
    {
        $user = $this->user();

        $realisasi = RealisasiKegiatan::with(['kegiatan.bidang', 'target', 'pelapor'])
            ->whereHas('kegiatan', fn ($q) => $q->visibleTo($user))
            ->when($request->kegiatan_id, fn ($q, $id) => $q->where('kegiatan_id', $id))
            ->when($request->dari, fn ($q, $d) => $q->whereDate('tanggal', '>=', $d))
            ->when($request->sampai, fn ($q, $d) => $q->whereDate('tanggal', '<=', $d))
            ->orderByDesc('tanggal')->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $pilihan = $this->pilihanKegiatan();
        $targetPilihan = TargetKegiatan::whereIn('kegiatan_id', $pilihan->pluck('id'))
            ->orderBy('indikator')->get(['id', 'kegiatan_id', 'indikator', 'satuan']);

        return view('realisasi.index', [
            'realisasi' => $realisasi,
            'pilihanKegiatan' => $pilihan,
            'targetPilihan' => $targetPilihan,
            'filterKegiatan' => $this->filterKegiatan(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);
        $kegiatan = $this->kegiatanBisaDikelola($data['kegiatan_id']);
        $data['user_id'] = $this->user()->id;

        RealisasiKegiatan::create($data);

        Notifikasi::kePemantau(
            'Realisasi baru dicatat',
            $kegiatan->nama,
            route('evaluasi.show', $kegiatan),
            'clipboard-check'
        );

        return back()->with('sukses', 'Realisasi kegiatan berhasil dicatat.');
    }

    public function update(Request $request, RealisasiKegiatan $realisasi): RedirectResponse
    {
        $this->pastikanBisaKelola($realisasi->kegiatan);
        $data = $this->validasi($request);
        $this->kegiatanBisaDikelola($data['kegiatan_id']);

        $realisasi->update($data);

        return back()->with('sukses', 'Realisasi kegiatan berhasil diperbarui.');
    }

    public function destroy(RealisasiKegiatan $realisasi): RedirectResponse
    {
        $this->pastikanBisaKelola($realisasi->kegiatan);
        $realisasi->delete();

        return back()->with('sukses', 'Realisasi kegiatan berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'kegiatan_id' => ['required', 'exists:kegiatan,id'],
            'target_id' => ['required', 'exists:target_kegiatan,id'],
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'nilai' => ['required', 'numeric', 'min:0', 'max:9999999999999'],
            'anggaran' => ['nullable', 'numeric', 'min:0', 'max:999999999999999'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ]);
        $data['anggaran'] = $data['anggaran'] ?? 0;

        // Target harus milik kegiatan yang dipilih.
        $cocok = TargetKegiatan::where('id', $data['target_id'])->where('kegiatan_id', $data['kegiatan_id'])->exists();
        if (! $cocok) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'target_id' => 'Indikator target tidak sesuai dengan kegiatan yang dipilih.',
            ]);
        }

        return $data;
    }
}
