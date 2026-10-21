@props(['kegiatan'])
<span class="badge-soft badge-soft-{{ $kegiatan->status_warna }}">{{ $kegiatan->status_label }}</span>
@if ($kegiatan->terlambat)
    <span class="badge-soft badge-soft-danger"><i class="bi bi-alarm"></i> Terlambat</span>
@endif
