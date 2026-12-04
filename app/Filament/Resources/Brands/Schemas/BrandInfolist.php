<?php

namespace App\Filament\Resources\Brands\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\IconEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class BrandInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Brand Details')
                ->schema([
                    TextInput::make('name')
                        ->label('Name'),

                    TextInput::make('slug')
                        ->label('Slug'),

                    TextInput::make('color')
                        ->label('Color'),

                    IconEntry::make('is_active')
                        ->label('Status')
                        ->boolean()
                        ->trueIcon(Heroicon::OutlinedCheckCircle)
                        ->falseIcon(Heroicon::OutlinedXCircle)
                        ->trueColor('success')
                        ->falseColor('danger'),
                ]),
        ]);
    }
}
