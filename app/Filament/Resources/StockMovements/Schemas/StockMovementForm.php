<?php

namespace App\Filament\Resources\StockMovements\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class StockMovementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Movement Details')->schema([
                Select::make('product_id')->label('Product')->relationship('product', 'name')->required()->searchable(),
                Select::make('warehouse_id')->label('Warehouse')->relationship('warehouse', 'name')->required()->searchable(),
                Select::make('type')->label('Type')->options(['in' => 'Stock In', 'out' => 'Stock Out', 'adjust' => 'Adjustment'])->required(),
                TextInput::make('quantity')->label('Quantity')->numeric()->required()->minValue(1)->helperText('Adjustments can be negative when entered via the service.'),
                Textarea::make('notes')->label('Notes')->rows(2)->columnSpanFull(),
            ])->columnSpanFull(),
        ]);
    }
}
