<?php

namespace App\Filament\Resources\PurchaseReturns\Pages;

use App\Filament\Resources\PurchaseReturns\PurchaseReturnResource;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use Filament\Resources\Pages\EditRecord;
use Filament\Tables\Columns\TextColumn;

class EditPurchaseReturn extends EditRecord
{
    protected static string $resource = PurchaseReturnResource::class;

    protected function formSchema(): array
    {
        return [
            TextColumn::make('supplier_id')
                ->select(fn () => Supplier::pluck('name', 'id'))
                ->required(),
            TextColumn::make('purchase_order_id')
                ->select(fn () => PurchaseOrder::pluck('order_number', 'id'))
                ->nullable(),
            TextColumn::make('return_number')
                ->maxLength(50)
                ->required(),
            TextColumn::make('total_amount')
                ->numeric()
                ->decimal(2),
            TextColumn::make('status')
                ->select([
                    'pending' => 'Pending',
                    'approved' => 'Approved',
                    'rejected' => 'Rejected',
                    'completed' => 'Completed',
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
