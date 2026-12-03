<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
// Data user untuk sidebar & topbar. Sementara statis karena belum ada login;
        // nanti ganti dengan auth()->user().
        View::composer(['partials.sidebar', 'partials.topbar'], function ($view) {
            $view->with('user', [
                'nama' => 'Jason Pratama',
                'jabatan' => 'Bendahara 1 BPH',
                'avatar' => 'images/avatar.jpg',
            ]);
        });
    }
}
