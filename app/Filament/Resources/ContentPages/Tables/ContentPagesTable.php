<?php

namespace App\Filament\Resources\ContentPages\Tables;

use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ContentPagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->weight('medium'),

                TextColumn::make('slug')
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('sections')
                    ->label('Sections')
                    ->formatStateUsing(fn (mixed $state): int => is_array($state) ? count($state) : 0)
                    ->alignCenter(),

                ToggleColumn::make('is_published')
                    ->label('Published')
                    ->sortable(),

                TextColumn::make('updated_at')
                    ->since()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('is_published')
                    ->label('Status')
                    ->options([
                        1 => 'Published',
                        0 => 'Draft',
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
                Action::make('createContentPage')
                    ->label('Add page')
                    ->icon(Heroicon::OutlinedPlus)
                    ->url(route('filament.resources.content-pages.create'))
                    ->color('primary'),
            ])
            ->paginated([10, 25, 50, 100])
            ->striped()
            ->defaultSort('title')
            ->persistFiltersInSession()
            ->persistSearchInSession()
            ->persistColumnsInSession()
            ->emptyStateIcon(Heroicon::OutlinedDocumentText)
            ->emptyStateHeading('No content pages yet')
            ->emptyStateDescription('Create the About, policy, and support pages shown on the storefront.');
    }
}
