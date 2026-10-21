@extends('layouts.app')
@section('title', 'Evaluasi: '.$kegiatan->nama)
@section('heading', 'Evaluasi Kegiatan')

@section('content')
@php
    $u = auth()->user();
    $capaian = $kegiatan->capaian;
    [$kat, $warna] = kategori_capaian($capaian);
    $bisaCatat = $u->isAdmin() || $u->isPimpinan();
    $selisihWaktu = $kegiatan->persen_progres - $kegiatan->persen_waktu;
@endphp

<div class="page-title">
    <div><h3>{{ $kegiatan->nama }}</h3><p><span class="badge-soft badge-soft-primary">{{ $kegiatan->kode }}</span> {{ $kegiatan->bidang->nama }} · <x-status :kegiatan="$kegiatan" /></p></div>
    <div class="d-flex gap-2"><a href="{{ route('kegiatan.show', $kegiatan) }}" class="btn btn-light"><i class="bi bi-arrow-left me-1"></i> Detail Kegiatan</a></div>
</div>

<div class="row g-3 mb-3">
    <div class="col-6 col-xl-3"><div class="stat-card"><div class="stat-icon ic-green"><i class="bi bi-bullseye"></i></div><div class="stat-value">{{ $capaian !== null ? angka($capaian, 1).'%' : '-' }}</div><div class="stat-label">Capaian Target</div><div class="stat-note"><span class="badge-soft badge-soft-{{ $warna }}">{{ $kat }}</span></div></div></div>
    <div class="col-6 col-xl-3"><div class="stat-card"><div class="stat-icon ic-cyan"><i class="bi bi-graph-up-arrow"></i></div><div class="stat-value">{{ $kegiatan->persen_progres }}%</div><div class="stat-label">Progres Fisik</div><div class="stat-note">Waktu terpakai {{ $kegiatan->persen_waktu }}%</div></div></div>
    <div class="col-6 col-xl-3"><div class="stat-card"><div class="stat-icon ic-amber"><i class="bi bi-cash-coin"></i></div><div class="stat-value">{{ angka($kegiatan->persen_serapan, 1) }}%</div><div class="stat-label">Serapan Anggaran</div><div class="stat-note">{{ rupiah($kegiatan->serapan) }} / {{ rupiah($kegiatan->anggaran) }}</div></div></div>
    <div class="col-6 col-xl-3"><div class="stat-card"><div class="stat-icon {{ $selisihWaktu >= 0 ? 'ic-green' : 'ic-red' }}"><i class="bi bi-speedometer2"></i></div>
        <div class="stat-value" style="font-size:1.3rem">{{ $kegiatan->status === 'selesai' ? 'Selesai' : ($selisihWaktu >= 0 ? 'Sesuai Jadwal' : 'Tertinggal') }}</div><div class="stat-label">Ketepatan Jadwal</div>
        <div class="stat-note">Progres {{ $selisihWaktu >= 0 ? '+' : '' }}{{ $selisihWaktu }} poin dari rencana waktu</div></div></div>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-7">
        <div class="card-x h-100">
            <div class="card-head"><h6><i class="bi bi-table text-info me-2"></i>Perbandingan Target vs Realisasi</h6></div>
            <div class="table-responsive">
                <table class="table table-modern">
                    <thead><tr><th>Indikator</th><th class="text-end">Target</th><th class="text-end">Realisasi</th><th class="text-end">Selisih</th><th style="min-width:120px">Capaian</th></tr></thead>
                    <tbody>
                    @forelse ($kegiatan->targets as $t)
                        @php $selisih = $t->total_realisasi - (float) $t->nilai_target; @endphp
                        <tr>
                            <td class="cell-title">{{ $t->indikator }}</td>
                            <td class="text-end text-nowrap">{{ angka($t->nilai_target) }} {{ $t->satuan }}</td>
                            <td class="text-end text-nowrap">{{ angka($t->total_realisasi) }} {{ $t->satuan }}</td>
                            <td class="text-end text-nowrap {{ $selisih >= 0 ? 'text-success' : 'text-danger' }}">{{ $selisih >= 0 ? '+' : '' }}{{ angka($selisih) }}</td>
                            <td><x-progress :value="min(100, $t->persen)" /><div class="cell-sub">{{ angka($t->persen, 1) }}% dari target</div></td>
                        </tr>
                    @empty
                        <tr><td colspan="5"><x-kosong pesan="Belum ada target. Tambahkan target agar evaluasi dapat dihitung." ikon="bullseye" /></td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card-x h-100">
            <div class="card-head"><h6><i class="bi bi-bar-chart-fill text-info me-2"></i>Grafik Target vs Realisasi</h6></div>
            <div class="card-body-x">
                @if ($kegiatan->targets->isEmpty())<x-kosong pesan="Tidak ada data." ikon="bar-chart" />
                @else<div style="height:260px"><canvas id="chartEval"></canvas></div>@endif
            </div>
        </div>
    </div>
</div>

