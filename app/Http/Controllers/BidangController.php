<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BidangController extends Controller
{
    public function index(Request $request): View
    {
        $bidang = Bidang::withCount(['users', 'kegiatan'])
            ->when($request->q, fn ($q, $kata) => $q->where(function ($w) use ($kata) {
                $w->where('nama', 'like', "%{$kata}%")->orWhere('kode', 'like', "%{$kata}%");
            }))
            ->orderBy('kode')
            ->paginate(10)
            ->withQueryString();

        return view('bidang.index', compact('bidang'));
    }

    public function store(Request $request): RedirectResponse
    {
        Bidang::create($this->validasi($request));

        return redirect()->route('bidang.index')->with('sukses', 'Bidang berhasil ditambahkan.');
    }

    public function update(Request $request, Bidang $bidang): RedirectResponse
    {
        $bidang->update($this->validasi($request, $bidang));

        return redirect()->route('bidang.index')->with('sukses', 'Bidang berhasil diperbarui.');
    }

    public function destroy(Bidang $bidang): RedirectResponse
    {
        if ($bidang->kegiatan()->exists()) {
            return back()->with('gagal', 'Bidang tidak dapat dihapus karena masih memiliki kegiatan.');
        }

        $bidang->delete(); // pengguna terkait otomatis bidang_id = NULL

        return redirect()->route('bidang.index')->with('sukses', 'Bidang berhasil dihapus.');
    }

    private function validasi(Request $request, ?Bidang $bidang = null): array
    {
        return $request->validate([
            'kode' => ['required', 'string', 'max:20', Rule::unique('bidang', 'kode')->ignore($bidang?->id)],
            'nama' => ['required', 'string', 'max:150'],
            'kepala' => ['nullable', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
        ]);
    }
}
