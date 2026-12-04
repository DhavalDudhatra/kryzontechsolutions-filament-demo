<?php

namespace App\Filament\Resources\Brands\Tables;

use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class BrandsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Brand')
                    ->sortable()
                    ->searchable()
                    ->weight('medium'),

                TextColumn::make('color')
                    ->label('Color')
                    ->badge()
                    ->color(fn (string $state): string => $state ?? '#3B82F6'),

                TextColumn::make('is_active')
                    ->label('Status')
                    ->badge()
                    ->color(fn (bool $state): string => $state ? 'success' : 'danger'),

                TextColumn::make('createdBy.name')
                    ->label('Created By')
                    ->placeholder('-')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('created_at')
                    ->dateTime('M d, Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('is_active')
                    ->label('Status')
                    ->options([
                        1 => 'Active',
                        0 => 'Inactive',
                    ])
                    ->pretainValue()
                    ->prepend('Select status...'),

                Filter::make('created_at')
                    ->schema([
                        DatePicker::make('created_from')
                            ->label('Created From'),

                        DatePicker::make('created_until')
                            ->label('Created Until')
                            ->afterOrEqual('created_from'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                filled($data['created_from'] ?? null),
                                fn (Builder $query): Builder => $query->whereDate(
                                    'created_at',
                                    '>=',
                                    $data['created_from'],
                                ),
                            )
                            ->when(
                                filled($data['created_until'] ?? null),
                                fn (Builder $query): Builder => $query->whereDate(
                                    'created_at',
                                    '<=',
                                    $data['created_until'],
                                ),
                            );
                    }),
            ])
            ->recordActions([
                ViewAction::make()
                    ->iconButton()
                    ->tooltip('View'),

                EditAction::make()
                    ->iconButton()
                    ->tooltip('Edit'),
                DeleteAction::make()
                    ->iconButton()
                    ->tooltip('Delete'),

                RestoreAction::make()
                    ->iconButton()
                    ->tooltip('Restore'),

                ForceDeleteAction::make()
                    ->iconButton()
                    ->tooltip('Permanently delete'),
            ])
            ->recordActionsColumnLabel('Actions')
            ->toolbarActions([
                Action::make('createBrand')
                    ->label('Create Brand')
                    ->icon(Heroicon::OutlinedPlus)
                    ->url(route('filament.resources.brands.create'))
                    ->color('primary'),
            ])
            ->paginated([5, 10, 25, 50, 100])
            ->striped()
            ->defaultSort('created_at', 'desc')
            ->persistFiltersInSession()
            ->persistSearchInSession()
            ->persistColumnsInSession()
            ->emptyStateIcon(Heroicon::OutlinedTag)
            ->emptyStateHeading('No brands yet')
            ->emptyStateDescription('Create a brand to get started.');
    }
}
