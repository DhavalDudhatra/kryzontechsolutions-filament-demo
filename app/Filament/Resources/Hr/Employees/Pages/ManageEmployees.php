<?php

declare(strict_types=1);

namespace App\Filament\Resources\Hr\Employees\Pages;

use App\Filament\Resources\Hr\Employees\EmployeeResource;
use Filament\Resources\Pages\ManageRecords;

class ManageEmployees extends ManageRecords
{
    protected static string $resource = EmployeeResource::class;
}
