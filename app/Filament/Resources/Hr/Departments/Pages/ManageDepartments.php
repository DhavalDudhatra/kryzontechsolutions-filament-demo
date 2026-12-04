<?php

declare(strict_types=1);

namespace App\Filament\Resources\Hr\Departments\Pages;

use App\Filament\Resources\Hr\Departments\DepartmentResource;
use Filament\Resources\Pages\ManageRecords;

class ManageDepartments extends ManageRecords
{
    protected static string $resource = DepartmentResource::class;
}
