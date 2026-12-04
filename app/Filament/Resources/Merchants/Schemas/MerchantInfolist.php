<?php

namespace App\Filament\Resources\Merchants\Schemas;

use Filament\Schemas\Components;
use Filament\Schemas\Schema;

class MerchantInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->schema([
                Components\TextInput::make('name')
                    ->label('Merchant Name')
                    ->required(),

                Components\TextInput::make('email')
                    ->email()
                    ->label('Email'),

                Components\Select::make('currency')
                    ->options([
                        'USD' => 'US Dollar',
                        'EUR' => 'Euro',
                        'GBP' => 'British Pound',
                        'JPY' => 'Japanese Yen',
                    ])
                    ->default('USD'),

                Components\Toggle::make('is_platform_merchant')
                    ->label('Platform Merchant'),

                Components\Toggle::make('is_active')
                    ->label('Active'),

                Components\BelongsTo::make('user')
                    ->label('Created By')
                    ->relationship('user', 'name'),
            ]);
    }
}
