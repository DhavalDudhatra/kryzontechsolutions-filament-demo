<?php

namespace App\Filament\Resources\ReorderRules\Pages;

use App\Filament\Resources\ReorderRules\ReorderRuleResource;
use Filament\Resources\Pages\ViewRecord;
use Filament\Tables\Columns\TextColumn;

class ViewReorderRule extends ViewRecord
{
    protected static string $resource = ReorderRuleResource::class;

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
            TextColumn::make('minimum_stock'),
            TextColumn::make('maximum_stock'),
            TextColumn::make('reorder_quantity'),
            TextColumn::make('is_active')
                ->badge()
                ->colors(['success', 'warning']),
            TextColumn::make('createdBy.name'),
            TextColumn::make('created_at'),
        ];
    }
}
