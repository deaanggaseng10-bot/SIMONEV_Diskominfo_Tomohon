@extends('layouts.app')
@section('title', 'Notifikasi')
@section('heading', 'Notifikasi')

@section('content')
<div class="page-title">
    <div><h3>Notifikasi</h3><p>Pemberitahuan aktivitas terbaru pada kegiatan.</p></div>
    <form method="POST" action="{{ route('notifikasi.baca-semua') }}">@csrf<button class="btn btn-light"><i class="bi bi-check2-all me-1"></i> Tandai semua dibaca</button></form>
</div>
<div class="card-x overflow-hidden">
    @forelse ($notifikasi as $n)
        <a class="notif-item {{ $n->dibaca_at ? '' : 'unread' }} p-3" href="{{ route('notifikasi.buka', $n) }}">
            <div class="notif-icon"><i class="bi bi-{{ $n->ikon }}"></i></div>
            <div class="flex-grow-1"><div class="fw-semibold">{{ $n->judul }}</div><div class="small text-muted">{{ $n->pesan }}</div></div>
            <div class="small text-muted text-nowrap">{{ $n->created_at->diffForHumans() }}</div>
        </a>
    @empty
        <x-kosong pesan="Belum ada notifikasi." ikon="bell-slash" />
    @endforelse
</div>
@if ($notifikasi->hasPages())<div class="mt-3">{{ $notifikasi->links() }}</div>@endif
@endsection
