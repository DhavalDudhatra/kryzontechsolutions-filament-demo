<?php

namespace App\Filament\Resources\InventoryStocks\Pages;

use App\Filament\Resources\InventoryStocks\InventoryStockResource;
use Filament\Resources\Pages\ViewRecord;
use Filament\Tables\Columns\TextColumn;

class ViewInventoryStock extends ViewRecord
{
    protected static string $resource = InventoryStockResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Tables\Actions\EditAction::make(),
        ];
    }

    protected function formSchema(): array
    {
        return [
            TextColumn::make('product.id'),
            TextColumn::make('product.sku'),
            TextColumn::make('product.name'),
            TextColumn::make('warehouse.name'),
            TextColumn::make('quantity'),
            TextColumn::make('reserved_quantity'),
            TextColumn::make('available_quantity'),
            TextColumn::make('cost_price'),
            TextColumn::make('last_cost_price'),
            TextColumn::make('createdBy.name'),
            TextColumn::make('created_at'),
            TextColumn::make('updated_at'),
        ];
    }
}
