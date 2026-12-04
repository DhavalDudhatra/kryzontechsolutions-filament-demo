<?php

namespace App\Filament\Resources\LegalEntities\Schemas;

use Filament\Schemas\Components;
use Filament\Schemas\Schema;

class LegalEntityInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->schema([
                Components\TextInput::make('name')
                    ->label('Legal Entity Name')
                    ->required(),

                Components\TextInput::make('registration_number')
                    ->label('Registration Number')
                    ->unique(ignoreRecord: true)
                    ->nullable(),

                Components\TextInput::make('legal_form')
                    ->label('Legal Form')
                    ->nullable(),

                Components\TextInput::make('address')
                    ->label('Address')
                    ->maxLength(500)
                    ->nullable(),

                Components\TextInput::make('city')
                    ->label('City')
                    ->maxLength(100)
                    ->nullable(),

                Components\TextInput::make('country')
                    ->label('Country')
                    ->maxLength(100)
                    ->nullable(),

                Components\TextInput::make('tax_id')
                    ->label('Tax ID')
                    ->maxLength(50)
                    ->nullable(),

                Components\Toggle::make('is_active')
                    ->label('Active'),
            ]);
    }
}
