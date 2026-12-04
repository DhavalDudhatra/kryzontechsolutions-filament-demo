<?php

namespace App\Filament\Resources\InventoryStocks\Pages;

use App\Filament\Resources\InventoryStocks\InventoryStockResource;
use Filament\Resources\Pages\EditRecord;
use Filament\Tables\Columns\TextColumn;

class EditInventoryStock extends EditRecord
{
    protected static string $resource = InventoryStockResource::class;

    protected function formSchema(): array
    {
        return [
            TextColumn::make('product_id')->hidden(),
            TextColumn::make('warehouse_id')->hidden(),
            TextColumn::make('quantity')
                ->integer()
                ->default(0),
            TextColumn::make('reserved_quantity')
                ->integer()
                ->default(0),
            TextColumn::make('cost_price')
                ->numeric()
                ->decimal(2),
            TextColumn::make('last_cost_price')
                ->numeric()
                ->decimal(2),
            TextColumn::make('is_active')
                ->toggle()
                ->boolean(true)
                ->trueLabel('Active')
                ->falseLabel('Inactive'),
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Tables\Actions\CancelAction::make(),
        ];
    }
}
