<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Booking;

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
        // Share pending bookings count with all views
        View::composer('*', function ($view) {
            if (auth()->check() && auth()->user()->isTutor()) {
                $pendingBookingsCount = Booking::where('tutor_id', auth()->id())
                    ->where('status', 'pending')
                    ->count();
                $view->with('pendingBookingsCount', $pendingBookingsCount);
            } else {
                $view->with('pendingBookingsCount', 0);
            }
        });
    }
}
