<?php

declare(strict_types=1);

namespace App\Filament\Resources\Reports\ReportExports;

use App\Enums\ReportType;
use App\Filament\Resources\Concerns\AuthorizesWithPermissions;
use App\Filament\Resources\Reports\ReportExports\Pages\ManageReportExports;
use App\Models\ReportExport;
use App\Services\Reporting\ReportExportService;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;

class ReportExportResource extends Resource
{
    use AuthorizesWithPermissions;

    protected static ?string $model = ReportExport::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-arrow-down';

    protected static string|\UnitEnum|null $navigationGroup = 'Reports';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'report_type';

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('report_type')->badge()->sortable(),
                TextColumn::make('format')->badge(),
                TextColumn::make('status')->badge()->color(fn (string $state): string => match ($state) {
                    'completed' => 'success',
                    'failed' => 'danger',
                    'processing' => 'info',
                    default => 'warning',
                }),
                TextColumn::make('generated_rows')->label('Rows')->numeric(),
                TextColumn::make('file_size')->label('Size')->formatStateUsing(fn (int $state): string => $state > 0 ? number_format($state / 1024, 1).' KB' : '-'),
                TextColumn::make('user.name')->label('Requested By')->placeholder('System'),
                TextColumn::make('created_at')->dateTime()->sortable(),
                TextColumn::make('generated_at')->dateTime()->placeholder('-')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('error_message')->limit(40)->placeholder('-')->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('report_type')->options(ReportType::class),
                SelectFilter::make('status')->options([
                    'pending' => 'Pending',
                    'processing' => 'Processing',
                    'completed' => 'Completed',
                    'failed' => 'Failed',
                ]),
            ])
            ->recordActions([
                Action::make('download')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->visible(fn (ReportExport $record): bool => $record->isCompleted()
                        && filled($record->file_path)
                        && Storage::disk('local')->exists($record->file_path)
                        && auth()->user()?->can(Permission::ReportsExport->value)
                        && auth()->user()?->can($record->report_type->permission()->value))
                    ->action(function (ReportExport $record) {
                        abort_unless(auth()->user()?->can(Permission::ReportsExport->value), 403);
                        abort_unless(auth()->user()?->can($record->report_type->permission()->value), 403);

                        return Storage::disk('local')->download($record->file_path);
                    }),
                Action::make('retry')
                    ->icon('heroicon-o-arrow-path')
                    ->visible(fn (ReportExport $record): bool => $record->status === ReportExport::STATUS_FAILED
                        && auth()->user()?->can('reportExports.create')
                        && auth()->user()?->can($record->report_type->permission()->value))
                    ->requiresConfirmation()
                    ->action(function (ReportExport $record): void {
                        app(ReportExportService::class)->queue(
                            $record->report_type,
                            $record->format,
                            $record->filters ?? [],
                            auth()->user(),
                        );
                        Notification::make()->title('Report export requeued')->success()->send();
                    }),
                DeleteAction::make()->after(fn (ReportExport $record) => app(ReportExportService::class)->deleteFile($record)),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])])
            ->defaultSort('created_at', 'desc')
            ->paginated([10, 25, 50])
            ->striped();
    }

    public static function getPages(): array
    {
        return ['index' => ManageReportExports::route('/')];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->visibleTo(auth()->user())->with('user:id,name');
    }
}
