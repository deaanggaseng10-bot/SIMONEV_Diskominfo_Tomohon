@extends('layouts.app')
@section('title', $kegiatan->nama)
@section('heading', 'Detail Kegiatan')

@section('content')
@php $u = auth()->user(); $capaian = $kegiatan->capaian; [$kat, $katWarna] = kategori_capaian($capaian); @endphp

<div class="page-title">
    <div>
        <h3>{{ $kegiatan->nama }}</h3>
        <p><span class="badge-soft badge-soft-primary">{{ $kegiatan->kode }}</span> {{ $kegiatan->bidang->nama }} · <x-status :kegiatan="$kegiatan" /></p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('evaluasi.show', $kegiatan) }}" class="btn btn-cyan"><i class="bi bi-clipboard-data me-1"></i> Evaluasi</a>
        @if ($u->canManage($kegiatan))<a href="{{ route('kegiatan.edit', $kegiatan) }}" class="btn btn-primary"><i class="bi bi-pencil-square me-1"></i> Ubah</a>@endif
        <a href="{{ route('kegiatan.index') }}" class="btn btn-light"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-4"><div class="stat-card"><div class="stat-icon ic-cyan"><i class="bi bi-graph-up-arrow"></i></div><div class="stat-value">{{ $kegiatan->persen_progres }}%</div><div class="stat-label">Progres Terakhir</div><div class="stat-note">Waktu berjalan {{ $kegiatan->persen_waktu }}%</div></div></div>
    <div class="col-md-4"><div class="stat-card"><div class="stat-icon ic-green"><i class="bi bi-bullseye"></i></div><div class="stat-value">{{ $capaian !== null ? angka($capaian, 1).'%' : '-' }}</div><div class="stat-label">Capaian Target</div><div class="stat-note"><span class="badge-soft badge-soft-{{ $katWarna }}">{{ $kat }}</span></div></div></div>
    <div class="col-md-4"><div class="stat-card"><div class="stat-icon ic-amber"><i class="bi bi-cash-coin"></i></div><div class="stat-value" style="font-size:1.35rem">{{ rupiah($kegiatan->serapan) }}</div><div class="stat-label">Realisasi Anggaran</div><div class="stat-note">Pagu {{ rupiah($kegiatan->anggaran) }} · {{ angka($kegiatan->persen_serapan, 1) }}%</div></div></div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card-x mb-3">
            <div class="card-head"><h6><i class="bi bi-info-circle text-info me-2"></i>Informasi Kegiatan</h6></div>
            <div class="card-body-x">
                <div class="row g-3 small">
                    <div class="col-md-6"><div class="text-muted">Periode</div><strong>{{ tgl($kegiatan->tanggal_mulai) }} – {{ tgl($kegiatan->tanggal_selesai) }}</strong></div>
                    <div class="col-md-6"><div class="text-muted">Penanggung Jawab</div><strong>{{ $kegiatan->penanggung_jawab ?: '-' }}</strong></div>
                    <div class="col-md-6"><div class="text-muted">Lokasi</div><strong>{{ $kegiatan->lokasi ?: '-' }}</strong></div>
                    <div class="col-md-6"><div class="text-muted">Sumber Dana</div><strong>{{ $kegiatan->sumber_dana ?: '-' }}</strong></div>
                    <div class="col-12"><div class="text-muted">Deskripsi</div>{{ $kegiatan->deskripsi ?: '-' }}</div>
                </div>
            </div>
        </div>

        <div class="card-x mb-3">
            <div class="card-head"><h6><i class="bi bi-bullseye text-info me-2"></i>Target &amp; Realisasi</h6><a href="{{ route('target.index', ['kegiatan_id' => $kegiatan->id]) }}" class="small fw-semibold">Kelola target</a></div>
            <div class="table-responsive">
                <table class="table table-modern">
                    <thead><tr><th>Indikator</th><th class="text-end">Target</th><th class="text-end">Realisasi</th><th style="min-width:140px">Capaian</th></tr></thead>
                    <tbody>
                    @forelse ($kegiatan->targets as $t)
                        <tr><td class="cell-title">{{ $t->indikator }}</td><td class="text-end">{{ angka($t->nilai_target) }} {{ $t->satuan }}</td><td class="text-end">{{ angka($t->total_realisasi) }} {{ $t->satuan }}</td><td><x-progress :value="min(100, $t->persen)" /></td></tr>
                    @empty
                        <tr><td colspan="4"><x-kosong pesan="Belum ada target untuk kegiatan ini." ikon="bullseye" /></td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-x mb-3">
            <div class="card-head"><h6><i class="bi bi-images text-info me-2"></i>Dokumentasi</h6><a href="{{ route('dokumentasi.index', ['kegiatan_id' => $kegiatan->id]) }}" class="small fw-semibold">Kelola dokumentasi</a></div>
            <div class="card-body-x">
                @forelse ($kegiatan->dokumentasi->take(6) as $d)
                    <a href="{{ route('dokumentasi.lihat', $d) }}" target="_blank" class="d-flex align-items-center gap-2 text-decoration-none mb-2">
                        <span class="notif-icon"><i class="bi {{ $d->ikon }}"></i></span>
                        <span><span class="cell-title small d-block">{{ $d->judul }}</span><span class="cell-sub">{{ $d->nama_asli }} · {{ $d->ukuran_teks }}</span></span>
                    </a>
                @empty
                    <x-kosong pesan="Belum ada dokumentasi." ikon="image" />
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card-x mb-3">
            <div class="card-head"><h6><i class="bi bi-graph-up text-info me-2"></i>Grafik Progres</h6></div>
            <div class="card-body-x">
                @if ($grafik->isEmpty())<x-kosong pesan="Belum ada progres dicatat." ikon="graph-up" />
                @else<div style="height:200px"><canvas id="chartProgres"></canvas></div>@endif
            </div>
        </div>
        <div class="card-x">
            <div class="card-head"><h6><i class="bi bi-clock-history text-info me-2"></i>Riwayat Progres</h6><a href="{{ route('progres.index', ['kegiatan_id' => $kegiatan->id]) }}" class="small fw-semibold">Kelola</a></div>
            <div class="card-body-x">
                <div class="timeline">
                    @forelse ($kegiatan->riwayatProgres->take(8) as $p)
                        <div class="timeline-item"><div class="d-flex justify-content-between"><strong class="small">{{ $p->persentase }}%</strong><span class="small text-muted">{{ tgl($p->tanggal) }}</span></div><div class="small text-muted">{{ $p->catatan ?: '—' }}</div></div>
                    @empty
                        <div class="small text-muted">Belum ada riwayat.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@if ($grafik->isNotEmpty())
@push('scripts')
<script src="{{ asset('vendor/chartjs/chart.umd.js') }}"></script>
<script>
new Chart(document.getElementById('chartProgres'), {
    type: 'line',
    data: { labels: @json($grafik->map(fn ($p) => tgl($p->tanggal, 'd M'))->all()), datasets: [{ label: 'Progres (%)', data: @json($grafik->pluck('persentase')->all()), borderColor: '#06b6d4', backgroundColor: 'rgba(6,182,212,.15)', fill: true, tension: .35, pointBackgroundColor: '#12305a' }] },
    options: { maintainAspectRatio: false, scales: { y: { min: 0, max: 100 } }, plugins: { legend: { display: false } } }
});
</script>
@endpush
@endif
