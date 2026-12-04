<?php

namespace App\Filament\Resources\StockReservations;

use App\Filament\Resources\Concerns\AuthorizesWithPermissions;
use App\Filament\Resources\StockReservations\Pages\EditStockReservation;
use App\Filament\Resources\StockReservations\Pages\ListStockReservations;
use App\Filament\Resources\StockReservations\Pages\ViewStockReservation;
use App\Filament\Resources\StockReservations\Schemas\StockReservationForm;
use App\Filament\Resources\StockReservations\Schemas\StockReservationInfolist;
use App\Filament\Resources\StockReservations\Tables\StockReservationsTable;
use App\Models\StockReservation;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class StockReservationResource extends Resource
{
    use AuthorizesWithPermissions;

    protected static ?string $model = StockReservation::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-lock-closed';

    protected static string|\UnitEnum|null $navigationGroup = 'Inventory';

    protected static ?int $navigationSort = 4;

    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Schema $schema): Schema
    {
        return StockReservationForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return StockReservationInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StockReservationsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListStockReservations::route('/'),
            'view' => ViewStockReservation::route('/{record}'),
            'edit' => EditStockReservation::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->withoutGlobalScopes([SoftDeletingScope::class])
            ->with(['product:id,name', 'warehouse:id,name', 'createdBy:id,name']);
    }
}
