<?php

declare(strict_types=1);

namespace App\Filament\Resources\Hr\PayrollRecords;

use App\Enums\PayrollStatus;
use App\Filament\Resources\Concerns\AuthorizesWithPermissions;
use App\Filament\Resources\Hr\PayrollRecords\Pages\ManagePayrollRecords;
use App\Models\PayrollRecord;
use App\Services\Hr\PayrollService;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

class PayrollRecordResource extends Resource
{
    use AuthorizesWithPermissions;

    protected static ?string $model = PayrollRecord::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-wallet';

    protected static string|\UnitEnum|null $navigationGroup = 'Human Resources';

    protected static ?int $navigationSort = 5;

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('employee.full_name')->label('Employee')->searchable(),
                TextColumn::make('period_start')->date()->sortable(),
                TextColumn::make('period_end')->date()->sortable(),
                TextColumn::make('base_salary')->money('USD')->alignEnd(),
                TextColumn::make('allowances')->money('USD')->alignEnd(),
                TextColumn::make('deductions')->money('USD')->alignEnd(),
                TextColumn::make('tax_amount')->label('Tax')->money('USD')->alignEnd(),
                TextColumn::make('net_pay')->money('USD')->alignEnd()->weight('bold'),
                TextColumn::make('status')->badge()->sortable(),
                TextColumn::make('paid_at')->dateTime()->placeholder('-'),
            ])
            ->filters([SelectFilter::make('status')->options(PayrollStatus::class)])
            ->headerActions([
                Action::make('generate')
                    ->label('Generate Payroll')
                    ->icon('heroicon-o-calculator')
                    ->visible(fn (): bool => (bool) auth()->user()?->can('payrollRecords.create'))
                    ->schema([
                        DatePicker::make('period_start')->required()->default(now()->startOfMonth()),
                        DatePicker::make('period_end')->required()->default(now()->endOfMonth()),
                    ])
                    ->action(function (array $data): void {
                        $count = app(PayrollService::class)->generateForPeriod(
                            Carbon::parse($data['period_start']),
                            Carbon::parse($data['period_end']),
                        );
                        Notification::make()->title("{$count} payroll record(s) generated")->success()->send();
                    }),
            ])
            ->recordActions([
                EditAction::make()->schema([
                    TextInput::make('allowances')->numeric()->minValue(0)->default(0),
                    TextInput::make('deductions')->numeric()->minValue(0)->default(0),
                    TextInput::make('tax_amount')->label('Tax')->numeric()->minValue(0)->default(0),
                ]),
                Action::make('markPaid')
                    ->label('Mark Paid')
                    ->icon('heroicon-o-banknotes')
                    ->color('success')
                    ->visible(fn (PayrollRecord $record): bool => $record->status !== PayrollStatus::Paid && (bool) auth()->user()?->can('payrollRecords.update'))
                    ->requiresConfirmation()
                    ->action(function (PayrollRecord $record): void {
                        app(PayrollService::class)->markPaid($record);
                        Notification::make()->title('Payroll marked paid')->success()->send();
                    }),
            ])
            ->defaultSort('period_start', 'desc')
            ->paginated([10, 25, 50])
            ->striped();
    }

    public static function getPages(): array
    {
        return ['index' => ManagePayrollRecords::route('/')];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with('employee:id,first_name,last_name');
    }
}
