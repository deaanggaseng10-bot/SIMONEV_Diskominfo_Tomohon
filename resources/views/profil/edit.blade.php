@extends('layouts.app')
@section('title', 'Profil Saya')
@section('heading', 'Profil Saya')

@section('content')
<div class="page-title"><div><h3>Profil Saya</h3><p>Perbarui data diri dan kata sandi Anda.</p></div></div>
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card-x text-center p-4">
            <div class="avatar mx-auto mb-3" style="width:84px;height:84px;font-size:1.9rem">{{ $user->inisial }}</div>
            <h5 class="fw-bold mb-1">{{ $user->name }}</h5>
            <div class="text-muted small mb-2">{{ $user->email }}</div>
            <span class="badge-soft badge-soft-primary">{{ $user->role_label }}</span>
            @if ($user->bidang)<div class="small mt-2 text-muted">{{ $user->bidang->nama }}</div>@endif
        </div>
    </div>
    <div class="col-lg-8">
        <form method="POST" action="{{ route('profil.update') }}" class="card-x">
            @csrf @method('PUT')
            <div class="card-body-x">
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label">Nama Lengkap *</label><input name="name" value="{{ old('name', $user->name) }}" class="form-control @error('name') is-invalid @enderror" required><x-error name="name" /></div>
                    <div class="col-md-6"><label class="form-label">Telepon</label><input name="telepon" value="{{ old('telepon', $user->telepon) }}" class="form-control"></div>
                    <div class="col-12"><hr class="my-1"><div class="fw-semibold text-muted small">Ubah kata sandi (opsional)</div></div>
                    <div class="col-12"><label class="form-label">Kata Sandi Lama</label><input type="password" name="password_lama" class="form-control @error('password_lama') is-invalid @enderror" autocomplete="current-password"><x-error name="password_lama" /></div>
                    <div class="col-md-6"><label class="form-label">Kata Sandi Baru</label><input type="password" name="password" class="form-control @error('password') is-invalid @enderror" autocomplete="new-password"><x-error name="password" /><div class="form-text">Minimal 8 karakter, huruf dan angka.</div></div>
                    <div class="col-md-6"><label class="form-label">Ulangi Kata Sandi Baru</label><input type="password" name="password_confirmation" class="form-control" autocomplete="new-password"></div>
                </div>
            </div>
            <div class="p-3 border-top text-end"><button class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan Perubahan</button></div>
        </form>
    </div>
</div>
@endsection
