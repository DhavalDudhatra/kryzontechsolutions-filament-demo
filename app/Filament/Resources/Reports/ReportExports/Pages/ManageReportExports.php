<?php

declare(strict_types=1);

namespace App\Filament\Resources\Reports\ReportExports\Pages;

use App\Filament\Resources\Reports\ReportExports\ReportExportResource;
use Filament\Resources\Pages\ManageRecords;

class ManageReportExports extends ManageRecords
{
    protected static string $resource = ReportExportResource::class;
}
