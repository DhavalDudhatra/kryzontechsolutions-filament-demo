<?php

namespace App\Filament\Resources\Faqs\Tables;

use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class FaqsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('category')
                    ->badge()
                    ->sortable()
                    ->searchable(),

                TextColumn::make('question')
                    ->searchable()
                    ->sortable()
                    ->wrap()
                    ->weight('medium'),

                TextColumn::make('sort_order')
                    ->label('Order')
                    ->sortable(),

                ToggleColumn::make('is_active')
                    ->label('Active')
                    ->sortable(),

                TextColumn::make('updated_at')
                    ->since()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('is_active')
                    ->label('Status')
                    ->options([
                        1 => 'Active',
                        0 => 'Inactive',
                    ]),
            ])
            ->recordActions([
                EditAction::make()
                    ->iconButton()
                    ->tooltip('Edit'),

                DeleteAction::make()
                    ->iconButton()
                    ->tooltip('Delete'),
            ])
            ->recordActionsColumnLabel('Actions')
            ->toolbarActions([
                Action::make('createFaq')
                    ->label('Add FAQ')
                    ->icon(Heroicon::OutlinedPlus)
                    ->url(route('filament.resources.faqs.create'))
                    ->color('primary'),
            ])
            ->paginated([10, 25, 50, 100])
            ->striped()
            ->defaultSort('sort_order')
            ->persistFiltersInSession()
            ->persistSearchInSession()
            ->persistColumnsInSession()
            ->emptyStateIcon(Heroicon::OutlinedQuestionMarkCircle)
            ->emptyStateHeading('No FAQs yet')
            ->emptyStateDescription('Add a question to help customers find answers.');
    }
}
