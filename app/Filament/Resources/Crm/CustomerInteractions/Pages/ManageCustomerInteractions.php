<?php

declare(strict_types=1);

namespace App\Filament\Resources\Crm\CustomerInteractions\Pages;

use App\Filament\Resources\Crm\CustomerInteractions\CustomerInteractionResource;
use Filament\Resources\Pages\ManageRecords;

class ManageCustomerInteractions extends ManageRecords
{
    protected static string $resource = CustomerInteractionResource::class;
}
