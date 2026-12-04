<?php

declare(strict_types=1);

namespace App\Filament\Resources\Reports\ScheduledReports\Pages;

use App\Filament\Resources\Reports\ScheduledReports\ScheduledReportResource;
use Filament\Resources\Pages\ManageRecords;

class ManageScheduledReports extends ManageRecords
{
    protected static string $resource = ScheduledReportResource::class;
}
