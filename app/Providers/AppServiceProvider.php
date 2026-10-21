<?php

namespace App\Providers;

use App\Models\Notifikasi;
use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();
        Carbon::setLocale('id');

        // Data notifikasi untuk lonceng di navbar.
        View::composer('layouts.app', function ($view) {
            if (Auth::check()) {
                $query = Notifikasi::where('user_id', Auth::id());
                $view->with('notifBelumDibaca', (clone $query)->whereNull('dibaca_at')->count());
                $view->with('notifTerbaru', (clone $query)->latest()->limit(6)->get());
            } else {
                $view->with('notifBelumDibaca', 0)->with('notifTerbaru', collect());
            }
        });
    }
}
