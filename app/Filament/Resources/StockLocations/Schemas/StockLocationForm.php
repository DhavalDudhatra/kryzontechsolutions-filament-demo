<?php

namespace App\Filament\Resources\StockLocations\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Select;
use Filament\Schemas\Components\TextInput;
use Filament\Schemas\Components\Toggle;
use Filament\Schemas\Schema;

return function (Schema $schema): Schema {
    return $schema
        ->columns(2)
        ->sections([
            Section::make('Location Details')
                ->columns(2)
                ->schema([
                    TextInput::make('name')
                        ->required()
                        ->maxLength(255),
                    TextInput::make('code')
                        ->maxLength(20)
                        ->rule('unique:stock_locations,code,exceptCurrent'),
                    Select::make('warehouse_id')
                        ->relationship('warehouse', 'name')
                        ->required()
                        ->searchable()
                        ->preload(),
                    TextInput::make('description')
                        ->columnSpanFull(),
                    Toggle::make('is_active')
                        ->default(true),
                ]),
        ]);
};
