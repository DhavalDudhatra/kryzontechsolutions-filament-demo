<?php

namespace App\Filament\Resources\ReorderRules\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Select;
use Filament\Schemas\Components\TextInput;
use Filament\Schemas\Schema;

return function (Schema $schema): Schema {
    return $schema
        ->columns(2)
        ->sections([
            Section::make('Reorder Rule Details')
                ->columns(2)
                ->schema([
                    Select::make('product_id')
                        ->relationship('product', 'name')
                        ->searchable()
                        ->preload()
                        ->required(),
                    Select::make('warehouse_id')
                        ->relationship('warehouse', 'name')
                        ->searchable()
                        ->preload()
                        ->nullable()
                        ->label('Warehouse (null = global rule)'),
                    TextInput::make('minimum_stock')
                        ->integer()
                        ->default(0)
                        ->rule('min:0')
                        ->label('Minimum Stock'),
                    TextInput::make('maximum_stock')
                        ->integer()
                        ->nullable()
                        ->rule('min:0')
                        ->label('Maximum Stock'),
                    TextInput::make('reorder_quantity')
                        ->integer()
                        ->default(0)
                        ->rule('min:0')
                        ->label('Reorder Quantity'),
                    Toggle::make('is_active')
                        ->default(true),
                ]),
        ]);
};
