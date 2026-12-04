<?php

namespace App\Filament\Resources\ReorderRules;

use App\Filament\Resources\Concerns\AuthorizesWithPermissions;
use App\Filament\Resources\ReorderRules\Pages\EditReorderRule;
use App\Filament\Resources\ReorderRules\Pages\ListReorderRules;
use App\Filament\Resources\ReorderRules\Pages\ViewReorderRule;
use App\Filament\Resources\ReorderRules\Schemas\ReorderRuleForm;
use App\Filament\Resources\ReorderRules\Schemas\ReorderRuleInfolist;
use App\Filament\Resources\ReorderRules\Tables\ReorderRulesTable;
use App\Models\ReorderRule;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ReorderRuleResource extends Resource
{
    use AuthorizesWithPermissions;

    protected static ?string $model = ReorderRule::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-arrow-path-rounded-square';

    protected static string|\UnitEnum|null $navigationGroup = 'Inventory';

    protected static ?int $navigationSort = 6;

    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Schema $schema): Schema
    {
        return ReorderRuleForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ReorderRuleInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ReorderRulesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListReorderRules::route('/'),
            'view' => ViewReorderRule::route('/{record}'),
            'edit' => EditReorderRule::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->withoutGlobalScopes([SoftDeletingScope::class])
            ->with(['product:id,name,sku', 'warehouse:id,name', 'createdBy:id,name']);
    }
}
