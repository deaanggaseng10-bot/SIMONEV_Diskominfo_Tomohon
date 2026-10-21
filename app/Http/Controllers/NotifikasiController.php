<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NotifikasiController extends Controller
{
    public function index(): View
    {
        $notifikasi = Notifikasi::where('user_id', auth()->id())->latest()->paginate(15);

        return view('notifikasi.index', compact('notifikasi'));
    }

    public function buka(Notifikasi $notifikasi): RedirectResponse
    {
        abort_unless($notifikasi->user_id === auth()->id(), 403);

        if (! $notifikasi->dibaca_at) {
            $notifikasi->update(['dibaca_at' => now()]);
        }

        return redirect($notifikasi->url ?: route('notifikasi.index'));
    }

    public function bacaSemua(): RedirectResponse
    {
        Notifikasi::where('user_id', auth()->id())->whereNull('dibaca_at')->update(['dibaca_at' => now()]);

        return back()->with('sukses', 'Semua notifikasi ditandai sudah dibaca.');
    }
}
