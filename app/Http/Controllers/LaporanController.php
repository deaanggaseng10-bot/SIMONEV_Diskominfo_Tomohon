<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kegiatan;
use App\Models\Bidang;

class LaporanController extends Controller
{
    /**
     * Menampilkan halaman utama Laporan & Rekapitulasi
     */
    public function index(Request $request)
    {
        $bidang_id = $request->input('bidang_id');
        $tahun = $request->input('tahun', date('Y'));

        $query = Kegiatan::with(['bidang']);

        if ($bidang_id) {
            $query->where('bidang_id', $bidang_id);
        }

        if ($tahun) {
            $query->whereYear('created_at', $tahun);
        }

        $laporans = $query->get();
        $bidangs = Bidang::all();

        return view('laporan.index', compact('laporans', 'bidangs'));
    }

    /**
     * Menampilkan dan memicu cetak PDF / Print Laporan Rekapitulasi
     */
    public function cetak(Request $request)
    {
        $bidang_id = $request->input('bidang_id');
        $tahun = $request->input('tahun', date('Y'));

        $query = Kegiatan::with(['bidang']);

        if ($bidang_id) {
            $query->where('bidang_id', $bidang_id);
        }

        if ($tahun) {
            $query->whereYear('created_at', $tahun);
        }

        $laporans = $query->get();
        $bidangSelected = $bidang_id ? Bidang::find($bidang_id) : null;

        return view('laporan.pdf', compact('laporans', 'bidangSelected', 'tahun'));
    }
}