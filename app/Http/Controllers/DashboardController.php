<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use App\Models\Kegiatan;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = $this->user();

        $semua = Kegiatan::visibleTo($user)->with('bidang')->denganCapaian()->orderBy('kode')->get();

        $total = $semua->count();
        $denganTarget = $semua->filter(fn ($k) => $k->capaian !== null);
        $rataCapaian = $denganTarget->count() ? (float) $denganTarget->avg('capaian') : 0;

        $totalPagu = (float) $semua->sum('anggaran');
        $totalSerapan = (float) $semua->sum(fn ($k) => $k->serapan);
        $persenSerapan = $totalPagu > 0 ? $totalSerapan / $totalPagu * 100 : 0;

        // "Perlu perhatian" = kategori Kurang (sama dengan prototipe HTML)
        $perluPerhatian = $denganTarget->filter(fn ($k) => kategori_capaian($k->capaian)[0] === 'Kurang')->count();
        $terlambat = $semua->filter(fn ($k) => $k->terlambat)->count();

        // Kartu per bidang (operator hanya melihat bidangnya)
        $daftarBidang = Bidang::orderBy('id')->get();
        if ($user->isOperator()) {
            $daftarBidang = $daftarBidang->where('id', $user->bidang_id)->values();
        }
        $kartuBidang = $daftarBidang->map(function ($b, $i) use ($semua) {
            $list = $semua->where('bidang_id', $b->id);
            $cap = $list->filter(fn ($k) => $k->capaian !== null);
            $pagu = (float) $list->sum('anggaran');

            return [
                'id' => $b->id,
                'nama' => $b->nama,
                'warna' => warna_bidang($i),
                'jumlah' => $list->count(),
                'capaian' => $cap->count() ? (float) $cap->avg('capaian') : 0,
                'serapan' => $pagu > 0 ? (float) $list->sum(fn ($k) => $k->serapan) / $pagu * 100 : 0,
            ];
        });

        return view('dashboard', compact(
            'semua', 'total', 'rataCapaian', 'totalPagu', 'totalSerapan', 'persenSerapan',
            'perluPerhatian', 'terlambat', 'kartuBidang'
        ));
    }
}
