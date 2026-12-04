<?php

declare(strict_types=1);

namespace App\Filament\Resources\Hr\Employees;

use App\Enums\EmploymentType;
use App\Filament\Resources\Concerns\AuthorizesWithPermissions;
use App\Filament\Resources\Hr\Employees\Pages\ManageEmployees;
use App\Models\Employee;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class EmployeeResource extends Resource
{
    use AuthorizesWithPermissions;

    protected static ?string $model = Employee::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-identification';

    protected static string|\UnitEnum|null $navigationGroup = 'Human Resources';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'employee_number';

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('employee_number')->label('Employee #')->searchable()->sortable()->copyable(),
                TextColumn::make('full_name')->label('Name')->searchable(['first_name', 'last_name'])->sortable(['first_name']),
                TextColumn::make('email')->searchable()->toggleable(),
                TextColumn::make('department.name')->label('Department')->placeholder('-'),
                TextColumn::make('position')->searchable(),
                TextColumn::make('employment_type')->badge(),
                TextColumn::make('hire_date')->date()->sortable(),
                TextColumn::make('is_active')->badge()->formatStateUsing(fn (bool $state): string => $state ? 'Active' : 'Inactive')->color(fn (bool $state): string => $state ? 'success' : 'gray'),
            ])
            ->filters([SelectFilter::make('department_id')->relationship('department', 'name')])
            ->headerActions([CreateAction::make()->schema(self::formSchema())->createAnother(false)])
            ->recordActions([EditAction::make()->schema(self::formSchema()), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])])
            ->defaultSort('first_name')
            ->paginated([10, 25, 50])
            ->striped();
    }

    /** @return array<int, mixed> */
    private static function formSchema(): array
    {
        return [
            TextInput::make('employee_number')->required()->maxLength(40),
            TextInput::make('first_name')->required()->maxLength(255),
            TextInput::make('last_name')->required()->maxLength(255),
            TextInput::make('email')->email()->required()->maxLength(255),
            TextInput::make('phone')->tel()->maxLength(30),
            Select::make('department_id')->relationship('department', 'name')->searchable()->preload()->nullable(),
            TextInput::make('position')->required()->maxLength(255),
            Select::make('employment_type')->options(EmploymentType::class)->default(EmploymentType::FullTime)->required(),
            DatePicker::make('hire_date')->required()->default(now()),
            DatePicker::make('termination_date')->nullable(),
            TextInput::make('salary')
                ->numeric()
                ->minValue(0)
                ->default(0)
                ->visible(fn (): bool => (bool) auth()->user()?->can('payrollRecords.view'))
                ->helperText('Visible only to payroll-authorized users.'),
            Toggle::make('is_active')->default(true),
        ];
    }

    public static function getPages(): array
    {
        return ['index' => ManageEmployees::route('/')];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with('department:id,name');
    }
}
