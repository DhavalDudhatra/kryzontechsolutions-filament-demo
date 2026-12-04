<?php

namespace App\Filament\Resources\StockReservations\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Select;
use Filament\Schemas\Components\TextInput;
use Filament\Schemas\Components\Toggle;
use Filament\Schemas\Schema;

return function (Schema $schema): Schema {
    return $schema
        ->columns(2)
        ->sections([
            Section::make('Reservation Details')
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
                        ->required()
                        ->rule('min:1'),
                    Select::make('order_type')
                        ->options([
                            'purchase_order' => 'Purchase Order',
                            'sale_order' => 'Sale Order',
                            'production' => 'Production Order',
                        ])
                        ->default('purchase_order'),
                    TextInput::make('order_id')
                        ->integer()
                        ->default(0),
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
                ]),
        ]);
};
