<?php

namespace App\Filament\Resources\StockLocations;

use App\Filament\Resources\Concerns\AuthorizesWithPermissions;
use App\Filament\Resources\StockLocations\Pages\EditStockLocation;
use App\Filament\Resources\StockLocations\Pages\ListStockLocations;
use App\Filament\Resources\StockLocations\Pages\ViewStockLocation;
use App\Filament\Resources\StockLocations\Schemas\StockLocationForm;
use App\Filament\Resources\StockLocations\Schemas\StockLocationInfolist;
use App\Filament\Resources\StockLocations\Tables\StockLocationsTable;
use App\Models\StockLocation;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class StockLocationResource extends Resource
{
    use AuthorizesWithPermissions;

    protected static ?string $model = StockLocation::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-map-pin';

    protected static string|\UnitEnum|null $navigationGroup = 'Inventory';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return StockLocationForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return StockLocationInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StockLocationsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListStockLocations::route('/'),
            'view' => ViewStockLocation::route('/{record}'),
            'edit' => EditStockLocation::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->withoutGlobalScopes([SoftDeletingScope::class])->with(['warehouse:id,name', 'createdBy:id,name']);
    }
}
