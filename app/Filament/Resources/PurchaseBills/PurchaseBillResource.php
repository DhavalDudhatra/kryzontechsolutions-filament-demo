<?php

namespace App\Filament\Resources\PurchaseBills;

use App\Filament\Resources\Concerns\AuthorizesWithPermissions;
use App\Filament\Resources\PurchaseBills\Pages\EditPurchaseBill;
use App\Filament\Resources\PurchaseBills\Pages\ListPurchaseBills;
use App\Filament\Resources\PurchaseBills\Pages\ViewPurchaseBill;
use App\Filament\Resources\PurchaseBills\Schemas\PurchaseBillForm;
use App\Filament\Resources\PurchaseBills\Schemas\PurchaseBillInfolist;
use App\Filament\Resources\PurchaseBills\Tables\PurchaseBillsTable;
use App\Models\PurchaseBill;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PurchaseBillResource extends Resource
{
    use AuthorizesWithPermissions;

    protected static ?string $model = PurchaseBill::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected static string|\UnitEnum|null $navigationGroup = 'Inventory';

    protected static ?int $navigationSort = 9;

    protected static ?string $recordTitleAttribute = 'bill_number';

    public static function form(Schema $schema): Schema
    {
        return PurchaseBillForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PurchaseBillInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PurchaseBillsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPurchaseBills::route('/'),
            'view' => ViewPurchaseBill::route('/{record}'),
            'edit' => EditPurchaseBill::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->withoutGlobalScopes([SoftDeletingScope::class])
            ->with(['supplier:id,name', 'purchaseOrder:id,order_number', 'createdBy:id,name']);
    }
}
