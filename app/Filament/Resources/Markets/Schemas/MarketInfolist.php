<?php

namespace App\Filament\Resources\Markets\Schemas;

use Filament\Schemas\Components;
use Filament\Schemas\Schema;

class MarketInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->schema([
                Components\TextInput::make('name')
                    ->label('Market Name')
                    ->required(),

                Components\TextInput::make('code')
                    ->label('Code')
                    ->maxLength(10),

                Components\TextInput::make('currency')
                    ->label('Currency')
                    ->default('USD'),

                Components\Toggle::make('is_active')
                    ->label('Active'),
            ]);
    }
}
