<?php

declare(strict_types=1);

namespace App\Filament\Resources\Hr\Attendances;

use App\Enums\AttendanceStatus;
use App\Filament\Resources\Concerns\AuthorizesWithPermissions;
use App\Filament\Resources\Hr\Attendances\Pages\ManageAttendances;
use App\Models\Attendance;
use App\Models\Employee;
use App\Services\Hr\AttendanceService;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AttendanceResource extends Resource
{
    use AuthorizesWithPermissions;

    protected static ?string $model = Attendance::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-calendar-days';

    protected static string|\UnitEnum|null $navigationGroup = 'Human Resources';

    protected static ?int $navigationSort = 3;

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('employee.employee_number')->label('Employee #')->searchable()->sortable(),
                TextColumn::make('employee.full_name')->label('Employee')->searchable(),
                TextColumn::make('date')->date()->sortable(),
                TextColumn::make('status')->badge()->sortable(),
                TextColumn::make('check_in')->label('In')->placeholder('-'),
                TextColumn::make('check_out')->label('Out')->placeholder('-'),
                TextColumn::make('worked_minutes')->label('Minutes')->numeric()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->options(AttendanceStatus::class),
                SelectFilter::make('employee_id')->relationship('employee', 'first_name')->label('Employee'),
            ])
            ->headerActions([
                CreateAction::make()
                    ->schema(self::formSchema())
                    ->using(fn (array $data) => app(AttendanceService::class)->record(
                        Employee::query()->findOrFail($data['employee_id']),
                        $data,
                    ))
                    ->createAnother(false),
            ])
            ->recordActions([EditAction::make()->schema(self::formSchema()), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])])
            ->defaultSort('date', 'desc')
            ->paginated([10, 25, 50])
            ->striped();
    }

    /** @return array<int, mixed> */
    private static function formSchema(): array
    {
        return [
            Select::make('employee_id')->label('Employee')->relationship('employee', 'first_name')->searchable()->preload()->required(),
            DatePicker::make('date')->required()->default(now()),
            Select::make('status')->options(AttendanceStatus::class)->default(AttendanceStatus::Present)->required(),
            TimePicker::make('check_in')->seconds(false),
            TimePicker::make('check_out')->seconds(false),
            TextInput::make('worked_minutes')->numeric()->minValue(0)->default(0),
            Textarea::make('notes')->rows(2)->columnSpanFull(),
        ];
    }

    public static function getPages(): array
    {
        return ['index' => ManageAttendances::route('/')];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with('employee:id,employee_number,first_name,last_name');
    }
}
