<?php

namespace App\Filament\Resources\Merchants;

use App\Filament\Resources\Concerns\AuthorizesWithPermissions;
use App\Filament\Resources\Merchants\Pages\EditMerchant;
use App\Filament\Resources\Merchants\Pages\ListMerchants;
use App\Filament\Resources\Merchants\Pages\ViewMerchant;
use App\Filament\Resources\Merchants\Schemas\MerchantForm;
use App\Filament\Resources\Merchants\Schemas\MerchantInfolist;
use App\Filament\Resources\Merchants\Tables\MerchantsTable;
use App\Models\Merchant;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class MerchantResource extends Resource
{
    use AuthorizesWithPermissions;

    protected static ?string $model = Merchant::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-building-storefront';

    protected static string|\UnitEnum|null $navigationGroup = 'Shop';

    protected static ?int $navigationSort = 6;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return MerchantForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return MerchantInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MerchantsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMerchants::route('/'),
            'create' => EditMerchant::route('/create'),
            'view' => ViewMerchant::route('/{record}'),
            'edit' => EditMerchant::route('/{record}/edit'),
        ];
    }
}
