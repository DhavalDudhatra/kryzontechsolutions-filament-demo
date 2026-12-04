<?php

namespace App\Filament\Resources\PurchaseReturns\Pages;

use App\Filament\Resources\PurchaseReturns\PurchaseReturnResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ListPurchaseReturns extends ListRecords
{
    protected static string $resource = PurchaseReturnResource::class;

    public function getTable(): Table
    {
        return Table::make('table', function (Builder $builder): Builder {
            return $builder->defaultSort('supplier_id');
        })
            ->defaultPaginationPageOption(25)
            ->poll('disabled')
            ->reorderable('disabled')
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->modalHeading('Create Purchase Return'),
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
