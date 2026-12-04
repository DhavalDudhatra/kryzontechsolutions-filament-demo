<?php

namespace App\Filament\Resources\ReorderRules\Tables;

use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;

class ReorderRulesTable
{
    protected static function makeTable(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('product.name')
                    ->searchable(),
                TextColumn::make('product.sku'),
                TextColumn::make('warehouse.name'),
                TextColumn::make('minimum_stock'),
                TextColumn::make('maximum_stock'),
                TextColumn::make('reorder_quantity'),
                TextColumn::make('is_active')
                    ->toggle()
                    ->boolean(false)
                    ->trueLabel('Active')
                    ->falseLabel('Inactive'),
                TextColumn::make('createdBy.name'),
                TextColumn::make('created_at')
                    ->dateTime(),
            ])
            ->filters([
                Filter::make('is_active')
                    ->label('Status')
                    ->options([
                        '1' => 'Active',
                        '0' => 'Inactive',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\ViewAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('delete-selected')
                        ->requiresConfirmation()
                        ->action(function (array $records): void {
                            foreach ($records as $record) {
                                $record->delete();
                            }
                        }),
                ]),
            ]);
    }
}
