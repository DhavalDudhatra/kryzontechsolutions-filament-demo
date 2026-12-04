<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use App\Support\SettingsStore;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        $user = $request->user();
        $settings = SettingsStore::all();
        $session = $request->hasSession() ? $request->session() : null;

        return [
            ...parent::share($request),
            'name' => config('app.name'),
            'auth' => [
                'user' => $user ? ['id' => $user->id, 'name' => $user->name, 'email' => $user->email] : null,
            ],
            'wishlistCount' => $user ? $user->wishlistItems()->count() : 0,
            'flash' => [
                'success' => $session?->get('success'),
                'error' => $session?->get('error'),
                'toast' => $session?->get('toast'),
            ],
            'sidebarOpen' => ! $request->hasCookie('sidebar_state') || $request->cookie('sidebar_state') === 'true',
            'logo' => [
                'light' => (new Setting)->lightLogoUrl(),
                'dark' => (new Setting)->darkLogoUrl(),
            ],
            'settings' => [
                'primary_color' => $settings['primary_color'] ?? '#4f46e5',
                'default_no_image' => $settings['default_no_image'] ?? asset('images/no_images.jpeg'),
                'favicon' => (new Setting)->faviconUrl() ?? asset('kryzonmart-favicon.svg'),
            ],
            'shipping' => [
                'free_threshold' => (float) (SettingsStore::get('free_shipping_threshold', '500') ?? 500),
                'fee' => (float) (SettingsStore::get('shipping_fee', '49') ?? 49),
            ],
        ];
    }
}
