<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\View;
use Illuminate\Auth\Events\Login;
use App\Listeners\LogSuccessfulLogin;
use App\Models\Buku;
use App\Models\User;
use App\Models\Peminjaman;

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
        // Admin has access to all permissions
        Gate::before(function ($user, $ability) {
            return $user->hasRole('Admin') ? true : null;
        });

        // Register event listener for Login event
        Event::listen(
            Login::class,
            LogSuccessfulLogin::class
        );
        
        // Share statistics data with guest layout
        View::composer('layouts.guest', function ($view) {
            $totalBuku = Buku::count();
            $totalStok = Buku::sum('stok');
            $totalAnggota = User::count();
            $totalPeminjaman = Peminjaman::count();
            
            $view->with([
                'statTotalBuku' => $totalBuku,
                'statTotalStok' => $totalStok,
                'statTotalAnggota' => $totalAnggota,
                'statTotalPeminjaman' => $totalPeminjaman,
            ]);
        });
    }
}
