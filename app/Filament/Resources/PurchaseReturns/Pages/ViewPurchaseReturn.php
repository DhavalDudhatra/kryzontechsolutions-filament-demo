<?php

namespace App\Filament\Resources\PurchaseReturns\Pages;

use App\Filament\Resources\PurchaseReturns\PurchaseReturnResource;
use Filament\Resources\Pages\ViewRecord;
use Filament\Tables\Columns\TextColumn;

class ViewPurchaseReturn extends ViewRecord
{
    protected static string $resource = PurchaseReturnResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Tables\Actions\EditAction::make(),
        ];
    }

    protected function formSchema(): array
    {
        return [
            TextColumn::make('return_number'),
            TextColumn::make('supplier.name'),
            TextColumn::make('purchaseOrder.order_number')
                ->label('PO #'),
            TextColumn::make('total_amount')
                ->money('USD')
                ->label('Total'),
            TextColumn::make('status')
                ->badge()
                ->colors(['success', 'warning', 'danger']),
            TextColumn::make('createdBy.name'),
            TextColumn::make('created_at'),
        ];
    }
}
