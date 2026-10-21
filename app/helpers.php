<?php

use Carbon\Carbon;

if (! function_exists('rupiah')) {
    function rupiah($nilai): string
    {
        return 'Rp '.number_format((float) $nilai, 0, ',', '.');
    }
}

if (! function_exists('angka')) {
    /** Format angka Indonesia; desimal nol dihilangkan (10,00 -> 10). */
    function angka($nilai, int $maks = 2): string
    {
        $nilai = (float) $nilai;
        $teks = number_format($nilai, $maks, ',', '.');
        if (str_contains($teks, ',')) {
            $teks = rtrim(rtrim($teks, '0'), ',');
        }

        return $teks;
    }
}

if (! function_exists('tgl')) {
    function tgl($tanggal, string $format = 'd M Y'): string
    {
        if (! $tanggal) {
            return '-';
        }

        return Carbon::parse($tanggal)->translatedFormat($format);
    }
}

if (! function_exists('persen')) {
    /** Persentase 2 desimal gaya Indonesia, mis. 75,00% (sama dengan prototipe HTML). */
    function persen($nilai): string
    {
        return number_format((float) $nilai, 2, ',', '.').'%';
    }
}

if (! function_exists('kategori_capaian')) {
    /**
     * Mengembalikan [label, warna badge] berdasarkan persentase capaian.
     * Ambang (usulan, sesuai prototipe HTML): >=90 Sangat Baik · 70-89,99 Baik · 50-69,99 Cukup · <50 Kurang.
     */
    function kategori_capaian($persen): array
    {
        if ($persen === null) {
            return ['Belum Ada Target', 'secondary'];
        }
        if ($persen >= 90) {
            return ['Sangat Baik', 'success'];
        }
        if ($persen >= 70) {
            return ['Baik', 'info'];
        }
        if ($persen >= 50) {
            return ['Cukup', 'warning'];
        }

        return ['Kurang', 'danger'];
    }
}

if (! function_exists('warna_bidang')) {
    /** Warna kartu bidang di dashboard (urutan sama dengan prototipe HTML). */
    function warna_bidang(int $urutan): string
    {
        $warna = ['#146C2B', '#A21CAF', '#5B33B0', '#B45309'];

        return $warna[$urutan % count($warna)];
    }
}
