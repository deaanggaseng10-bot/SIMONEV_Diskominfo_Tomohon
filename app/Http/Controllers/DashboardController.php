<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use App\Models\Kegiatan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        /** @var User $user */
        $user = $request->user();

        $query = Kegiatan::with('bidangRelasi')->orderBy('id');

        if ($user && $user->isOperator() && !empty($user->bidang_id)) {
            $query->where('bidang_id', (int) $user->bidang_id);
        }

        $allKegiatan = $query->get();

        $progresTbl = Kegiatan::progresTableName();
        $realisasiTbl = Kegiatan::realisasiTableName();
        $targetTbl = Kegiatan::targetTableName();

        $progresCols = $progresTbl ? Schema::getColumnListing($progresTbl) : [];
        $progCol = in_array('progres', $progresCols)
            ? 'progres'
            : (in_array('persentase', $progresCols) ? 'persentase' : null);

        $realisasiCols = $realisasiTbl ? Schema::getColumnListing($realisasiTbl) : [];
        $realCol = in_array('nilai_realisasi', $realisasiCols)
            ? 'nilai_realisasi'
            : (in_array('realisasi_anggaran', $realisasiCols)
                ? 'realisasi_anggaran'
                : (in_array('jumlah', $realisasiCols) ? 'jumlah' : null));

        $targetCols = $targetTbl ? Schema::getColumnListing($targetTbl) : [];

        $totalPagu = 0.0;
        $totalRealisasiRp = 0.0;
        $sumCapaian = 0.0;
        $perluPerhatian = 0;
        $terlambat = 0;

        foreach ($allKegiatan as $item) {
            $pagu = $item->pagu_numeric;
            $totalPagu += $pagu;

            $realRp = 0.0;
            if ($realisasiTbl && $realCol) {
                $realRp = (float) DB::table($realisasiTbl)
                    ->where('kegiatan_id', $item->id)
                    ->sum($realCol);
            }
            $totalRealisasiRp += $realRp;

            $serapanItem = $pagu > 0
                ? round(min(100, max(0, ($realRp / $pagu) * 100)), 2)
                : 0.0;

            // Hitung capaian dari progres/target
            $capaianItem = 0.0;
            $hasTarget = ($item->target_volume !== null && (float) $item->target_volume > 0);
            $hasProgres = false;

            if ($targetTbl && !$hasTarget) {
                if (in_array('target_volume', $targetCols)) {
                    $hasTarget = (float) DB::table($targetTbl)->where('kegiatan_id', $item->id)->sum('target_volume') > 0;
                } elseif (in_array('nilai', $targetCols)) {
                    $hasTarget = (float) DB::table($targetTbl)->where('kegiatan_id', $item->id)->sum('nilai') > 0;
                } else {
                    $hasTarget = DB::table($targetTbl)->where('kegiatan_id', $item->id)->exists();
                }
            }

            if ($progresTbl && $progCol) {
                $maxP = (float) DB::table($progresTbl)->where('kegiatan_id', $item->id)->max($progCol);
                if ($maxP > 0) {
                    $capaianItem = round(min(100, max(0, $maxP)), 2);
                    $hasProgres = true;
                } elseif (DB::table($progresTbl)->where('kegiatan_id', $item->id)->exists()) {
                    $hasProgres = true;
                }
            }

            if ($capaianItem <= 0 && $hasTarget && $item->realisasi_volume_efektif !== null && $item->target_volume_efektif) {
                $capaianItem = round(min(100, max(0, ($item->realisasi_volume_efektif / $item->target_volume_efektif) * 100)), 2);
                $hasProgres = true;
            }

            if (!$hasTarget && !$hasProgres) {
                $kategoriItem = 'Belum dinilai';
            } elseif ($capaianItem >= 80) {
                $kategoriItem = 'Baik';
            } elseif ($capaianItem >= 60) {
                $kategoriItem = 'Cukup';
            } else {
                $kategoriItem = 'Kurang';
                $perluPerhatian++;
            }

            if ($item->is_terlambat) {
                $terlambat++;
            }

            $sumCapaian += $capaianItem;

            // Attach properti tampilan untuk view dashboard
            $item->setAttribute('capaian', $capaianItem);
            $item->setAttribute('serapan', $serapanItem);
            $item->setAttribute('kategori', $kategoriItem);
            $item->setAttribute('output', $item->satuan ?: '1 indikator');
        }

        $totalKegiatan = $allKegiatan->count();
        $rataCapaianAngka = $totalKegiatan > 0 ? round($sumCapaian / $totalKegiatan, 2) : 0.0;
        $rataCapaian = number_format($rataCapaianAngka, 2, ',', '.') . '%';

        $serapanAngka = $totalPagu > 0
            ? round(min(100, max(0, ($totalRealisasiRp / $totalPagu) * 100)), 2)
            : 0.0;
        $serapanAnggaran = number_format($serapanAngka, 2, ',', '.') . '%';

        $kegiatans = $allKegiatan->take(5)->values();

        $bidangs = Schema::hasTable('bidangs') ? Bidang::orderBy('id')->get() : collect();
        $bidangCards = $bidangs->map(function ($b) use ($allKegiatan) {
            $itemsBidang = $allKegiatan->filter(function ($k) use ($b) {
                return (int) $k->bidang_id === (int) $b->id
                    || strcasecmp((string) $k->bidang, (string) $b->nama) === 0;
            });
            $jml = $itemsBidang->count();
            $avgB = $jml > 0 ? round($itemsBidang->avg(fn ($k) => (float) ($k->capaian ?? 0)), 2) : 0.0;

            return [
                'id' => $b->id,
                'nama' => $b->nama,
                'jumlah_kegiatan' => $jml,
                'capaian_persen' => $avgB,
                'capaian_formatted' => number_format($avgB, 2, ',', '.') . '%',
            ];
        })->values();

        return view('dashboard', compact(
            'totalKegiatan',
            'rataCapaian',
            'rataCapaianAngka',
            'serapanAnggaran',
            'serapanAngka',
            'perluPerhatian',
            'terlambat',
            'kegiatans',
            'bidangCards'
        ));
    }

    private function __predikatCapaianDashboard($nilai): string
    {
        $n = (float) ($nilai ?? 0);
        if ($n >= 92) return 'A';
        if ($n >= 75) return 'Baik';
        if ($n >= 50) return 'Cukup';
        return 'Kurang';
    }
}
