<?php

namespace App\Filament\Resources\InventoryStocks\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Select;
use Filament\Schemas\Components\TextInput;
use Filament\Schemas\Components\Toggle;
use Filament\Schemas\Schema;

return function (Schema $schema): Schema {
    return $schema
        ->columns(2)
        ->sections([
            Section::make('Inventory Details')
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
                        ->required(),
                    TextInput::make('quantity')
                        ->integer()
                        ->default(0)
                        ->rule('min:0'),
                    TextInput::make('reserved_quantity')
                        ->integer()
                        ->default(0)
                        ->rule('min:0'),
                    TextInput::make('available_quantity')
                        ->integer()
                        ->default(0)
                        ->rule('min:0')
                        ->disabled(),
                    TextInput::make('cost_price')
                        ->numeric()
                        ->decimal(2),
                    TextInput::make('last_cost_price')
                        ->numeric()
                        ->decimal(2),
                    Toggle::make('is_active')
                        ->default(true),
                ]),
            Section::make('Audit')
                ->columns(2)
                ->schema([
                    TextInput::make('created_by.name')
                        ->disabled()
                        ->placeholder('System'),
                    TextInput::make('created_at')
                        ->disabled()
                        ->placeholder('Auto-generated'),
                    TextInput::make('updated_at')
                        ->disabled()
                        ->placeholder('Auto-generated'),
                ]),
        ]);
};
