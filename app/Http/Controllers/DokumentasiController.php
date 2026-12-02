<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DokumentasiController extends Controller
{
    public function index(Request $request)
    {
        $table = $this->resolveDokumentasiTable();
        $rows = $table ? DB::table($table)->orderByDesc('id')->get() : collect();

        return view('dokumentasi.index', [
            'dokumentasis' => $rows,
            'data' => $rows,
        ]);
    }

    public function create()
    {
        $this->__enforceWriteRole();

        $kegTable = $this->resolveKegiatanTable();
        $kegiatans = $kegTable ? DB::table($kegTable)->orderBy('id')->get() : collect();

        if (view()->exists('dokumentasi.create')) {
            return view('dokumentasi.create', compact('kegiatans'));
        }

        return redirect()->route('dokumentasi.index');
    }

    public function store(Request $request)
    {
        $this->__enforceWriteRole();

        $validated = $request->validate([
            'kegiatan_id' => 'nullable|integer',
            'judul' => 'nullable|string|max:255',
            'nama_kegiatan' => 'nullable|string|max:255',
            'bidang' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $table = $this->resolveDokumentasiTable();
        if (!$table) {
            return redirect()->route('dokumentasi.index')->with('success', 'Dokumentasi dicatat.');
        }

        $cols = Schema::getColumnListing($table);
        $kegTable = $this->resolveKegiatanTable();
        $keg = (!empty($validated['kegiatan_id']) && $kegTable)
            ? DB::table($kegTable)->where('id', $validated['kegiatan_id'])->first()
            : null;

        $nama = $validated['nama_kegiatan'] ?? ($keg->nama_kegiatan ?? ($keg->nama ?? 'Kegiatan Diskominfo'));
        $judul = $validated['judul'] ?? ($validated['nama_kegiatan'] ?? ($keg->nama_kegiatan ?? ($keg->nama ?? 'Dokumentasi Kegiatan')));
        $bidang = $validated['bidang'] ?? ($keg->bidang ?? 'Sekretariat');
        $keterangan = $validated['keterangan'] ?? 'Dokumentasi pelaksanaan kegiatan Diskominfo Kota Tomohon';

        $fotoPath = $this->handleUploadFoto($request);

        $payload = [];
        foreach (['kegiatan_id', 'id_kegiatan'] as $fk) {
            if (in_array($fk, $cols, true) && !empty($validated['kegiatan_id'])) {
                $payload[$fk] = (int) $validated['kegiatan_id'];
            }
        }
        if (in_array('judul', $cols, true)) $payload['judul'] = $judul;
        if (in_array('nama_kegiatan', $cols, true)) $payload['nama_kegiatan'] = $nama;
        if (in_array('nama', $cols, true)) $payload['nama'] = $nama;
        if (in_array('bidang', $cols, true)) $payload['bidang'] = $bidang;
        if (in_array('keterangan', $cols, true)) $payload['keterangan'] = $keterangan;
        if (in_array('deskripsi', $cols, true)) $payload['deskripsi'] = $keterangan;

        if ($fotoPath) {
            foreach (['path', 'foto', 'gambar', 'file_foto', 'dokumentasi', 'file', 'file_path'] as $fCol) {
                if (in_array($fCol, $cols, true)) {
                    $payload[$fCol] = $fotoPath;
                }
            }
        }

        $payload = $this->fillRequiredNonNullColumns($table, $cols, $payload, $judul, $keterangan, $fotoPath);

        if (in_array('created_at', $cols, true)) $payload['created_at'] = now();
        if (in_array('updated_at', $cols, true)) $payload['updated_at'] = now();

        if (!empty($payload)) {
            DB::table($table)->insert($payload);
        }

        return redirect()->route('dokumentasi.index')->with('success', 'Dokumentasi kegiatan berhasil ditambahkan.');
    }

    public function show($id)
    {
        $record = $this->findRecordByIdOrKegiatan($id);

        if (view()->exists('dokumentasi.show')) {
            return view('dokumentasi.show', ['dokumentasi' => $record, 'item' => $record]);
        }

        return view('dokumentasi.edit', ['dokumentasi' => $record, 'item' => $record, 'readOnly' => true]);
    }

    public function edit($id)
    {
        $this->__enforceWriteRole();

        $record = $this->findRecordByIdOrKegiatan($id);

        if (view()->exists('dokumentasi.edit')) {
            return view('dokumentasi.edit', ['dokumentasi' => $record, 'item' => $record]);
        }

        return redirect()->route('dokumentasi.show', $id);
    }

    public function update(Request $request, $id)
    {
        $this->__enforceWriteRole();

        $validated = $request->validate([
            'judul' => 'nullable|string|max:255',
            'nama_kegiatan' => 'nullable|string|max:255',
            'bidang' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $table = $this->resolveDokumentasiTable();
        $kegTable = $this->resolveKegiatanTable();
        $fotoPath = $this->handleUploadFoto($request);

        if ($table) {
            $cols = Schema::getColumnListing($table);
            $dokRow = DB::table($table)->where('id', $id)->first();
            $fk = in_array('kegiatan_id', $cols, true) ? 'kegiatan_id' : (in_array('id_kegiatan', $cols, true) ? 'id_kegiatan' : null);

            if (!$dokRow && $fk) {
                $dokRow = DB::table($table)->where($fk, $id)->first();
            }

            $keg = (!$dokRow && $kegTable) ? DB::table($kegTable)->where('id', $id)->first() : null;
            $nama = $validated['nama_kegiatan'] ?? ($dokRow->nama_kegiatan ?? ($dokRow->nama ?? ($keg->nama_kegiatan ?? ($keg->nama ?? 'Kegiatan Diskominfo'))));
            $judul = $validated['judul'] ?? ($validated['nama_kegiatan'] ?? ($dokRow->judul ?? ($dokRow->nama_kegiatan ?? ($dokRow->nama ?? ($keg->nama_kegiatan ?? ($keg->nama ?? 'Dokumentasi Kegiatan'))))));
            $bidang = $validated['bidang'] ?? ($dokRow->bidang ?? ($keg->bidang ?? 'Sekretariat'));
            $keterangan = $validated['keterangan'] ?? ($dokRow->keterangan ?? ($dokRow->deskripsi ?? 'Dokumentasi pelaksanaan kegiatan Diskominfo Kota Tomohon'));

            $upd = [];
            if (in_array('judul', $cols, true)) $upd['judul'] = $judul;
            if (in_array('nama_kegiatan', $cols, true)) $upd['nama_kegiatan'] = $nama;
            if (in_array('nama', $cols, true)) $upd['nama'] = $nama;
            if (in_array('bidang', $cols, true)) $upd['bidang'] = $bidang;
            if (in_array('keterangan', $cols, true)) $upd['keterangan'] = $keterangan;
            if (in_array('deskripsi', $cols, true)) $upd['deskripsi'] = $keterangan;

            if ($fotoPath) {
                foreach (['path', 'foto', 'gambar', 'file_foto', 'dokumentasi', 'file', 'file_path'] as $fCol) {
                    if (in_array($fCol, $cols, true)) {
                        $upd[$fCol] = $fotoPath;
                    }
                }
            }

            if (in_array('updated_at', $cols, true)) $upd['updated_at'] = now();

            if ($dokRow) {
                if (!empty($upd)) {
                    DB::table($table)->where('id', $dokRow->id)->update($upd);
                }
            } else {
                $insertData = $upd;
                if ($fk) $insertData[$fk] = (int) $id;
                $insertData = $this->fillRequiredNonNullColumns($table, $cols, $insertData, $judul, $keterangan, $fotoPath);
                if (in_array('created_at', $cols, true)) $insertData['created_at'] = now();
                if (!empty($insertData)) {
                    DB::table($table)->insert($insertData);
                }
            }
        }

        return redirect()->route('dokumentasi.index')->with('success', 'Dokumentasi kegiatan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $this->__enforceWriteRole();

        $table = $this->resolveDokumentasiTable();
        if ($table) {
            $cols = Schema::getColumnListing($table);
            $deleted = DB::table($table)->where('id', $id)->delete();
            if (!$deleted) {
                $fk = in_array('kegiatan_id', $cols, true) ? 'kegiatan_id' : (in_array('id_kegiatan', $cols, true) ? 'id_kegiatan' : null);
                if ($fk) {
                    DB::table($table)->where($fk, $id)->delete();
                }
            }
        }

        return redirect()->route('dokumentasi.index')->with('success', 'Dokumentasi kegiatan berhasil dihapus.');
    }

    private function fillRequiredNonNullColumns(string $table, array $cols, array $data, string $judul, string $keterangan, ?string $fotoPath): array
    {
        if (in_array('judul', $cols, true) && (!isset($data['judul']) || trim((string) $data['judul']) === '')) {
            $data['judul'] = $judul;
        }

        try {
            $driver = DB::connection()->getDriverName();
            if ($driver === 'sqlite') {
                $quotedTable = '"' . str_replace('"', '""', $table) . '"';
                $pragmaRows = DB::select("PRAGMA table_info({$quotedTable})");
                foreach ($pragmaRows as $colInfo) {
                    $colName = $colInfo->name ?? null;
                    if (!$colName || $colName === 'id' || in_array($colName, ['created_at', 'updated_at'], true)) {
                        continue;
                    }
                    $isNotNull = ((int) ($colInfo->notnull ?? 0)) === 1;
                    $hasDefault = $colInfo->dflt_value !== null;
                    if ($isNotNull && !$hasDefault && (!isset($data[$colName]) || $data[$colName] === null || $data[$colName] === '')) {
                        $typeUpper = strtoupper((string) ($colInfo->type ?? 'TEXT'));
                        if (str_contains($typeUpper, 'INT')) {
                            $data[$colName] = 0;
                        } elseif (str_contains($colName, 'judul') || str_contains($colName, 'nama')) {
                            $data[$colName] = $judul;
                        } elseif (str_contains($colName, 'path') || str_contains($colName, 'foto') || str_contains($colName, 'file')) {
                            $data[$colName] = $fotoPath ?? '';
                        } else {
                            $data[$colName] = $keterangan;
                        }
                    }
                }
            }
        } catch (\Throwable $e) {
            // Abaikan jika pragma tidak tersedia
        }

        return $data;
    }

    private function findRecordByIdOrKegiatan($id): object
    {
        $table = $this->resolveDokumentasiTable();
        $kegTable = $this->resolveKegiatanTable();

        $dok = $table ? DB::table($table)->where('id', $id)->first() : null;
        if (!$dok && $table) {
            $cols = Schema::getColumnListing($table);
            $fk = in_array('kegiatan_id', $cols, true) ? 'kegiatan_id' : (in_array('id_kegiatan', $cols, true) ? 'id_kegiatan' : null);
            if ($fk) {
                $dok = DB::table($table)->where($fk, $id)->first();
            }
        }

        $kegId = $dok->kegiatan_id ?? ($dok->id_kegiatan ?? $id);
        $keg = $kegTable ? DB::table($kegTable)->where('id', $kegId)->first() : null;

        $fotoRaw = $dok->path
            ?? ($dok->foto
            ?? ($dok->gambar
            ?? ($dok->file_foto
            ?? ($dok->dokumentasi
            ?? ($dok->file
            ?? ($dok->file_path
            ?? ($keg->foto ?? ($keg->gambar ?? null))))))));

        $namaKeg = $dok->nama_kegiatan ?? ($dok->nama ?? ($keg->nama_kegiatan ?? ($keg->nama ?? 'Kegiatan Diskominfo')));

        return (object) [
            'id' => $dok->id ?? ($keg->id ?? $id),
            'kegiatan_id' => $keg->id ?? $kegId,
            'kode' => $keg->kode ?? ($keg->kode_kegiatan ?? ($dok->kode ?? '-')),
            'judul' => $dok->judul ?? $namaKeg,
            'nama_kegiatan' => $namaKeg,
            'bidang' => $dok->bidang ?? ($keg->bidang ?? 'Sekretariat'),
            'keterangan' => $dok->keterangan ?? ($dok->deskripsi ?? ($keg->keterangan ?? 'Dokumentasi pelaksanaan kegiatan Diskominfo Kota Tomohon')),
            'foto' => $fotoRaw,
        ];
    }

    private function handleUploadFoto(Request $request): ?string
    {
        if (!$request->hasFile('foto') || !$request->file('foto')->isValid()) {
            return null;
        }
        $file = $request->file('foto');
        $filename = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $file->getClientOriginalName());
        $publicDir = public_path('storage/dokumentasi');
        if (!is_dir($publicDir)) {
            @mkdir($publicDir, 0777, true);
        }
        $file->move($publicDir, $filename);
        return 'dokumentasi/' . $filename;
    }

    private function resolveDokumentasiTable(): ?string
    {
        if (Schema::hasTable('dokumentasi')) return 'dokumentasi';
        if (Schema::hasTable('dokumentasis')) return 'dokumentasis';
        return null;
    }

    private function resolveKegiatanTable(): ?string
    {
        if (Schema::hasTable('kegiatans')) return 'kegiatans';
        if (Schema::hasTable('kegiatan')) return 'kegiatan';
        return null;
    }

    private function __enforceWriteRole(): void
    {
        $raw = strtolower(trim((string) (auth()->user()->role ?? '')));
        $norm = match ($raw) {
            'admin', 'administrator', 'superadmin', 'super_admin' => 'administrator',
            'operator', 'operator_bidang', 'operator bidang', 'op_bidang' => 'operator',
            'pimpinan', 'kepala_dinas', 'kadis' => 'pimpinan',
            default => str_replace(' ', '_', $raw),
        };
        if (!in_array($norm, ['administrator', 'operator'], true)) {
            abort(403, 'Akses ditolak.');
        }
    }
}