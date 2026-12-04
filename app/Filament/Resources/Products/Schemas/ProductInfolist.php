<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProductInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Product Details')
                ->schema([
                    TextInput::make('name')
                        ->label('Name'),

                    Select::make('brand_id')
                        ->label('Brand')
                        ->relationship('brand', 'name')
                        ->searchable(),

                    TextInput::make('sku')
                        ->label('SKU'),

                    TextInput::make('barcode')
                        ->label('Barcode'),

                    Select::make('status')
                        ->label('Status')
                        ->options([
                            'draft' => 'Draft',
                            'pending_approval' => 'Pending Approval',
                            'approved' => 'Approved',
                            'rejected' => 'Rejected',
                        ]),

                    Select::make('is_active')
                        ->label('Visible')
                        ->options([
                            1 => 'Active',
                            0 => 'Inactive',
                        ]),

                    TextInput::make('stock_quantity')
                        ->label('Stock')
                        ->integer(),

                    Select::make('category.name')
                        ->label('Category')
                        ->relationship('category', 'name')
                        ->searchable(),

                    TextInput::make('merchant_price')
                        ->label('Price')
                        ->numeric(),

                    Toggle::make('is_active')
                        ->label('Active'),
                ]),
        ]);
    }
}
