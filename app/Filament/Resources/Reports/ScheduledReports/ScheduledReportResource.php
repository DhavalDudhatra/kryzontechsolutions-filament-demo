<?php

declare(strict_types=1);

namespace App\Filament\Resources\Reports\ScheduledReports;

use App\Enums\ReportFormat;
use App\Enums\ReportType;
use App\Filament\Resources\Concerns\AuthorizesWithPermissions;
use App\Filament\Resources\Reports\ScheduledReports\Pages\ManageScheduledReports;
use App\Models\ScheduledReport;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ScheduledReportResource extends Resource
{
    use AuthorizesWithPermissions;

    protected static ?string $model = ScheduledReport::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-clock';

    protected static string|\UnitEnum|null $navigationGroup = 'Reports';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'name';

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('report_type')->badge()->label('Report'),
                TextColumn::make('format')->badge(),
                TextColumn::make('frequency')->badge(),
                TextColumn::make('recipients')->label('Recipients')->formatStateUsing(fn ($state): string => is_array($state) ? (string) count($state) : '0')->badge(),
                TextColumn::make('is_active')->badge()->formatStateUsing(fn (bool $state): string => $state ? 'Active' : 'Paused')->color(fn (bool $state): string => $state ? 'success' : 'gray'),
                TextColumn::make('last_run_at')->dateTime()->placeholder('Never'),
                TextColumn::make('next_run_at')->dateTime()->placeholder('Due'),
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
            Select::make('report_type')->options(ReportType::class)->required(),
            Select::make('format')->options(ReportFormat::class)->default(ReportFormat::Csv)->required(),
            Select::make('frequency')->options([
                ScheduledReport::FREQUENCY_DAILY => 'Daily',
                ScheduledReport::FREQUENCY_WEEKLY => 'Weekly',
                ScheduledReport::FREQUENCY_MONTHLY => 'Monthly',
            ])->default(ScheduledReport::FREQUENCY_DAILY)->required(),
            TagsInput::make('recipients')->label('Email Recipients')->placeholder('name@example.com')->nestedRecursiveRules(['email'])->required(),
            DateTimePicker::make('next_run_at')->label('Next Run')->default(now()),
            KeyValue::make('filters')->label('Fixed Filters')->helperText('Optional date_from/date_to. Empty dates use the previous period.')->columnSpanFull(),
            Toggle::make('is_active')->default(true),
        ];
    }

    public static function getPages(): array
    {
        return ['index' => ManageScheduledReports::route('/')];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->visibleTo(auth()->user());
    }
}
