<?php

namespace App\Filament\Resources\PurchaseBills\Pages;

use App\Filament\Resources\PurchaseBills\PurchaseBillResource;
use Filament\Resources\Pages\ViewRecord;
use Filament\Tables\Columns\TextColumn;

class ViewPurchaseBill extends ViewRecord
{
    protected static string $resource = PurchaseBillResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Tables\Actions\EditAction::make(),
        ];
    }

    protected function formSchema(): array
    {
        return [
            TextColumn::make('bill_number'),
            TextColumn::make('supplier.name'),
            TextColumn::make('purchaseOrder.order_number')
                ->label('PO #'),
            TextColumn::make('subtotal')
                ->money('USD'),
            TextColumn::make('tax_amount')
                ->money('USD')
                ->label('Tax'),
            TextColumn::make('total_amount')
                ->money('USD')
                ->label('Total'),
            TextColumn::make('due_date')
                ->date(),
            TextColumn::make('status')
                ->badge()
                ->colors(['success', 'warning', 'danger']),
            TextColumn::make('createdBy.name'),
            TextColumn::make('created_at'),
        ];
    }
}
