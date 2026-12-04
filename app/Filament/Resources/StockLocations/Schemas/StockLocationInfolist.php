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
                        ->unique(ignoreRecord: true),
                    Select::make('warehouse_id')
                        ->relationship('warehouse', 'name')
                        ->required(),
                    TextInput::make('description')
                        ->columnSpanFull(),
                    Toggle::make('is_active'),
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
