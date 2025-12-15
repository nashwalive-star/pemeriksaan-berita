<?php

namespace App\Providers;

use App\Models\BeritaAcara;
use App\Models\Notification;
use App\Models\ProgressBeritaAcara;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;
use View;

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
        View::composer('partials.sidebar', function ($view) {
            $user = auth()->user();

            $view->with([
                'totalUsers' => $user?->role === 'admin'
                    ? User::count()
                    : 0,

                'totalBeritaAcara' => match ($user?->role) {
                    'admin' => BeritaAcara::count(),
                    'user' => BeritaAcara::where('created_by', $user->id)->count(),
                    default => 0,
                },

                'totalPengajuan' => match ($user?->role) {
                    'admin' => ProgressBeritaAcara::count(),
                    'user' => BeritaAcara::where('status', '<>', 'draft')->where('created_by', $user->id)->count(),
                    default => 0,
                },
            ]);
        });


        view()->composer('*', function ($view) {

            if (Auth::check()) {
                $notifications = Notification::where('user_id', Auth::id())
                    ->latest()
                    ->get();

                $unreadCount = Notification::where('user_id', Auth::id())
                    ->where('is_read', false)
                    ->count();

                $view->with([
                    'navbarNotifications' => $notifications,
                    'navbarUnreadCount' => $unreadCount,
                ]);
            }
        });
    }
}
