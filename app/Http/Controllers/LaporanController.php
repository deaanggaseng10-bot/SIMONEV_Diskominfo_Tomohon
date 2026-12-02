<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use App\Models\Kegiatan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class LaporanController extends Controller
{
    private function ambilDataLaporan(Request $request)
    {
        /** @var User $user */
        $user = $request->user();

        $query = Kegiatan::with('bidangRelasi')->orderBy('id');

        if ($user && $user->isOperator() && !empty($user->bidang_id)) {
            $query->where('bidang_id', (int) $user->bidang_id);
        }

        $qText = trim((string) ($request->q ?? $request->search ?? ''));
        if ($qText !== '') {
            $query->where(function ($sub) use ($qText) {
                $sub->where('nama_kegiatan', 'like', "%{$qText}%")
                    ->orWhere('kode', 'like', "%{$qText}%")
                    ->orWhere('kode_sub_kegiatan', 'like', "%{$qText}%")
                    ->orWhere('bidang', 'like', "%{$qText}%");
            });
        }

        $bidangFilter = $request->bidang_id ?? $request->bidang ?? null;
        if (!empty($bidangFilter) && $bidangFilter !== 'semua') {
            if (is_numeric($bidangFilter)) {
                $query->where('bidang_id', (int) $bidangFilter);
            } else {
                $query->where('bidang', 'like', "%{$bidangFilter}%");
            }
        }

        $tahun = $request->tahun_anggaran ?? $request->tahun ?? null;
        if (!empty($tahun) && $tahun !== 'semua' && Schema::hasColumn('kegiatan', 'tahun_anggaran')) {
            $query->where('tahun_anggaran', (int) $tahun);
        }

        return $query->get()->values();
    }

    public function index(Request $request)
    {
        $laporans = $this->ambilDataLaporan($request);
        $bidangs = Schema::hasTable('bidangs') ? Bidang::orderBy('id')->get() : collect();
        $tampilkanLaporan = true;

        return view('laporan.index', compact('laporans', 'bidangs', 'tampilkanLaporan'));
    }

    public function exportExcel(Request $request)
    {
        $laporans = $this->ambilDataLaporan($request);
        $filename = 'laporan-simonev-tomohon-' . date('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($laporans) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, [
                'No',
                'Kode Kegiatan',
                'Nama Kegiatan',
                'Bidang',
                'Pagu Anggaran',
                'Realisasi Anggaran',
                'Serapan (%)',
                'Capaian Output (%)',
                'Kategori',
            ], ';');

            foreach ($laporans as $idx => $item) {
                $namaBidang = $item->bidangRelasi->nama ?? ($item->bidang ?: 'Sekretariat');
                $pagu = (float) ($item->pagu_numeric ?? 0);
                $realisasi = (float) ($item->realisasi_anggaran_numeric ?? 0);
                $serapan = (float) ($item->serapan_persen ?? 0);
                $capaian = (float) ($item->capaian_persen ?? 0);
                $kategori = $item->kategori_label ?? 'Belum dinilai';

                fputcsv($file, [
                    $idx + 1,
                    $item->kode_sub_kegiatan ?: $item->kode,
                    $item->nama_kegiatan,
                    $namaBidang,
                    number_format($pagu, 0, ',', '.'),
                    number_format($realisasi, 0, ',', '.'),
                    number_format($serapan, 2, ',', '.') . '%',
                    number_format($capaian, 2, ',', '.') . '%',
                    $kategori,
                ], ';');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPdf(Request $request)
    {
        $laporans = $this->ambilDataLaporan($request);
        $bidangs = Schema::hasTable('bidangs') ? Bidang::orderBy('id')->get() : collect();

        return view('laporan.cetak', compact('laporans', 'bidangs'));
    }
}