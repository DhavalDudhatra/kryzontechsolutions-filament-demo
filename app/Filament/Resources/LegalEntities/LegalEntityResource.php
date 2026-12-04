<?php

namespace App\Filament\Resources\LegalEntities;

use App\Filament\Resources\Concerns\AuthorizesWithPermissions;
use App\Filament\Resources\LegalEntities\Pages\EditLegalEntity;
use App\Filament\Resources\LegalEntities\Pages\ListLegalEntities;
use App\Filament\Resources\LegalEntities\Pages\ViewLegalEntity;
use App\Filament\Resources\LegalEntities\Schemas\LegalEntityForm;
use App\Filament\Resources\LegalEntities\Schemas\LegalEntityInfolist;
use App\Filament\Resources\LegalEntities\Tables\LegalEntitiesTable;
use App\Models\LegalEntity;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class LegalEntityResource extends Resource
{
    use AuthorizesWithPermissions;

    protected static ?string $model = LegalEntity::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-building-office';

    protected static string|\UnitEnum|null $navigationGroup = 'Finance';

    protected static ?int $navigationSort = 4;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return LegalEntityForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return LegalEntityInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LegalEntitiesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListLegalEntities::route('/'),
            'create' => EditLegalEntity::route('/create'),
            'view' => ViewLegalEntity::route('/{record}'),
            'edit' => EditLegalEntity::route('/{record}/edit'),
        ];
    }
}
