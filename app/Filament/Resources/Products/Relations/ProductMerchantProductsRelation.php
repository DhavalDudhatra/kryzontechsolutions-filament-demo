<?php

namespace App\Filament\Resources\Products\Relations;

use App\Models\MerchantProduct;
use Filament\Forms\Components\Select;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;

class ProductMerchantProductsRelation extends RelationManager
{
    protected static ?string $model = MerchantProduct::class;

    protected function getHeader(): string
    {
        return 'Merchant Listings';
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('merchant_id')
                ->label('Merchant')
                ->relationship('merchant', 'name')
                ->searchable()
                ->preload()
                ->required(),

            Select::make('market_id')
                ->label('Market')
                ->relationship('market', 'name')
                ->searchable()
                ->preload()
                ->nullable(),

            TextInput::make('merchant_sku')
                ->label('Merchant SKU')
                ->maxLength(50)
                ->required(),

            TextInput::make('merchant_price')
                ->label('Merchant Price')
                ->numeric()
                ->minValue(0)
                ->required(),

            TextInput::make('compare_at_price')
                ->label('Compare At Price')
                ->numeric()
                ->minValue(0),

            Select::make('status')
                ->label('Status')
                ->options([
                    'draft' => 'Draft',
                    'pending_approval' => 'Pending Approval',
                    'approved' => 'Approved',
                    'rejected' => 'Rejected',
                    'archived' => 'Archived',
                ])
                ->required()
                ->default('draft'),

            Select::make('inventory_manage')
                ->label('Inventory Management')
                ->options([
                    0 => 'Merchant manages',
                    1 => 'Platform manages',
                ])
                ->default(0),
        ]);
    }

    protected function getTableColumns(): array
    {
        return [
            Select::make('merchant_id')
                ->label('Merchant')
                ->relationship('merchant', 'name')
                ->searchable(),

            TextColumn::make('merchant_sku')
                ->label('Merchant SKU')
                ->sortable(),

            TextColumn::make('merchant_price')
                ->money(),

            ToggleColumn::make('status')
                ->label('Status')

                ->colors([
                    'danger' => 'rejected',
                    'warning' => 'pending_approval',
                    'success' => 'approved',
                ]),

            TextColumn::make('market.name')
                ->label('Market')
                ->placeholder('-'),

            TextColumn::make('createdBy.name')
                ->label('Created By')
                ->placeholder('-'),
        ];
    }
}
