<?php

namespace App\Filament\Resources\Brands\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BrandForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Brand Details')
                ->schema([
                    TextInput::make('name')
                        ->required()
                        ->maxLength(100),

                    TextInput::make('slug')
                        ->required()
                        ->maxLength(100),

                    TextInput::make('logo')
                        ->label('Logo URL')
                        ->url()
                        ->placeholder('https://example.com/logo.png'),

                    TextInput::make('color')
                        ->label('Color (hex)')
                        ->default('#3B82F6')
                        ->regex('/^#[0-9A-Fa-f]{6}$')
                        ->placeholder('#3B82F6'),

                    Select::make('is_active')
                        ->label('Status')
                        ->options([
                            1 => 'Active',
                            0 => 'Inactive',
                        ])
                        ->required()
                        ->default(1),
                ])
                ->columns(2)
                ->columnSpanFull(),
        ]);
    }
}
