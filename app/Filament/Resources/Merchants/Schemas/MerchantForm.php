<?php

namespace App\Filament\Resources\Merchants\Schemas;

use Filament\Schemas\Components;
use Filament\Schemas\Schema;

class MerchantForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->schema([
                Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),

                Components\TextInput::make('email')
                    ->email()
                    ->maxLength(255)
                    ->nullable(),

                Components\TextInput::make('tax_number')
                    ->maxLength(50)
                    ->nullable(),

                Components\Select::make('currency')
                    ->options([
                        'USD' => 'US Dollar',
                        'EUR' => 'Euro',
                        'GBP' => 'British Pound',
                        'JPY' => 'Japanese Yen',
                    ])
                    ->default('USD'),

                Components\Toggle::make('is_platform_merchant')
                    ->label('Platform Merchant')
                    ->default(false),

                Components\Toggle::make('is_active')
                    ->label('Active')
                    ->default(true),
            ]);
    }
}
