<?php

namespace App\Filament\Resources\Products\Relations;

use App\Models\ProductVariant;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;

class ProductVariantsRelation extends RelationManager
{
    protected static ?string $model = ProductVariant::class;

    protected function getHeader(): string
    {
        return 'Variants';
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Grid::make(2)
                ->schema([
                    Select::make('category_id')
                        ->relationship('category', 'name')
                        ->searchable()
                        ->preload()
                        ->required(),

                    Select::make('brand_id')
                        ->relationship('brand', 'name')
                        ->searchable()
                        ->preload(),

                    TextInput::make('sku')
                        ->required()
                        ->maxLength(50),

                    TextInput::make('barcode')
                        ->maxLength(50),

                    TextInput::make('price')
                        ->required()
                        ->numeric()
                        ->minValue(0),

                    Select::make('is_active')
                        ->options([
                            1 => 'Active',
                            0 => 'Inactive',
                        ])
                        ->required(),

                    TextInput::make('stock_quantity')
                        ->integer()
                        ->minValue(0)
                        ->default(0),

                    TextInput::make('low_stock_threshold')
                        ->integer()
                        ->minValue(0)
                        ->default(5),
                ]),
        ]);
    }

    protected function getTableColumns(): array
    {
        return [
            TextColumn::make('sku')
                ->label('SKU')
                ->sortable()
                ->searchable(),

            TextColumn::make('barcode')
                ->label('Barcode'),

            TextColumn::make('price')
                ->money(),

            ToggleColumn::make('is_active')
                ->label('Status'),

            TextColumn::make('stock_quantity')
                ->label('Stock'),

            TextColumn::make('createdBy.name')
                ->label('Created By')
                ->placeholder('-'),
        ];
    }
}
