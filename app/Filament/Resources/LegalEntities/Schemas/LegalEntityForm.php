<?php

namespace App\Filament\Resources\LegalEntities\Schemas;

use Filament\Schemas\Components;
use Filament\Schemas\Schema;

class LegalEntityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->schema([
                Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),

                Components\TextInput::make('registration_number')
                    ->maxLength(50)
                    ->unique(ignoreRecord: true)
                    ->nullable(),

                Components\TextInput::make('legal_form')
                    ->maxLength(50)
                    ->nullable(),

                Components\TextInput::make('address')
                    ->required()
                    ->maxLength(500)
                    ->nullable(),

                Components\TextInput::make('city')
                    ->required()
                    ->maxLength(100)
                    ->nullable(),

                Components\TextInput::make('state')
                    ->maxLength(100)
                    ->nullable(),

                Components\TextInput::make('postal_code')
                    ->maxLength(20)
                    ->nullable(),

                Components\TextInput::make('country')
                    ->required()
                    ->maxLength(100)
                    ->nullable(),

                Components\TextInput::make('tax_id')
                    ->maxLength(50)
                    ->nullable(),

                Components\Toggle::make('is_active')
                    ->label('Active')
                    ->default(true),
            ]);
    }
}
