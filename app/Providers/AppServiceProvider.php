<?php

namespace App\Providers;

use App\Models\Pembayaran;
use App\Models\Proyek;
use App\Models\User;
use App\Policies\PembayaranPolicy;
use App\Policies\ProyekPolicy;
use App\Policies\UserPolicy;
use Illuminate\Support\Facades\Gate;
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
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Proyek::class, ProyekPolicy::class);
        Gate::policy(Pembayaran::class, PembayaranPolicy::class);
    }
}
