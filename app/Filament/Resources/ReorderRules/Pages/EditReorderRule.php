<?php

namespace App\Filament\Resources\ReorderRules\Pages;

use App\Filament\Resources\ReorderRules\ReorderRuleResource;
use Filament\Resources\Pages\EditRecord;
use Filament\Tables\Columns\TextColumn;

class EditReorderRule extends EditRecord
{
    protected static string $resource = ReorderRuleResource::class;

    protected function formSchema(): array
    {
        return [
            TextColumn::make('product_id')->hidden(),
            TextColumn::make('warehouse_id')->hidden(),
            TextColumn::make('minimum_stock')
                ->integer()
                ->default(0),
            TextColumn::make('maximum_stock')
                ->integer()
                ->nullable(),
            TextColumn::make('reorder_quantity')
                ->integer()
                ->default(0),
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
