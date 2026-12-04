<?php

declare(strict_types=1);

namespace App\Filament\Resources\Hr\Departments;

use App\Filament\Resources\Concerns\AuthorizesWithPermissions;
use App\Filament\Resources\Hr\Departments\Pages\ManageDepartments;
use App\Models\Department;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class DepartmentResource extends Resource
{
    use AuthorizesWithPermissions;

    protected static ?string $model = Department::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-building-office-2';

    protected static string|\UnitEnum|null $navigationGroup = 'Human Resources';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('code')->searchable()->sortable(),
                TextColumn::make('manager.name')->label('Manager')->placeholder('-'),
                TextColumn::make('employees_count')->counts('employees')->label('Employees')->badge(),
                TextColumn::make('is_active')->badge()->formatStateUsing(fn (bool $state): string => $state ? 'Active' : 'Inactive')->color(fn (bool $state): string => $state ? 'success' : 'gray'),
            ])
            ->headerActions([CreateAction::make()->schema(self::formSchema())->createAnother(false)])
            ->recordActions([EditAction::make()->schema(self::formSchema()), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])])
            ->defaultSort('name')
            ->paginated([10, 25, 50])
            ->striped();
    }

    /** @return array<int, mixed> */
    private static function formSchema(): array
    {
        return [
            TextInput::make('name')->required()->maxLength(255),
            TextInput::make('code')->required()->maxLength(30),
            Select::make('manager_id')->label('Manager')->relationship('manager', 'name')->searchable()->preload()->nullable(),
            Textarea::make('description')->rows(3)->columnSpanFull(),
            Toggle::make('is_active')->default(true),
        ];
    }

    public static function getPages(): array
    {
        return ['index' => ManageDepartments::route('/')];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with('manager:id,name')->withCount('employees');
    }
}
