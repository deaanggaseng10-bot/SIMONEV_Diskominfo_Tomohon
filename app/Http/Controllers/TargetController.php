<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use App\Models\Kegiatan;
use App\Models\TargetKegiatan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TargetController extends Controller
{
    public function index(Request $request): View
    {
        $user = $this->user();

        $targets = TargetKegiatan::with('kegiatan.bidang')
            ->withSum('realisasi as realisasi_total', 'nilai')
            ->whereHas('kegiatan', fn ($q) => $q->visibleTo($user))
            ->when($request->kegiatan_id, fn ($q, $id) => $q->where('kegiatan_id', $id))
            ->when($request->q, fn ($q, $kata) => $q->where('indikator', 'like', "%{$kata}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('target.index', [
            'targets' => $targets,
            'pilihanKegiatan' => $this->pilihanKegiatan(),
            'filterKegiatan' => $this->filterKegiatan(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);
        $this->kegiatanBisaDikelola($data['kegiatan_id']);
        TargetKegiatan::create($data);

        return back()->with('sukses', 'Target kegiatan berhasil ditambahkan.');
    }

    public function update(Request $request, TargetKegiatan $target): RedirectResponse
    {
        $this->pastikanBisaKelola($target->kegiatan);
        $data = $this->validasi($request);
        $this->kegiatanBisaDikelola($data['kegiatan_id']);

        // Target yang sudah punya realisasi tidak boleh dipindah ke kegiatan lain.
        if ((int) $data['kegiatan_id'] !== $target->kegiatan_id && $target->realisasi()->exists()) {
            return back()->with('gagal', 'Target sudah memiliki realisasi sehingga tidak dapat dipindahkan ke kegiatan lain.');
        }

        $target->update($data);

        return back()->with('sukses', 'Target kegiatan berhasil diperbarui.');
    }

    public function destroy(TargetKegiatan $target): RedirectResponse
    {
        $this->pastikanBisaKelola($target->kegiatan);
        $target->delete(); // realisasi terkait ikut terhapus

        return back()->with('sukses', 'Target kegiatan berhasil dihapus (beserta realisasinya).');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'kegiatan_id' => ['required', 'exists:kegiatan,id'],
            'indikator' => ['required', 'string', 'max:255'],
            'satuan' => ['required', 'string', 'max:50'],
            'nilai_target' => ['required', 'numeric', 'gt:0', 'max:9999999999999'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ]);
    }
}
