<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Enums\Permission;
use App\Enums\ReportFormat;
use App\Enums\ReportType;
use App\Models\LegalEntity;
use App\Models\Merchant;
use App\Models\Supplier;
use App\Models\Warehouse;
use App\Services\Reporting\ReportDataset;
use App\Services\Reporting\ReportExportService;
use App\Services\Reporting\ReportService;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;

/**
 * @property-read Schema $form
 */
class Reports extends Page
{
    protected static ?string $title = 'Reports & Analytics';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?int $navigationSort = 1;

    protected static string|\UnitEnum|null $navigationGroup = 'Reports';

    protected string $view = 'filament.pages.reports';

    /** @var array<string, mixed> */
    public ?array $data = [];

    /** @var array<string, mixed>|null */
    public ?array $result = null;

    public ?string $reportLabel = null;

    public function mount(): void
    {
        $this->form->fill([
            'report_type' => ReportType::Sales->value,
            'date_from' => Carbon::now()->startOfMonth()->toDateString(),
            'date_to' => Carbon::now()->toDateString(),
        ]);
    }

    public static function canAccess(): bool
    {
        return Gate::any([
            Permission::ReportsView->value,
            Permission::ReportsFinancialView->value,
            Permission::ReportsTaxView->value,
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('report_type')
                    ->label('Report')
                    ->options(fn (): array => collect(ReportType::cases())
                        ->filter(fn (ReportType $type): bool => Gate::allows($type->permission()->value))
                        ->mapWithKeys(fn (ReportType $type): array => [$type->value => $type->getLabel()])
                        ->all())
                    ->required(),
                DatePicker::make('date_from')->label('From')->required(),
                DatePicker::make('date_to')->label('To')->required(),
                Select::make('merchant_id')
                    ->label('Seller')
                    ->options(fn (): array => Merchant::query()->orderBy('name')->limit(200)->pluck('name', 'id')->all())
                    ->searchable()
                    ->visible(fn (): bool => (bool) auth()->user()?->hasAnyRole(['super_admin', 'admin', 'staff']))
                    ->nullable(),
                Select::make('warehouse_id')
                    ->label('Warehouse')
                    ->options(fn (): array => Warehouse::query()->orderBy('name')->pluck('name', 'id')->all())
                    ->searchable()
                    ->nullable(),
                Select::make('supplier_id')
                    ->label('Supplier')
                    ->options(fn (): array => Supplier::query()->orderBy('name')->pluck('name', 'id')->all())
                    ->searchable()
                    ->nullable(),
                Select::make('legal_entity_id')
                    ->label('Legal Entity')
                    ->options(fn (): array => LegalEntity::query()->orderBy('name')->pluck('name', 'id')->all())
                    ->searchable()
                    ->nullable(),
            ])
            ->columns(['default' => 1, 'md' => 3])
            ->statePath('data');
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('run')
                ->label('Run Report')
                ->icon(Heroicon::OutlinedPlay)
                ->action('run'),
            Action::make('csv')
                ->label('Export CSV')
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->visible(fn (): bool => auth()->user()?->can(Permission::ReportsExport->value))
                ->action(fn () => $this->queueExport(ReportFormat::Csv)),
            Action::make('excel')
                ->label('Export Excel')
                ->icon(Heroicon::OutlinedTableCells)
                ->visible(fn (): bool => auth()->user()?->can(Permission::ReportsExport->value))
                ->action(fn () => $this->queueExport(ReportFormat::Excel)),
            Action::make('pdf')
                ->label('Export PDF')
                ->icon(Heroicon::OutlinedDocumentArrowDown)
                ->visible(fn (): bool => auth()->user()?->can(Permission::ReportsExport->value))
                ->action(fn () => $this->queueExport(ReportFormat::Pdf)),
        ];
    }

    public function run(): void
    {
        $data = $this->form->getState();
        $type = ReportType::from($data['report_type']);

        abort_unless(Gate::allows($type->permission()->value), 403);

        $dataset = app(ReportService::class)->build($type, $data);

        $this->present($dataset, $type);
    }

    private function queueExport(ReportFormat $format): void
    {
        $data = $this->form->getState();
        $type = ReportType::from($data['report_type']);

        app(ReportExportService::class)->queue($type, $format, $data, auth()->user());

        Notification::make()
            ->title('Report export queued')
            ->body('Track progress in Report Exports.')
            ->success()
            ->send();
    }

    private function present(ReportDataset $dataset, ReportType $type): void
    {
        $this->result = $dataset->toArray();
        $this->reportLabel = $type->getLabel();
    }
}
