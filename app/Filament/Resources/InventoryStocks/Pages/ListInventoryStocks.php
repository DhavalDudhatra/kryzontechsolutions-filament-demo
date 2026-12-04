<?php

namespace App\Filament\Resources\InventoryStocks\Pages;

use App\Filament\Resources\InventoryStocks\InventoryStockResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ListInventoryStocks extends ListRecords
{
    protected static string $resource = InventoryStockResource::class;

    public function getTable(): Table
    {
        return Table::make('table', function (Builder $builder): Builder {
            return $builder->defaultSort('product_id');
        })
            ->defaultPaginationPageOption(25)
            ->poll('disabled')
            ->reorderable('disabled')
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->modalHeading('Create Inventory Stock Level'),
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
