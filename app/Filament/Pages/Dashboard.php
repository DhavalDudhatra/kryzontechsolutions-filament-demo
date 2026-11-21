<?php

namespace App\Filament\Pages;

use App\Filament\Resources\Orders\OrderResource;
use App\Filament\Resources\Products\ProductResource;
use App\Filament\Resources\Products\Widgets\ProductsChart;
use App\Filament\Widgets\ProductsStatusPieChart;
use App\Filament\Widgets\RecentActivity;
use App\Filament\Widgets\StatsOverview;
use App\Support\DateFormats;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Pages\Dashboard\Concerns\HasFiltersForm;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Enums\IconSize;
use Filament\Support\Enums\Size;
use Filament\Support\Enums\VerticalAlignment;
use Filament\Support\Icons\Heroicon;

class Dashboard extends BaseDashboard
{
    use HasFiltersForm;

    protected static ?string $title = 'Dashboard';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHome;

    protected ?string $subheading = "Welcome back! Here's what's happening in your shop today. Use the filters below to look at a different time period.";

    public function mount(): void
    {
        $this->filters = null;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('viewStore')
                ->label('View Store')
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->outlined()
                ->color('gray')
                ->url(url('/')),
            Action::make('addProduct')
                ->label('Add Product')
                ->icon(Heroicon::OutlinedPlus)
                ->color('primary')
                ->url(ProductResource::getUrl('create')),
            Action::make('viewOrders')
                ->label('View Orders')
                ->icon(Heroicon::OutlinedShoppingBag)
                ->outlined()
                ->url(OrderResource::getUrl()),
        ];
    }

    public function filtersForm(Schema $schema): Schema
    {
        $dateTimeFormat = DateFormats::date();

        return $schema->components([
            Section::make('Activity Filters')
                ->description('Show activity for a specific period. Leave both dates empty to see this year so far.')
                ->icon(Heroicon::OutlinedFunnel)
                ->iconSize(IconSize::Medium)
                ->compact()
                ->columnSpanFull()
                ->columns(3)
                ->schema([
                    DatePicker::make('startDate')
                        ->label('From')
                        ->suffixIcon(Heroicon::OutlinedCalendarDays)
                        ->placeholder('Start date')
                        ->helperText('First day of the period (optional)')
                        ->native(false)
                        ->displayFormat($dateTimeFormat)
                        ->maxDate(fn (Get $get) => $get('endDate') ?: now()),

                    DatePicker::make('endDate')
                        ->label('To')
                        ->suffixIcon(Heroicon::OutlinedCalendarDays)
                        ->placeholder('End date')
                        ->helperText('Last day of the period (optional)')
                        ->native(false)
                        ->displayFormat($dateTimeFormat)
                        ->minDate(fn (Get $get) => $get('startDate'))
                        ->maxDate(now()),

                    Actions::make([
                        Action::make('search')
                            ->label('Show Results')
                            ->icon(Heroicon::OutlinedMagnifyingGlass)
                            ->size(Size::Small)
                            ->action(fn (Dashboard $livewire) => $livewire->applyFilters()),

                        Action::make('clearFilters')
                            ->label('Reset')
                            ->icon(Heroicon::OutlinedXMark)
                            ->color('gray')
                            ->outlined()
                            ->size(Size::Small)
                            ->action(fn (Dashboard $livewire) => $livewire->clearFilters()),
                    ])
                        ->verticalAlignment(VerticalAlignment::End),
                ]),
        ]);
    }

    public function applyFilters(): void
    {
        $this->filters = array_filter($this->getFiltersForm()->getState(), 'filled');

        session()->put($this->getFiltersSessionKey(), $this->filters);
    }

    public function clearFilters(): void
    {
        $this->filters = [];
        $this->getFiltersForm()->fill([]);

        session()->forget($this->getFiltersSessionKey());
    }

    public function getWidgets(): array
    {
        return [
            StatsOverview::class,
            ProductsChart::class,
            ProductsStatusPieChart::class,
            RecentActivity::class,
        ];
    }

    public function getColumns(): int|array
    {
        return 2;
    }
}
