@extends('layouts.app')
@section('title', 'Manajemen Pengguna')
@section('heading', 'Manajemen Pengguna')

@section('content')
<div class="page-title">
    <div><h3>Pengguna</h3><p>Kelola akun Administrator, Operator Bidang, dan Pimpinan.</p></div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#userModal" data-mode="create" data-action="{{ route('pengguna.store') }}" data-title="Tambah Pengguna"><i class="bi bi-person-plus-fill me-1"></i> Tambah Pengguna</button>
</div>

<div class="card-x">
    <form class="filter-bar row g-2" method="GET">
        <div class="col-md-5"><input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama atau email..."></div>
        <div class="col-md-4"><select name="role" class="form-select"><option value="">Semua role</option>@foreach (\App\Models\User::ROLES as $k => $v)<option value="{{ $k }}" @selected(request('role') === $k)>{{ $v }}</option>@endforeach</select></div>
        <div class="col-md-3 d-flex gap-2"><button class="btn btn-primary flex-fill"><i class="bi bi-search"></i> Cari</button><a href="{{ route('pengguna.index') }}" class="btn btn-light">Reset</a></div>
    </form>
    <div class="table-responsive">
        <table class="table table-modern">
            <thead><tr><th>Pengguna</th><th>Role</th><th>Bidang</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            @forelse ($users as $row)
                <tr>
                    <td><div class="d-flex align-items-center gap-2"><div class="avatar">{{ $row->inisial }}</div><div><div class="cell-title">{{ $row->name }}</div><div class="cell-sub">{{ $row->email }}</div></div></div></td>
                    <td><span class="badge-soft badge-soft-{{ $row->isAdmin() ? 'primary' : ($row->isPimpinan() ? 'warning' : 'info') }}">{{ $row->role_label }}</span></td>
                    <td>{{ $row->bidang->nama ?? '-' }}</td>
                    <td><span class="badge-soft badge-soft-{{ $row->is_active ? 'success' : 'secondary' }}">{{ $row->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td class="text-end text-nowrap">
                        <button class="btn btn-soft btn-icon" title="Ubah" data-bs-toggle="modal" data-bs-target="#userModal" data-mode="edit" data-title="Ubah Pengguna" data-action="{{ route('pengguna.update', $row) }}" data-item="{{ json_encode($row->only(['name','email','nip','jabatan','telepon','role','bidang_id','is_active'])) }}"><i class="bi bi-pencil-square"></i></button>
                        @if ($row->id !== auth()->id())
                            <button class="btn btn-outline-danger btn-icon" title="Hapus" data-bs-toggle="modal" data-bs-target="#hapusModal" data-action="{{ route('pengguna.destroy', $row) }}" data-nama="{{ $row->name }}"><i class="bi bi-trash3"></i></button>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5"><x-kosong pesan="Pengguna tidak ditemukan." ikon="people" /></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if ($users->hasPages())<div class="p-3">{{ $users->links() }}</div>@endif
</div>

<div class="modal fade crud-modal" id="userModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <form method="POST" class="modal-content" data-create-action="{{ route('pengguna.store') }}">
            @csrf
            <input type="hidden" name="_method" value="PUT" disabled>
            <input type="hidden" name="_modal" value="userModal"><input type="hidden" name="_mode" value="create"><input type="hidden" name="_action" value="">
            <div class="modal-header"><h5 class="modal-title" data-edit-title="Ubah Pengguna">Tambah Pengguna</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label">Nama Lengkap *</label><input name="name" class="form-control @error('name') is-invalid @enderror" required maxlength="100"><x-error name="name" /></div>
                    <div class="col-md-6"><label class="form-label">Email *</label><input type="email" name="email" class="form-control @error('email') is-invalid @enderror" required><x-error name="email" /></div>
                    <div class="col-md-4"><label class="form-label">Role *</label>
                        <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                            @foreach (\App\Models\User::ROLES as $k => $v)<option value="{{ $k }}">{{ $v }}</option>@endforeach
                        </select><x-error name="role" /></div>
                    <div class="col-md-8"><label class="form-label">Bidang <small class="text-muted">(wajib untuk Operator Bidang)</small></label>
                        <select name="bidang_id" class="form-select @error('bidang_id') is-invalid @enderror"><option value="">— Tidak ada —</option>@foreach ($bidang as $b)<option value="{{ $b->id }}">{{ $b->nama }}</option>@endforeach</select><x-error name="bidang_id" /></div>
                    <div class="col-md-4"><label class="form-label">NIP</label><input name="nip" class="form-control" maxlength="30"></div>
                    <div class="col-md-4"><label class="form-label">Jabatan</label><input name="jabatan" class="form-control" maxlength="150"></div>
                    <div class="col-md-4"><label class="form-label">Telepon</label><input name="telepon" class="form-control" maxlength="25"></div>
                    <div class="col-md-6"><label class="form-label">Kata Sandi <span data-create-only>*</span></label><input type="password" name="password" class="form-control @error('password') is-invalid @enderror" data-required-create required autocomplete="new-password"><x-error name="password" /><div class="form-text d-none" data-edit-only>Kosongkan jika tidak ingin mengubah.</div><div class="form-text">Minimal 8 karakter, kombinasi huruf dan angka.</div></div>
                    <div class="col-md-6"><label class="form-label">Ulangi Kata Sandi</label><input type="password" name="password_confirmation" class="form-control" autocomplete="new-password"></div>
                    <div class="col-12"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="aktifSwitch" checked><label class="form-check-label" for="aktifSwitch">Akun aktif (dapat login)</label></div></div>
                </div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan</button></div>
        </form>
    </div>
</div>
@endsection
