<?php

namespace App\Filament\Resources\PurchaseBills\Schemas;

use Filament\Schemas\Components\Money;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Select;
use Filament\Schemas\Components\TextInput;
use Filament\Schemas\Components\Toggle;
use Filament\Schemas\Schema;

return function (Schema $schema): Schema {
    return $schema
        ->columns(2)
        ->sections([
            Section::make('Bill Details')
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
                    TextInput::make('bill_number')
                        ->maxLength(50)
                        ->required(),
                    Money::make('subtotal')
                        ->currency('USD')
                        ->label('Subtotal'),
                    Money::make('tax_amount')
                        ->currency('USD')
                        ->label('Tax'),
                    Money::make('total_amount')
                        ->currency('USD')
                        ->label('Total'),
                    TextInput::make('due_date')
                        ->date(),
                    Select::make('status')
                        ->options([
                            'pending' => 'Pending',
                            'paid' => 'Paid',
                            'partial' => 'Partial',
                            'overdue' => 'Overdue',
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
