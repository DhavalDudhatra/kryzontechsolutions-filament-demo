<?php

namespace App\Filament\Resources\StockReservations\Pages;

use App\Filament\Resources\StockReservations\StockReservationResource;
use Filament\Resources\Pages\EditRecord;
use Filament\Tables\Columns\TextColumn;

class EditStockReservation extends EditRecord
{
    protected static string $resource = StockReservationResource::class;

    protected function formSchema(): array
    {
        return [
            TextColumn::make('product_id')->hidden(),
            TextColumn::make('warehouse_id')->hidden(),
            TextColumn::make('quantity')
                ->integer()
                ->default(0),
            TextColumn::make('order_type')
                ->select([
                    'purchase_order' => 'Purchase Order',
                    'sale_order' => 'Sale Order',
                    'production' => 'Production Order',
                ]),
            TextColumn::make('order_id')
                ->integer(),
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
