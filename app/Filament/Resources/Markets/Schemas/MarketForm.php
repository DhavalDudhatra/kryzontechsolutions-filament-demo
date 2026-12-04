<?php

namespace App\Filament\Resources\Markets\Schemas;

use Filament\Schemas\Components;
use Filament\Schemas\Schema;

class MarketForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->schema([
                Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),

                Components\TextInput::make('code')
                    ->required()
                    ->maxLength(10)
                    ->regex('/^[A-Z]{2}$/', 'Code must be a 2-letter country code'),

                Components\TextInput::make('currency')
                    ->required()
                    ->default('USD'),

                Components\Toggle::make('is_active')
                    ->label('Active')
                    ->default(true),
            ]);
    }
}
