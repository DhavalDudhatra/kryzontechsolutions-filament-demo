<?php

namespace App\Filament\Resources\StockReservations\Tables;

use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;

class StockReservationsTable
{
    protected static function makeTable(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('product.name')
                    ->searchable(),
                TextColumn::make('warehouse.name'),
                TextColumn::make('quantity'),
                TextColumn::make('order_type')
                    ->label('Order Type')
                    ->select([
                        'purchase_order' => 'Purchase Order',
                        'sale_order' => 'Sale Order',
                        'production' => 'Production Order',
                    ]),
                TextColumn::make('order_id'),
                TextColumn::make('status')
                    ->badge()
                    ->colors(['success', 'warning', 'danger'])
                    ->getStateUsing(function ($record) {
                        return $record->is_active ? 'Active' : 'Cancelled';
                    }),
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
