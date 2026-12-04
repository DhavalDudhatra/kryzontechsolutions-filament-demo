<?php

declare(strict_types=1);

namespace App\Filament\Resources\Crm\CustomerSegments\Pages;

use App\Filament\Resources\Crm\CustomerSegments\CustomerSegmentResource;
use Filament\Resources\Pages\ManageRecords;

class ManageCustomerSegments extends ManageRecords
{
    protected static string $resource = CustomerSegmentResource::class;
}
