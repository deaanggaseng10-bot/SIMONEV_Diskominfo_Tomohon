<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use App\Models\Kegiatan;
use App\Models\Notifikasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KegiatanController extends Controller
{
    public function index(Request $request): View
    {
        $user = $this->user();

        $kegiatan = Kegiatan::visibleTo($user)
            ->with('bidang')
            ->denganCapaian()
            ->when($request->q, fn ($q, $kata) => $q->where(function ($w) use ($kata) {
                $w->where('nama', 'like', "%{$kata}%")->orWhere('kode', 'like', "%{$kata}%");
            }))
            ->when($request->bidang_id, fn ($q, $id) => $q->where('bidang_id', $id))
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest('tanggal_mulai')
            ->paginate(10)
            ->withQueryString();

        $bidang = Bidang::orderBy('kode')->get();

        return view('kegiatan.index', compact('kegiatan', 'bidang'));
    }

    public function show(Kegiatan $kegiatan): View
    {
        $this->pastikanBisaLihat($kegiatan);

        $kegiatan->load([
            'bidang', 'pembuat',
            'targets' => fn ($q) => $q->withSum('realisasi as realisasi_total', 'nilai'),
            'riwayatProgres' => fn ($q) => $q->with('pelapor')->orderByDesc('tanggal')->orderByDesc('id'),
            'dokumentasi' => fn ($q) => $q->latest(),
            'evaluasi' => fn ($q) => $q->with('evaluator')->latest(),
        ]);
        $kegiatan->loadSum('realisasi as serapan_total', 'anggaran');

        // Data grafik riwayat progres (urut tanggal naik)
        $grafik = $kegiatan->riwayatProgres->sortBy('tanggal')->values();

        return view('kegiatan.show', compact('kegiatan', 'grafik'));
    }

    public function create(): View
    {
        return view('kegiatan.form', [
            'kegiatan' => new Kegiatan(['status' => 'belum_mulai']),
            'bidang' => $this->bidangUntukUser(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);
        $data['created_by'] = $this->user()->id;
        $data['persen_progres'] = 0;
        $kegiatan = Kegiatan::create($data);

        Notifikasi::keBidang($kegiatan->bidang_id, 'Kegiatan baru', $kegiatan->nama, route('kegiatan.show', $kegiatan), 'calendar-plus');
        if ($this->user()->isOperator()) {
            Notifikasi::kePemantau('Kegiatan baru ditambahkan', $kegiatan->nama, route('kegiatan.show', $kegiatan), 'calendar-plus');
        }

        return redirect()->route('kegiatan.show', $kegiatan)->with('sukses', 'Kegiatan berhasil ditambahkan. Silakan tambahkan target kegiatan.');
    }

    public function edit(Kegiatan $kegiatan): View
    {
        $this->pastikanBisaKelola($kegiatan);

        return view('kegiatan.form', [
            'kegiatan' => $kegiatan,
            'bidang' => $this->bidangUntukUser(),
        ]);
    }

    public function update(Request $request, Kegiatan $kegiatan): RedirectResponse
    {
        $this->pastikanBisaKelola($kegiatan);
        $kegiatan->update($this->validasi($request, $kegiatan));

        return redirect()->route('kegiatan.show', $kegiatan)->with('sukses', 'Kegiatan berhasil diperbarui.');
    }

    public function destroy(Kegiatan $kegiatan): RedirectResponse
    {
        // Hapus file dokumentasi dari penyimpanan terlebih dahulu.
        foreach ($kegiatan->dokumentasi as $dok) {
            Storage::disk('local')->delete($dok->path);
        }
        $kegiatan->delete(); // target, progres, realisasi, dokumentasi, evaluasi ikut terhapus (cascade)

        return redirect()->route('kegiatan.index')->with('sukses', 'Kegiatan beserta seluruh datanya berhasil dihapus.');
    }

    private function bidangUntukUser()
    {
        $user = $this->user();
        $q = Bidang::orderBy('kode');
        if ($user->isOperator()) {
            $q->where('id', $user->bidang_id ?? 0);
        }

        return $q->get();
    }

    private function validasi(Request $request, ?Kegiatan $kegiatan = null): array
    {
        $data = $request->validate([
            'bidang_id' => ['required', 'exists:bidang,id'],
            'kode' => ['required', 'string', 'max:30', Rule::unique('kegiatan', 'kode')->ignore($kegiatan?->id)],
            'nama' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:3000'],
            'lokasi' => ['nullable', 'string', 'max:255'],
            'penanggung_jawab' => ['nullable', 'string', 'max:150'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'anggaran' => ['required', 'numeric', 'min:0', 'max:999999999999999'],
            'sumber_dana' => ['nullable', 'string', 'max:100'],
            'status' => ['required', Rule::in(array_keys(Kegiatan::STATUS))],
        ]);

        // Operator hanya boleh membuat/mengubah kegiatan pada bidangnya sendiri.
        if ($this->user()->isOperator()) {
            $data['bidang_id'] = $this->user()->bidang_id;
        }

        return $data;
    }
}
