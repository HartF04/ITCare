<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Batas percobaan login: per kombinasi email + IP, dan batas lebih longgar per IP
        // supaya satu kantor dengan satu alamat IP tidak terkunci bersamaan.
        RateLimiter::for('login', function (Request $request) {
            $kunci = Str::lower((string) $request->input('email')) . '|' . $request->ip();

            return [
                Limit::perMinute(5)->by($kunci),
                Limit::perMinute(30)->by($request->ip()),
            ];
        });

        // Di produksi dengan APP_URL https, semua tautan dibuat berskema https.
        if ($this->app->isProduction() && str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }
    }
}
