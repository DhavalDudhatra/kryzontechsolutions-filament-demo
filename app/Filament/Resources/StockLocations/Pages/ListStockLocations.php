<?php

namespace App\Filament\Resources\StockLocations\Pages;

use App\Filament\Resources\StockLocations\StockLocationResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ListStockLocations extends ListRecords
{
    protected static string $resource = StockLocationResource::class;

    public function getTable(): Table
    {
        return Table::make('table', function (Builder $builder): Builder {
            return $builder->defaultSort('warehouse_id');
        })
            ->defaultPaginationPageOption(25)
            ->poll('disabled')
            ->reorderable('disabled')
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->modalHeading('Create Stock Location'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
