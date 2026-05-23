<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;

use Illuminate\Support\Facades\Gate;
use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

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
        Schema::defaultStringLength(191);
        // Admin yetki kuralı
        Gate::define('manage-library', fn (User $user) => $user->isAdmin());

        // Dakikada maksimum 30 istek sınırı (Kullanıcı IP'sine göre)
        RateLimiter::for('library-limiter', function (Request $request) {
            return Limit::perMinute(30)->by($request->ip());
        });
    }
}
