<?php

namespace App\Filament\Resources\Customers\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CustomerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Customer Details')->schema([
                TextInput::make('name')->label('Customer Name')->required()->maxLength(255),
                TextInput::make('email')->label('Email')->email()->maxLength(255),
                TextInput::make('phone')->label('Phone')->tel()->maxLength(30),
                Textarea::make('address')->label('Address')->rows(3)->columnSpanFull(),
                Toggle::make('is_active')->label('Active')->default(true)->required(),
            ])->columnSpanFull(),
        ]);
    }
}
