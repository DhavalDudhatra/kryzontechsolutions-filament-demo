<?php

namespace App\Filament\Resources\StockReservations\Pages;

use App\Filament\Resources\StockReservations\StockReservationResource;
use Filament\Resources\Pages\ViewRecord;
use Filament\Tables\Columns\TextColumn;

class ViewStockReservation extends ViewRecord
{
    protected static string $resource = StockReservationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Tables\Actions\EditAction::make(),
        ];
    }

    protected function formSchema(): array
    {
        return [
            TextColumn::make('product.name'),
            TextColumn::make('warehouse.name'),
            TextColumn::make('quantity'),
            TextColumn::make('order_type'),
            TextColumn::make('order_id'),
            TextColumn::make('status')
                ->badge()
                ->colors(['success', 'warning', 'danger']),
            TextColumn::make('createdBy.name'),
            TextColumn::make('created_at'),
        ];
    }
}
