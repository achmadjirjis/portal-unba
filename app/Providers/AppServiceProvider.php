<?php

namespace App\Providers;

use App\Support\SiteSettings;
use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Satu objek pengaturan situs per request.
        $this->app->scoped(SiteSettings::class);
    }

    public function boot(): void
    {
        // Nama bulan/hari dalam Bahasa Indonesia untuk translatedFormat().
        Carbon::setLocale(config('app.locale'));

        // Paginasi memakai tampilan Tailwind bawaan Laravel.
        Paginator::useTailwind();

        // Di Vercel (production) semua URL dipaksa https.
        if ($this->app->isProduction()) {
            URL::forceScheme('https');
        }

        // Variabel $site tersedia di semua view.
        View::composer('*', function ($view) {
            $view->with('site', $this->app->make(SiteSettings::class));
        });
    }
}
