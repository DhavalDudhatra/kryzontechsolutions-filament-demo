<?php

use App\Providers\AppServiceProvider;
use App\Providers\Filament\AdminPanelProvider;
use App\Providers\Filament\SellerPanelProvider;
use App\Providers\FilamentServiceProvider;
use App\Providers\HorizonServiceProvider;
use App\Providers\IconServiceProvider;
use App\Providers\ObservabilityProvider;

return [
    AppServiceProvider::class,
    FilamentServiceProvider::class,
    AdminPanelProvider::class,
    SellerPanelProvider::class,
    HorizonServiceProvider::class,
    IconServiceProvider::class,
    ObservabilityProvider::class,
];
