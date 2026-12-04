<?php

declare(strict_types=1);

namespace App\Filament\Resources\Hr\PayrollRecords\Pages;

use App\Filament\Resources\Hr\PayrollRecords\PayrollRecordResource;
use Filament\Resources\Pages\ManageRecords;

class ManagePayrollRecords extends ManageRecords
{
    protected static string $resource = PayrollRecordResource::class;
}
