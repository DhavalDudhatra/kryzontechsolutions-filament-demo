<?php

namespace App\Filament\Resources\StockLocations\Pages;

use App\Filament\Resources\StockLocations\StockLocationResource;
use App\Models\Warehouse;
use Filament\Resources\Pages\EditRecord;
use Filament\Tables\Columns\TextColumn;

class EditStockLocation extends EditRecord
{
    protected static string $resource = StockLocationResource::class;

    protected function formSchema(): array
    {
        return [
            TextColumn::make('name'),
            TextColumn::make('code'),
            TextColumn::make('warehouse_id')->select(fn () => Warehouse::pluck('name', 'id')),
            TextColumn::make('description'),
            TextColumn::make('is_active'),
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Tables\Actions\CancelAction::make(),
        ];
    }
}
