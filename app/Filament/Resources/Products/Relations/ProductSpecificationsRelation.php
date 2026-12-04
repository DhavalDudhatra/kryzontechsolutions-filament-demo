<?php

namespace App\Filament\Resources\Products\Relations;

use App\Models\ProductSpecification;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;

class ProductSpecificationsRelation extends RelationManager
{
    protected static ?string $model = ProductSpecification::class;

    protected function getHeader(): string
    {
        return 'Specifications';
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('attribute_id')
                ->label('Attribute')
                ->relationship('attribute', 'name')
                ->searchable()
                ->preload()
                ->required(),

            Textarea::make('value')
                ->label('Value')
                ->columnSpanFull(),

            Select::make('is_default')
                ->label('Default')
                ->options([
                    1 => 'Yes',
                    0 => 'No',
                ])
                ->default(0),
        ]);
    }

    protected function getTableColumns(): array
    {
        return [
            Select::make('attribute_id')
                ->label('Attribute')
                ->relationship('attribute', 'name')
                ->searchable(),

            TextColumn::make('value')
                ->label('Value')
                ->tooltip(function (TextColumn $column): ?string {
                    $value = $column->getState();

                    return mb_strlen($value ?? '') > 50 ? $value : null;
                }),

            ToggleColumn::make('is_default')
                ->label('Default'),
        ];
    }
}
