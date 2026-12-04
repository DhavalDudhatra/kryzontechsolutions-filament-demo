<?php

declare(strict_types=1);

namespace App\Filament\Resources\Crm\SellerNotifications\Pages;

use App\Filament\Resources\Crm\SellerNotifications\SellerNotificationResource;
use Filament\Resources\Pages\ManageRecords;

class ManageSellerNotifications extends ManageRecords
{
    protected static string $resource = SellerNotificationResource::class;
}
