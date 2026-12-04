<?php

declare(strict_types=1);

namespace App\Filament\Resources\Hr\LeaveRequests\Pages;

use App\Filament\Resources\Hr\LeaveRequests\LeaveRequestResource;
use Filament\Resources\Pages\ManageRecords;

class ManageLeaveRequests extends ManageRecords
{
    protected static string $resource = LeaveRequestResource::class;
}
