<?php

namespace App\Filament\Resources\PurchaseBills\Tables;

use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;

class PurchaseBillsTable
{
    protected static function makeTable(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('bill_number'),
                TextColumn::make('supplier.name'),
                TextColumn::make('purchaseOrder.order_number')
                    ->label('PO #'),
                TextColumn::make('subtotal')
                    ->money('USD'),
                TextColumn::make('tax_amount')
                    ->money('USD')
                    ->label('Tax'),
                TextColumn::make('total_amount')
                    ->money('USD')
                    ->label('Total'),
                TextColumn::make('due_date')
                    ->date(),
                TextColumn::make('status')
                    ->badge()
                    ->colors(['success', 'warning', 'danger']),
                TextColumn::make('createdBy.name'),
                TextColumn::make('created_at')
                    ->dateTime(),
            ])
            ->filters([
                Filter::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'paid' => 'Paid',
                        'partial' => 'Partial',
                        'overdue' => 'Overdue',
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
