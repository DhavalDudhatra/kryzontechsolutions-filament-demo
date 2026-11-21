<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Laravel\Pennant\Feature;

class ObservabilityProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->definePulseGate();
        $this->defineFeatureFlags();
    }

    // Pulse dashboard is admin-only outside local environments.
    private function definePulseGate(): void
    {
        Gate::define('viewPulse', fn ($user = null): bool => $user?->hasRole(['super_admin', 'admin']) ?? false);
    }

    // Feature flags used to roll out dashboard changes safely.
    private function defineFeatureFlags(): void
    {
        Feature::define('recent-activity-widget', fn (): bool => ! app()->isProduction());
    }
}