<div class="card-x">
    <div class="card-head">
        <h6><i class="bi bi-chat-square-text-fill text-info me-2"></i>Catatan Evaluasi</h6>
        @if ($bisaCatat)
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#evalModal" data-mode="create" data-action="{{ route('evaluasi.store', $kegiatan) }}" data-title="Tambah Catatan Evaluasi"><i class="bi bi-plus-lg me-1"></i> Tambah Catatan</button>
        @endif
    </div>
    <div class="card-body-x">
        @forelse ($kegiatan->evaluasi as $e)
            <div class="border rounded-3 p-3 mb-3">
                <div class="d-flex justify-content-between flex-wrap gap-2 mb-2">
                    <div><strong>{{ $e->periode }}</strong> <span class="badge-soft badge-soft-{{ kategori_capaian($e->capaian)[1] }} ms-1">{{ $e->kategori ?: '-' }}{{ $e->capaian !== null ? ' · '.angka($e->capaian, 1).'%' : '' }}</span>
                        <div class="cell-sub">oleh {{ $e->evaluator->name ?? '-' }} · {{ $e->created_at->translatedFormat('d M Y H:i') }}</div></div>
                    @if ($u->isAdmin() || $e->user_id === $u->id)
                    <div class="text-nowrap">
                        <button class="btn btn-soft btn-icon" data-bs-toggle="modal" data-bs-target="#evalModal" data-mode="edit" data-title="Ubah Catatan Evaluasi" data-action="{{ route('evaluasi.update', $e) }}" data-item="{{ json_encode($e->only(['periode','kendala','rekomendasi','tindak_lanjut'])) }}"><i class="bi bi-pencil-square"></i></button>
                        <button class="btn btn-outline-danger btn-icon" data-bs-toggle="modal" data-bs-target="#hapusModal" data-action="{{ route('evaluasi.destroy', $e) }}" data-nama="catatan evaluasi {{ $e->periode }}"><i class="bi bi-trash3"></i></button>
                    </div>
                    @endif
                </div>
                <div class="row g-3 small">
                    <div class="col-md-4"><div class="text-muted fw-semibold">Kendala</div>{{ $e->kendala ?: '—' }}</div>
                    <div class="col-md-4"><div class="text-muted fw-semibold">Rekomendasi</div>{{ $e->rekomendasi }}</div>
                    <div class="col-md-4"><div class="text-muted fw-semibold">Tindak Lanjut</div>{{ $e->tindak_lanjut ?: '—' }}</div>
                </div>
            </div>
        @empty
            <x-kosong pesan="Belum ada catatan evaluasi." ikon="chat-square" />
        @endforelse
    </div>
</div>

@if ($bisaCatat)
<div class="modal fade crud-modal" id="evalModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <form method="POST" class="modal-content" data-create-action="{{ route('evaluasi.store', $kegiatan) }}">
            @csrf
            <input type="hidden" name="_method" value="PUT" disabled>
            <input type="hidden" name="_modal" value="evalModal"><input type="hidden" name="_mode" value="create"><input type="hidden" name="_action" value="">
            <div class="modal-header"><h5 class="modal-title" data-edit-title="Ubah Catatan Evaluasi">Tambah Catatan Evaluasi</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="alert alert-info py-2 small">Capaian saat ini (<strong>{{ $capaian !== null ? angka($capaian, 1).'%' : '-' }}</strong>, kategori <strong>{{ $kat }}</strong>) akan tersimpan otomatis bersama catatan baru.</div>
                <div class="row g-3">
                    <div class="col-12"><label class="form-label">Periode Evaluasi *</label><input name="periode" class="form-control @error('periode') is-invalid @enderror" required maxlength="100" placeholder="mis. Triwulan III 2026"><x-error name="periode" /></div>
                    <div class="col-12"><label class="form-label">Kendala</label><textarea name="kendala" rows="2" class="form-control" maxlength="2000"></textarea></div>
                    <div class="col-12"><label class="form-label">Rekomendasi *</label><textarea name="rekomendasi" rows="3" class="form-control @error('rekomendasi') is-invalid @enderror" required maxlength="2000"></textarea><x-error name="rekomendasi" /></div>
                    <div class="col-12"><label class="form-label">Tindak Lanjut</label><textarea name="tindak_lanjut" rows="2" class="form-control" maxlength="2000"></textarea></div>
                </div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan</button></div>
        </form>
    </div>
</div>
@endif
@endsection

@if ($kegiatan->targets->isNotEmpty())
@push('scripts')
<script src="{{ asset('vendor/chartjs/chart.umd.js') }}"></script>
<script>
new Chart(document.getElementById('chartEval'), {
    type: 'bar',
    data: {
        labels: @json($kegiatan->targets->map(fn ($t) => \Illuminate\Support\Str::limit($t->indikator, 22))->values()),
        datasets: [
            { label: 'Target', data: @json($kegiatan->targets->map(fn ($t) => (float) $t->nilai_target)->values()), backgroundColor: '#12305a', borderRadius: 6 },
            { label: 'Realisasi', data: @json($kegiatan->targets->map(fn ($t) => $t->total_realisasi)->values()), backgroundColor: '#06b6d4', borderRadius: 6 }
        ]
    },
    options: { maintainAspectRatio: false, scales: { y: { beginAtZero: true } }, plugins: { legend: { position: 'bottom' } } }
});
</script>
@endpush
@endif
