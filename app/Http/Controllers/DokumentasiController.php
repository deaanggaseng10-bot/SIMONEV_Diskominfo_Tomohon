<?php

namespace App\Http\Controllers;

use App\Models\DokumentasiKegiatan;
use App\Models\Notifikasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DokumentasiController extends Controller
{
    private const MIMES = 'jpg,jpeg,png,webp,pdf,doc,docx,xls,xlsx,ppt,pptx';

    public function index(Request $request): View
    {
        $user = $this->user();

        $dokumentasi = DokumentasiKegiatan::with(['kegiatan.bidang', 'pengunggah'])
            ->whereHas('kegiatan', fn ($q) => $q->visibleTo($user))
            ->when($request->kegiatan_id, fn ($q, $id) => $q->where('kegiatan_id', $id))
            ->when($request->q, fn ($q, $kata) => $q->where('judul', 'like', "%{$kata}%"))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('dokumentasi.index', [
            'dokumentasi' => $dokumentasi,
            'pilihanKegiatan' => $this->pilihanKegiatan(),
            'filterKegiatan' => $this->filterKegiatan(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'kegiatan_id' => ['required', 'exists:kegiatan,id'],
            'judul' => ['required', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
            'berkas' => ['required', 'file', 'mimes:'.self::MIMES, 'max:5120'],
        ]);
        $kegiatan = $this->kegiatanBisaDikelola($data['kegiatan_id']);

        $berkas = $request->file('berkas');
        $path = $berkas->storeAs(
            'dokumentasi/'.$kegiatan->id,
            Str::uuid().'.'.$berkas->extension(),
            'local'
        );

        DokumentasiKegiatan::create([
            'kegiatan_id' => $kegiatan->id,
            'user_id' => $this->user()->id,
            'judul' => $data['judul'],
            'keterangan' => $data['keterangan'] ?? null,
            'path' => $path,
            'nama_asli' => $berkas->getClientOriginalName(),
            'mime' => $berkas->getMimeType(),
            'ukuran' => $berkas->getSize(),
        ]);

        Notifikasi::kePemantau('Dokumentasi baru diunggah', $data['judul'].' — '.$kegiatan->nama, route('kegiatan.show', $kegiatan), 'images');

        return back()->with('sukses', 'Dokumentasi berhasil diunggah.');
    }

    public function update(Request $request, DokumentasiKegiatan $dokumentasi): RedirectResponse
    {
        $this->pastikanBisaKelola($dokumentasi->kegiatan);

        $data = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
            'berkas' => ['nullable', 'file', 'mimes:'.self::MIMES, 'max:5120'],
        ]);

        $dokumentasi->judul = $data['judul'];
        $dokumentasi->keterangan = $data['keterangan'] ?? null;

        if ($request->hasFile('berkas')) {
            $berkas = $request->file('berkas');
            Storage::disk('local')->delete($dokumentasi->path);
            $dokumentasi->path = $berkas->storeAs(
                'dokumentasi/'.$dokumentasi->kegiatan_id,
                Str::uuid().'.'.$berkas->extension(),
                'local'
            );
            $dokumentasi->nama_asli = $berkas->getClientOriginalName();
            $dokumentasi->mime = $berkas->getMimeType();
            $dokumentasi->ukuran = $berkas->getSize();
        }

        $dokumentasi->save();

        return back()->with('sukses', 'Dokumentasi berhasil diperbarui.');
    }

    public function destroy(DokumentasiKegiatan $dokumentasi): RedirectResponse
    {
        $this->pastikanBisaKelola($dokumentasi->kegiatan);

        Storage::disk('local')->delete($dokumentasi->path);
        $dokumentasi->delete();

        return back()->with('sukses', 'Dokumentasi berhasil dihapus.');
    }

    /** Tampilkan berkas (gambar/PDF) langsung di browser — hanya untuk yang berhak. */
    public function lihat(DokumentasiKegiatan $dokumentasi): BinaryFileResponse
    {
        $this->pastikanBisaLihat($dokumentasi->kegiatan);
        abort_unless(Storage::disk('local')->exists($dokumentasi->path), 404, 'Berkas tidak ditemukan.');

        if (! ($dokumentasi->is_gambar || $dokumentasi->is_pdf)) {
            return $this->unduh($dokumentasi);
        }

        return response()->file(Storage::disk('local')->path($dokumentasi->path), [
            'Content-Type' => $dokumentasi->mime,
        ]);
    }

    public function unduh(DokumentasiKegiatan $dokumentasi): BinaryFileResponse
    {
        $this->pastikanBisaLihat($dokumentasi->kegiatan);
        abort_unless(Storage::disk('local')->exists($dokumentasi->path), 404, 'Berkas tidak ditemukan.');

        return response()->download(Storage::disk('local')->path($dokumentasi->path), $dokumentasi->nama_asli);
    }
}
