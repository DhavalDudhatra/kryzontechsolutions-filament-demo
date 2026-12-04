<?php

namespace App\Filament\Resources\PurchaseReturns\Schemas;

use Filament\Schemas\Components\Money;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Select;
use Filament\Schemas\Components\TextInput;
use Filament\Schemas\Schema;

return function (Schema $schema): Schema {
    return $schema
        ->columns(2)
        ->sections([
            Section::make('Return Details')
                ->columns(2)
                ->schema([
                    Select::make('supplier_id')
                        ->relationship('supplier', 'name')
                        ->searchable()
                        ->preload()
                        ->required(),
                    Select::make('purchase_order_id')
                        ->relationship('purchaseOrder', 'order_number')
                        ->searchable()
                        ->preload()
                        ->nullable(),
                    TextInput::make('return_number')
                        ->maxLength(50)
                        ->required(),
                    Money::make('total_amount')
                        ->currency('USD')
                        ->label('Total Amount'),
                    Select::make('status')
                        ->options([
                            'pending' => 'Pending',
                            'approved' => 'Approved',
                            'rejected' => 'Rejected',
                            'completed' => 'Completed',
                        ])
                        ->default('pending'),
                    TextInput::make('notes')
                        ->textarea()
                        ->columnSpanFull(),
                    Toggle::make('is_active')
                        ->default(true),
                ]),
            Section::make('Audit')
                ->columns(2)
                ->schema([
                    TextInput::make('created_by.name')
                        ->disabled()
                        ->placeholder('System'),
                    TextInput::make('created_at')
                        ->disabled()
                        ->placeholder('Auto-generated'),
                    TextInput::make('updated_at')
                        ->disabled()
                        ->placeholder('Auto-generated'),
                ]),
        ]);
};
