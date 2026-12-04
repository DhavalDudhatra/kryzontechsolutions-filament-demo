<?php

namespace App\Filament\Resources\LegalEntities\Pages;

use App\Filament\Resources\LegalEntities\LegalEntityResource;
use App\Filament\Resources\LegalEntities\Tables\LegalEntitiesTable;
use Filament\Resources\Pages\ListRecords;
use Filament\Tables;

class ListLegalEntities extends ListRecords
{
    protected static string $resource = LegalEntityResource::class;

    public function getTable(): Tables\Table
    {
        return LegalEntitiesTable::configure(
            $this->table
        );
    }
}
