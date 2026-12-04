<?php

namespace App\Filament\Resources\Markets\Pages;

use App\Filament\Resources\Markets\MarketResource;
use App\Filament\Resources\Markets\Tables\MarketsTable;
use Filament\Resources\Pages\ListRecords;
use Filament\Tables;

class ListMarkets extends ListRecords
{
    protected static string $resource = MarketResource::class;

    public function getTable(): Tables\Table
    {
        return MarketsTable::configure(
            $this->table
        );
    }
}
