<?php

namespace App\Providers;

use App\Models\Playlist;
use Illuminate\Support\Facades\Auth;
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
        View::composer('spa.partials.sidebar', function ($view) {
            $user = Auth::user();

            if (!$user) {
                $view->with('sidebarPlaylists', collect());
                return;
            }

            $playlists = Playlist::query()
                ->where('user_id', $user->id)
                ->orderByDesc('updated_at')
                ->limit(12)
                ->get(['id', 'nom']);

            $view->with('sidebarPlaylists', $playlists);
        });
    }
}
