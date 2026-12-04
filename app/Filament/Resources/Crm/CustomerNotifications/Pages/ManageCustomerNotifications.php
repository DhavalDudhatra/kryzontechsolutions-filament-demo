<?php

declare(strict_types=1);

namespace App\Filament\Resources\Crm\CustomerNotifications\Pages;

use App\Filament\Resources\Crm\CustomerNotifications\CustomerNotificationResource;
use Filament\Resources\Pages\ManageRecords;

class ManageCustomerNotifications extends ManageRecords
{
    protected static string $resource = CustomerNotificationResource::class;
}
