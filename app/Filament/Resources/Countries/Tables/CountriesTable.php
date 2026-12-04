<?php

namespace App\Filament\Resources\Countries\Tables;

use Filament\Tables;
use Filament\Tables\Table;

class CountriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Country Name')
                    ->searchable(),

                Tables\Columns\TextColumn::make('code')
                    ->label('Code')
                    ->searchable(),

                Tables\Columns\TextColumn::make('currency')
                    ->label('Currency'),

                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Active'),

                Tables\Columns\TextColumn::make('market.name')
                    ->label('Market')
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime(),

                Tables\Columns\ActionColumn::make()
                    ->viewable()
                    ->editable()
                    ->deletable(),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\Action::make('view')
                    ->label('View')
                    ->url(fn ($record) => route('filament.country.resources.country.pages.view', ['record' => $record])),

                Tables\Actions\Action::make('edit')
                    ->label('Edit')
                    ->url(fn ($record) => route('filament.country.resources.country.pages.edit', ['record' => $record])),

                Tables\Actions\Action::make('delete')
                    ->label('Delete')
                    ->action(fn ($record) => $record->delete())
                    ->requiresConfirmation(),
            ])
            ->bulkActions([]);
    }
}
