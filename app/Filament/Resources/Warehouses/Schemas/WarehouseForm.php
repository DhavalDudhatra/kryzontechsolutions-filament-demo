<?php

namespace App\Filament\Resources\Warehouses\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class WarehouseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Warehouse Details')->schema([
                TextInput::make('name')->label('Warehouse Name')->required()->maxLength(255),
                TextInput::make('code')->label('Code')->required()->maxLength(30)->unique(ignoreRecord: true)->helperText('Unique code, e.g. WH-001'),
                Textarea::make('address')->label('Address')->rows(3)->columnSpanFull(),
                Toggle::make('is_active')->label('Active')->default(true)->required(),
            ])->columnSpanFull(),
        ]);
    }
}
