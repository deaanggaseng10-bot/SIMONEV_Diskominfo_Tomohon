@extends('layouts.app')
@section('title', 'Manajemen Bidang')
@section('heading', 'Manajemen Bidang')

@section('content')
<div class="page-title">
    <div><h3>Bidang</h3><p>Kelola bidang/unit kerja yang melaksanakan kegiatan.</p></div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#bidangModal" data-mode="create" data-action="{{ route('bidang.store') }}" data-title="Tambah Bidang"><i class="bi bi-plus-lg me-1"></i> Tambah Bidang</button>
</div>

<div class="card-x">
    <form class="filter-bar row g-2" method="GET">
        <div class="col-md-9"><input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari kode atau nama bidang..."></div>
        <div class="col-md-3 d-flex gap-2"><button class="btn btn-primary flex-fill"><i class="bi bi-search"></i> Cari</button><a href="{{ route('bidang.index') }}" class="btn btn-light">Reset</a></div>
    </form>
    <div class="table-responsive">
        <table class="table table-modern">
            <thead><tr><th>Kode</th><th>Nama Bidang</th><th>Kepala Bidang</th><th class="text-center">Pengguna</th><th class="text-center">Kegiatan</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            @forelse ($bidang as $row)
                <tr>
                    <td><span class="badge-soft badge-soft-primary">{{ $row->kode }}</span></td>
                    <td><div class="cell-title">{{ $row->nama }}</div><div class="cell-sub">{{ \Illuminate\Support\Str::limit($row->deskripsi, 70) }}</div></td>
                    <td>{{ $row->kepala ?: '-' }}</td>
                    <td class="text-center">{{ $row->users_count }}</td>
                    <td class="text-center">{{ $row->kegiatan_count }}</td>
                    <td class="text-end text-nowrap">
                        <button class="btn btn-soft btn-icon" data-bs-toggle="modal" data-bs-target="#bidangModal" data-mode="edit" data-title="Ubah Bidang" data-action="{{ route('bidang.update', $row) }}" data-item="{{ json_encode($row->only(['kode','nama','kepala','deskripsi'])) }}"><i class="bi bi-pencil-square"></i></button>
                        <button class="btn btn-outline-danger btn-icon" data-bs-toggle="modal" data-bs-target="#hapusModal" data-action="{{ route('bidang.destroy', $row) }}" data-nama="{{ $row->nama }}"><i class="bi bi-trash3"></i></button>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6"><x-kosong pesan="Belum ada bidang." ikon="diagram-3" /></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if ($bidang->hasPages())<div class="p-3">{{ $bidang->links() }}</div>@endif
</div>

<div class="modal fade crud-modal" id="bidangModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" class="modal-content" data-create-action="{{ route('bidang.store') }}">
            @csrf
            <input type="hidden" name="_method" value="PUT" disabled>
            <input type="hidden" name="_modal" value="bidangModal"><input type="hidden" name="_mode" value="create"><input type="hidden" name="_action" value="">
            <div class="modal-header"><h5 class="modal-title" data-edit-title="Ubah Bidang">Tambah Bidang</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-4"><label class="form-label">Kode *</label><input name="kode" class="form-control @error('kode') is-invalid @enderror" required maxlength="20"><x-error name="kode" /></div>
                    <div class="col-md-8"><label class="form-label">Nama Bidang *</label><input name="nama" class="form-control @error('nama') is-invalid @enderror" required maxlength="150"><x-error name="nama" /></div>
                    <div class="col-12"><label class="form-label">Kepala Bidang</label><input name="kepala" class="form-control" maxlength="150"></div>
                    <div class="col-12"><label class="form-label">Deskripsi</label><textarea name="deskripsi" rows="3" class="form-control" maxlength="1000"></textarea></div>
                </div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan</button></div>
        </form>
    </div>
</div>
@endsection
