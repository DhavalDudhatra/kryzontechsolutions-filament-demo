<?php

namespace App\Filament\Resources\Merchants\Pages;

use App\Filament\Resources\Merchants\MerchantResource;
use App\Filament\Resources\Merchants\Tables\MerchantsTable;
use Filament\Resources\Pages\ListRecords;
use Filament\Tables;

class ListMerchants extends ListRecords
{
    protected static string $resource = MerchantResource::class;

    public function getTable(): Tables\Table
    {
        return MerchantsTable::configure(
            $this->table
        );
    }
}
