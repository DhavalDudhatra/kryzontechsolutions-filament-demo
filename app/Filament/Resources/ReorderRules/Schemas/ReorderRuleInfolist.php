<?php

namespace App\Filament\Resources\ReorderRules\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Select;
use Filament\Schemas\Components\TextInput;
use Filament\Schemas\Components\Toggle;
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
                        ->label('Warehouse (null = global)'),
                    TextInput::make('minimum_stock')
                        ->integer()
                        ->default(0)
                        ->rule('min:0'),
                    TextInput::make('maximum_stock')
                        ->integer()
                        ->nullable()
                        ->rule('min:0'),
                    TextInput::make('reorder_quantity')
                        ->integer()
                        ->default(0)
                        ->rule('min:0'),
                    Toggle::make('is_active')
                        ->default(true),
                ]),
            Section::make('Rule Status')
                ->columns(2)
                ->schema([
                    TextInput::make('needs_reorder')
                        ->disabled()
                        ->label('Needs Reorder'),
                    TextInput::make('recommended_quantity')
                        ->disabled()
                        ->label('Recommended Qty'),
                ]),
        ]);
};
