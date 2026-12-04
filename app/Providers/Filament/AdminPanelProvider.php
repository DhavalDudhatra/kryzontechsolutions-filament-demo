<?php

namespace App\Providers\Filament;

use App\Filament\Auth\EmailTwoFactorAuthentication;
use App\Filament\Auth\GoogleTwoFactorAuthentication;
use App\Filament\Pages\Dashboard;
use App\Filament\Pages\Profile;
use App\Http\Middleware\EnsureMultiFactorAuthenticationIsConfigured;
use App\Models\Setting;
use App\Support\SettingsStore;
use Filament\Enums\ThemeMode;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

// Filament admin panel configuration for dynamic branding, authentication, middleware, colors, navigation, and custom theme styling.
class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        $settings = [];
        $lightLogoUrl = asset('logo-light.svg');
        $darkLogoUrl = asset('logo-dark.svg');
        $faviconUrl = asset('kryzonmart-favicon.svg');

        if (! app()->runningInConsole()) {
            $settings = SettingsStore::all();
            $lightLogoUrl = (new Setting)->lightLogoUrl() ?: asset('logo-light.svg');
            $darkLogoUrl = (new Setting)->darkLogoUrl() ?: asset('logo-dark.svg');
            $faviconUrl = (new Setting)->faviconUrl() ?? $faviconUrl;
        }

        $primaryColor = $settings['primary_color'] ?? '#ffc107';
        $brandName = $settings['app_name'] ?? config('app.name', 'Admin Panel');
        $emailVerificationEnabled = filter_var($settings['email_verification_enabled'] ?? false, FILTER_VALIDATE_BOOLEAN);
        $primaryColor = preg_match('/^#[0-9a-fA-F]{6}$/', $primaryColor) === 1 ? $primaryColor : '#ffc107';

        $panel = $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->brandName($brandName)
            ->brandLogo($lightLogoUrl)
            ->darkModeBrandLogo($darkLogoUrl)
            ->brandLogoHeight('2.5rem')
            ->defaultThemeMode(ThemeMode::Light)
            ->favicon($faviconUrl)
            ->login()
            ->profile(Profile::class, false)
            ->revealablePasswords(false)
            ->multiFactorAuthentication([
                EmailTwoFactorAuthentication::make()->codeExpiryMinutes(4),
                GoogleTwoFactorAuthentication::make()->brandName($brandName),
            ], isRequired: true)
            ->multiFactorAuthenticationRequiredMiddlewareName(EnsureMultiFactorAuthenticationIsConfigured::class)
            // Always return to the listing page after create/save, like a classic admin panel.
            ->resourceCreatePageRedirect('index')
            ->resourceEditPageRedirect('index')
            // Font: keep Filament default (self-hosted Inter Variable, preloaded). Do not use ->font('Inter') — it loads from external CDN with no preload.

            // Theme colors: amber primary, navy accents, neutral grays
            ->colors([
                'primary' => Color::hex('#ffc107'),
                'primary-foreground' => Color::hex('#0f172a'),
                'gray' => Color::Slate,
                'gray-foreground' => Color::hex('#0f172a'),
                'success' => Color::Green,
                'success-foreground' => Color::hex('#ffffff'),
                'warning' => Color::Amber,
                'warning-foreground' => Color::hex('#0f172a'),
                'danger' => Color::Red,
                'danger-foreground' => Color::hex('#ffffff'),
                'info' => Color::Amber,
                'info-foreground' => Color::hex('#0f172a'),
            ])

           // ->topNavigation() // for display in top navbar menu not display sidebar

            // Layout and appearance
            ->maxContentWidth('full')
            ->sidebarWidth('18rem')
            ->sidebarCollapsibleOnDesktop() // for collapse with icon display
            // ->sidebarFullyCollapsibleOnDesktop() // for  fully collapse
            ->collapsedSidebarWidth('5rem')
            ->collapsibleNavigationGroups()
            ->spa() // faster page changes without full reloads

            // NEW: sidebar groups (resources must use the same group names)
            ->navigationGroups([
                NavigationGroup::make('Shop')
                    ->icon('heroicon-o-shopping-bag')
                    ->collapsed(false),
                NavigationGroup::make('Content')
                    ->icon('heroicon-o-document-text')
                    ->collapsed(false),
                NavigationGroup::make('Inventory')
                    ->icon('heroicon-o-archive-box')
                    ->collapsed(false),
                NavigationGroup::make('Finance')
                    ->icon('heroicon-o-banknotes')
                    ->collapsed(false),
                NavigationGroup::make('CRM')
                    ->icon('heroicon-o-user-group')
                    ->collapsed(false),
                NavigationGroup::make('Human Resources')
                    ->icon('heroicon-o-briefcase')
                    ->collapsed(false),
                NavigationGroup::make('Reports')
                    ->icon('heroicon-o-chart-bar')
                    ->collapsed(false),
                NavigationGroup::make('Users & Access')
                    ->icon('heroicon-o-shield-check')
                    ->collapsed(false),
                NavigationGroup::make('Settings')
                    ->icon('heroicon-o-cog-6-tooth')
                    ->collapsed(false),
                NavigationGroup::make('System')
                    ->icon('heroicon-o-server-stack')
                    ->collapsed(false),
            ])

            ->globalSearch()
            // Database notifications
            ->databaseNotifications()
            // Discover resources and pages
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Dashboard::class,
            ])

            // Discover dashboard widgets
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            // Middleware
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ])

            // Custom theme
            ->viteTheme('resources/css/filament/admin/theme.css');

        if ($emailVerificationEnabled) {
            $panel->emailVerification();
        }

        return $panel;
    }
}
