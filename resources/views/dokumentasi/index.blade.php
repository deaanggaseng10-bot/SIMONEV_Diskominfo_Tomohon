@extends('layouts.app')

@section('content')
<div class="content-card">
    <form method="GET" action="{{ route('dokumentasi.index') }}" class="filter-action-bar">
        <div class="filter-left">
            <select name="kegiatan_id" class="select-filter">
                <option value="">Semua kegiatan</option>
                @if(isset($kegiatans))
                    @foreach($kegiatans as $k)
                        <option value="{{ $k->id }}" {{ request('kegiatan_id') == $k->id ? 'selected' : '' }}>{{ $k->nama ?? $k->nama_kegiatan }}</option>
                    @endforeach
                @endif
            </select>
            <button type="submit" class="btn-filter-submit"><i class="bi bi-funnel-fill"></i> Filter</button>
            <a href="{{ route('dokumentasi.index') }}" class="btn-filter-reset">Reset</a>
        </div>

        <div class="filter-right">
            @if(Route::has('dokumentasi.create'))
                <a href="{{ route('dokumentasi.create') }}" class="btn-add-kegiatan"><i class="bi bi-plus-lg"></i> Unggah Dokumentasi</a>
            @else
                <a href="#form-unggah-dokumentasi" class="btn-add-kegiatan"><i class="bi bi-plus-lg"></i> Unggah Dokumentasi</a>
            @endif
        </div>
    </form>
</div>

<div class="content-card" style="padding: 0; overflow: hidden;">
    <div class="table-responsive">
        <table class="tbl-kegiatan-clean">
            <thead>
                <tr>
                    <th style="width: 50px;">NO</th>
                    <th>KEGIATAN</th>
                    <th>JUDUL DOKUMEN / FOTO</th>
                    <th style="width: 140px;">TANGGAL UNGGAH</th>
                    <th style="width: 110px; text-align: center;">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @php $listData = $dokumentasis ?? $dokumentasi ?? []; @endphp
                @forelse($listData as $d)
                <tr>
                    <td style="text-align: center; font-weight: 700; color: #64748B;">{{ $loop->iteration }}</td>
                    <td>
                        <div class="kegiatan-title-text">{{ $d->kegiatan->nama ?? $d->kegiatan->nama_kegiatan ?? '-' }}</div>
                        <span class="code-pill">{{ $d->kegiatan->kode ?? $d->kegiatan->kode_kegiatan ?? '-' }}</span>
                    </td>
                    <td><strong>{{ $d->judul ?? $d->nama_file ?? 'Dokumen Pelaksanaan' }}</strong></td>
                    <td class="periode-text">
                        <i class="bi bi-calendar3"></i> 
                        {{ isset($d->created_at) ? date('d M Y', strtotime($d->created_at)) : '-' }}
                    </td>
                    <td class="action-btn-group">
                        @if(isset($d->file_path) || isset($d->file))
                            <a href="{{ asset('storage/' . ($d->file_path ?? $d->file)) }}" target="_blank" class="btn-act btn-act-view" title="Lihat File"><i class="bi bi-file-earmark-arrow-down"></i></a>
                        @endif
                        @if(Route::has('dokumentasi.destroy'))
                            <form action="{{ route('dokumentasi.destroy', $d->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus dokumentasi ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-act btn-act-delete" title="Hapus"><i class="bi bi-trash"></i></button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" style="text-align: center; padding: 40px; color: #64748B;">Belum ada dokumentasi diunggah.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection