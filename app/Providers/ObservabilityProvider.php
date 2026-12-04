<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class ObservabilityProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->definePulseGate();
    }

    // Pulse dashboard is admin-only outside local environments.
    private function definePulseGate(): void
    {
        Gate::define('viewPulse', fn ($user = null): bool => $user?->hasRole(['super_admin', 'admin']) ?? false);
    }
}
