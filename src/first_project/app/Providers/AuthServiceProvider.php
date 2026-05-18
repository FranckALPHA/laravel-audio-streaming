<?php

namespace App\Providers;

use App\Models\Abonnement;
use App\Models\Playlist;
use App\Models\Streaming;
use App\Models\Track;
use App\Policies\AbonnementPolicy;
use App\Policies\PlaylistPolicy;
use App\Policies\StreamingPolicy;
use App\Policies\TrackPolicy;
// use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Abonnement::class => AbonnementPolicy::class,
        Playlist::class => PlaylistPolicy::class,
        Streaming::class => StreamingPolicy::class,
        Track::class => TrackPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();
    }
}
