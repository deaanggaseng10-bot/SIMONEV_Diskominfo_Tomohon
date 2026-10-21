<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use App\Models\ProgresKegiatan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProgresController extends Controller
{
    public function index(Request $request): View
    {
        $user = $this->user();

        $progres = ProgresKegiatan::with(['kegiatan.bidang', 'pelapor'])
            ->whereHas('kegiatan', fn ($q) => $q->visibleTo($user))
            ->when($request->kegiatan_id, fn ($q, $id) => $q->where('kegiatan_id', $id))
            ->when($request->dari, fn ($q, $d) => $q->whereDate('tanggal', '>=', $d))
            ->when($request->sampai, fn ($q, $d) => $q->whereDate('tanggal', '<=', $d))
            ->orderByDesc('tanggal')->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('progres.index', [
            'progres' => $progres,
            'pilihanKegiatan' => $this->pilihanKegiatan(),
            'filterKegiatan' => $this->filterKegiatan(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);
        $kegiatan = $this->kegiatanBisaDikelola($data['kegiatan_id']);
        $data['user_id'] = $this->user()->id;

        ProgresKegiatan::create($data);
        $kegiatan->refresh()->sinkronkanProgres();

        Notifikasi::kePemantau(
            'Progres baru dilaporkan',
            $kegiatan->nama.' — '.$data['persentase'].'%',
            route('kegiatan.show', $kegiatan),
            'graph-up-arrow'
        );

        return back()->with('sukses', 'Progres kegiatan berhasil dicatat.');
    }

    public function update(Request $request, ProgresKegiatan $progres): RedirectResponse
    {
        $this->pastikanBisaKelola($progres->kegiatan);
        $data = $this->validasi($request);
        $kegiatanBaru = $this->kegiatanBisaDikelola($data['kegiatan_id']);
        $kegiatanLama = $progres->kegiatan;

        $progres->update($data);

        $kegiatanLama->refresh()->sinkronkanProgres();
        if ($kegiatanBaru->id !== $kegiatanLama->id) {
            $kegiatanBaru->refresh()->sinkronkanProgres();
        }

        return back()->with('sukses', 'Catatan progres berhasil diperbarui.');
    }

    public function destroy(ProgresKegiatan $progres): RedirectResponse
    {
        $kegiatan = $progres->kegiatan;
        $this->pastikanBisaKelola($kegiatan);

        $progres->delete();
        $kegiatan->refresh()->sinkronkanProgres();

        return back()->with('sukses', 'Catatan progres berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'kegiatan_id' => ['required', 'exists:kegiatan,id'],
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'persentase' => ['required', 'integer', 'between:0,100'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);
    }
}
