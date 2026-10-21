<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use App\Models\EvaluasiKegiatan;
use App\Models\Kegiatan;
use App\Models\Notifikasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EvaluasiController extends Controller
{
    public function index(Request $request): View
    {
        $kegiatan = Kegiatan::visibleTo($this->user())
            ->with('bidang')
            ->denganCapaian()
            ->withCount('evaluasi')
            ->when($request->q, fn ($q, $kata) => $q->where(function ($w) use ($kata) {
                $w->where('nama', 'like', "%{$kata}%")->orWhere('kode', 'like', "%{$kata}%");
            }))
            ->when($request->bidang_id, fn ($q, $id) => $q->where('bidang_id', $id))
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest('tanggal_mulai')
            ->paginate(10)
            ->withQueryString();

        return view('evaluasi.index', [
            'kegiatan' => $kegiatan,
            'bidang' => Bidang::orderBy('kode')->get(),
        ]);
    }

    public function show(Kegiatan $kegiatan): View
    {
        $this->pastikanBisaLihat($kegiatan);

        $kegiatan->load([
            'bidang',
            'targets' => fn ($q) => $q->withSum('realisasi as realisasi_total', 'nilai'),
            'evaluasi' => fn ($q) => $q->with('evaluator')->latest(),
        ]);
        $kegiatan->loadSum('realisasi as serapan_total', 'anggaran');

        return view('evaluasi.show', compact('kegiatan'));
    }

    public function store(Request $request, Kegiatan $kegiatan): RedirectResponse
    {
        $data = $this->validasi($request);

        $kegiatan->load(['targets' => fn ($q) => $q->withSum('realisasi as realisasi_total', 'nilai')]);
        $capaian = $kegiatan->capaian;
        $data['capaian'] = $capaian;
        $data['kategori'] = kategori_capaian($capaian)[0];
        $data['user_id'] = $this->user()->id;
        $kegiatan->evaluasi()->create($data);

        Notifikasi::keBidang($kegiatan->bidang_id, 'Evaluasi baru pada kegiatan Anda', $kegiatan->nama, route('evaluasi.show', $kegiatan), 'clipboard-data');

        return back()->with('sukses', 'Catatan evaluasi berhasil disimpan.');
    }

    public function update(Request $request, EvaluasiKegiatan $catatan): RedirectResponse
    {
        $this->pastikanHakCatatan($catatan);
        $catatan->update($this->validasi($request));

        return back()->with('sukses', 'Catatan evaluasi berhasil diperbarui.');
    }

    public function destroy(EvaluasiKegiatan $catatan): RedirectResponse
    {
        $this->pastikanHakCatatan($catatan);
        $catatan->delete();

        return back()->with('sukses', 'Catatan evaluasi berhasil dihapus.');
    }

    /** Admin boleh semua; pimpinan hanya catatan miliknya sendiri. */
    private function pastikanHakCatatan(EvaluasiKegiatan $catatan): void
    {
        $user = $this->user();
        abort_unless($user->isAdmin() || $catatan->user_id === $user->id, 403, 'Anda hanya dapat mengubah catatan evaluasi milik sendiri.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'periode' => ['required', 'string', 'max:100'],
            'kendala' => ['nullable', 'string', 'max:2000'],
            'rekomendasi' => ['required', 'string', 'max:2000'],
            'tindak_lanjut' => ['nullable', 'string', 'max:2000'],
        ]);
    }
}
