<?php

namespace App\Filament\Resources\LegalEntities\Tables;

use Filament\Tables;
use Filament\Tables\Table;

class LegalEntitiesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Legal Entity Name')
                    ->searchable(),

                Components\TextInput::make('registration_number')
                    ->label('Registration Number')
                    ->searchable(),

                Components\TextInput::make('legal_form')
                    ->label('Legal Form'),

                Components\TextInput::make('address')
                    ->label('Address')
                    ->limit(3),

                Components\TextInput::make('city')
                    ->label('City')
                    ->limit(2),

                Components\TextInput::make('country')
                    ->label('Country')
                    ->limit(2),

                Components\Toggle::make('is_active')
                    ->label('Active'),

                Components\TextColumn::make('merchant.name')
                    ->label('Merchant')
                    ->sortable(),

                Components\TextColumn::make('created_at')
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
                    ->url(fn ($record) => route('filament.legal-entity.resources.legal-entity.pages.view', ['record' => $record])),

                Tables\Actions\Action::make('edit')
                    ->label('Edit')
                    ->url(fn ($record) => route('filament.legal-entity.resources.legal-entity.pages.edit', ['record' => $record])),

                Tables\Actions\Action::make('delete')
                    ->label('Delete')
                    ->action(fn ($record) => $record->delete())
                    ->requiresConfirmation(),
            ])
            ->bulkActions([]);
    }
}
