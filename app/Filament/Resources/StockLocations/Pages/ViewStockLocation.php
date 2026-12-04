<?php

namespace App\Filament\Resources\StockLocations\Pages;

use App\Filament\Resources\StockLocations\StockLocationResource;
use Filament\Resources\Pages\ViewRecord;
use Filament\Tables\Columns\TextColumn;

class ViewStockLocation extends ViewRecord
{
    protected static string $resource = StockLocationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Tables\Actions\EditAction::make(),
        ];
    }

    protected function formSchema(): array
    {
        return [
            TextColumn::make('name'),
            TextColumn::make('code'),
            TextColumn::make('warehouse.name'),
            TextColumn::make('description'),
            TextColumn::make('is_active'),
            TextColumn::make('createdBy.name'),
            TextColumn::make('created_at'),
            TextColumn::make('updated_at'),
        ];
    }
}
