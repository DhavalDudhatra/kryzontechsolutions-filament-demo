<?php

declare(strict_types=1);

namespace App\Filament\Resources\Hr\Attendances\Pages;

use App\Filament\Resources\Hr\Attendances\AttendanceResource;
use Filament\Resources\Pages\ManageRecords;

class ManageAttendances extends ManageRecords
{
    protected static string $resource = AttendanceResource::class;
}
