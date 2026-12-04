<?php

namespace App\Filament\Resources\Markets;

use App\Filament\Resources\Concerns\AuthorizesWithPermissions;
use App\Filament\Resources\Markets\Pages\EditMarket;
use App\Filament\Resources\Markets\Pages\ListMarkets;
use App\Filament\Resources\Markets\Pages\ViewMarket;
use App\Filament\Resources\Markets\Schemas\MarketForm;
use App\Filament\Resources\Markets\Schemas\MarketInfolist;
use App\Filament\Resources\Markets\Tables\MarketsTable;
use App\Models\Market;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class MarketResource extends Resource
{
    use AuthorizesWithPermissions;

    protected static ?string $model = Market::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-globe-alt';

    protected static string|\UnitEnum|null $navigationGroup = 'Settings';

    protected static ?int $navigationSort = 4;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return MarketForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return MarketInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MarketsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMarkets::route('/'),
            'create' => EditMarket::route('/create'),
            'view' => ViewMarket::route('/{record}'),
            'edit' => EditMarket::route('/{record}/edit'),
        ];
    }
}
