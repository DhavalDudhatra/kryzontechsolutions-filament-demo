<?php

namespace App\Filament\Resources\PurchaseBills\Pages;

use App\Filament\Resources\PurchaseBills\PurchaseBillResource;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use Filament\Resources\Pages\EditRecord;
use Filament\Tables\Columns\TextColumn;

class EditPurchaseBill extends EditRecord
{
    protected static string $resource = PurchaseBillResource::class;

    protected function formSchema(): array
    {
        return [
            TextColumn::make('supplier_id')
                ->select(fn () => Supplier::pluck('name', 'id'))
                ->required(),
            TextColumn::make('purchase_order_id')
                ->select(fn () => PurchaseOrder::pluck('order_number', 'id'))
                ->nullable(),
            TextColumn::make('bill_number')
                ->maxLength(50)
                ->required(),
            TextColumn::make('subtotal')
                ->numeric()
                ->decimal(2),
            TextColumn::make('tax_amount')
                ->numeric()
                ->decimal(2),
            TextColumn::make('total_amount')
                ->numeric()
                ->decimal(2),
            TextColumn::make('due_date')
                ->date(),
            TextColumn::make('status')
                ->select([
                    'pending' => 'Pending',
                    'paid' => 'Paid',
                    'partial' => 'Partial',
                    'overdue' => 'Overdue',
                ])
                ->default('pending'),
            TextColumn::make('notes')
                ->textarea()
                ->columnSpanFull(),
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
