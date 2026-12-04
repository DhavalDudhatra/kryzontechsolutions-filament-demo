<?php

declare(strict_types=1);

namespace App\Filament\Resources\Hr\LeaveRequests;

use App\Enums\LeaveRequestStatus;
use App\Filament\Resources\Concerns\AuthorizesWithPermissions;
use App\Filament\Resources\Hr\LeaveRequests\Pages\ManageLeaveRequests;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Services\Hr\LeaveRequestService;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class LeaveRequestResource extends Resource
{
    use AuthorizesWithPermissions;

    protected static ?string $model = LeaveRequest::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-paper-airplane';

    protected static string|\UnitEnum|null $navigationGroup = 'Human Resources';

    protected static ?int $navigationSort = 4;

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('employee.full_name')->label('Employee')->searchable(),
                TextColumn::make('type')->badge(),
                TextColumn::make('start_date')->date()->sortable(),
                TextColumn::make('end_date')->date()->sortable(),
                TextColumn::make('days')->numeric(),
                TextColumn::make('status')->badge()->sortable(),
                TextColumn::make('approvedBy.name')->label('Decided By')->placeholder('-'),
            ])
            ->filters([
                SelectFilter::make('status')->options(LeaveRequestStatus::class),
                SelectFilter::make('employee_id')->relationship('employee', 'first_name')->label('Employee'),
            ])
            ->headerActions([
                CreateAction::make()
                    ->schema([
                        Select::make('employee_id')->label('Employee')->relationship('employee', 'first_name')->searchable()->preload()->required(),
                        Select::make('type')->options(['annual' => 'Annual', 'sick' => 'Sick', 'unpaid' => 'Unpaid', 'other' => 'Other'])->required(),
                        DatePicker::make('start_date')->required(),
                        DatePicker::make('end_date')->required(),
                        TextInput::make('days')->numeric()->minValue(0.5)->step(0.5),
                        Textarea::make('reason')->rows(3)->columnSpanFull(),
                    ])
                    ->using(fn (array $data) => app(LeaveRequestService::class)->submit(
                        Employee::query()->findOrFail($data['employee_id']),
                        $data,
                    ))
                    ->createAnother(false),
            ])
            ->recordActions([
                Action::make('approve')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->visible(fn (LeaveRequest $record): bool => $record->status === LeaveRequestStatus::Pending && (bool) auth()->user()?->can('leaveRequests.update'))
                    ->requiresConfirmation()
                    ->action(function (LeaveRequest $record): void {
                        app(LeaveRequestService::class)->approve($record);
                        Notification::make()->title('Leave request approved')->success()->send();
                    }),
                Action::make('reject')
                    ->icon('heroicon-o-x-mark')
                    ->color('danger')
                    ->visible(fn (LeaveRequest $record): bool => $record->status === LeaveRequestStatus::Pending && (bool) auth()->user()?->can('leaveRequests.update'))
                    ->requiresConfirmation()
                    ->action(function (LeaveRequest $record): void {
                        app(LeaveRequestService::class)->reject($record);
                        Notification::make()->title('Leave request rejected')->success()->send();
                    }),
                DeleteAction::make(),
            ])
            ->defaultSort('start_date', 'desc')
            ->paginated([10, 25, 50])
            ->striped();
    }

    public static function getPages(): array
    {
        return ['index' => ManageLeaveRequests::route('/')];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['employee:id,first_name,last_name', 'approvedBy:id,name']);
    }
}
