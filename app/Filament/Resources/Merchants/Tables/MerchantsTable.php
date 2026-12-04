<?php

namespace App\Filament\Resources\Merchants\Tables;

use Filament\Tables;
use Filament\Tables\Table;

class MerchantsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Merchant Name')
                    ->searchable(),

                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),

                Tables\Columns\IconColumn::make('is_platform_merchant')
                    ->label('Type')
                    ->boolean()
                    ->trueIcon('heroicon-s-building')
                    ->falseIcon('heroicon-s-building')

                    ->tooltip('Platform merchant'),

                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Active'),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('Created By')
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
                    ->url(fn ($record) => route('filament.merchant.resources.merchant.pages.view', ['record' => $record])),

                Tables\Actions\Action::make('edit')
                    ->label('Edit')
                    ->url(fn ($record) => route('filament.merchant.resources.merchant.pages.edit', ['record' => $record])),

                Tables\Actions\Action::make('delete')
                    ->label('Delete')
                    ->action(fn ($record) => $record->delete())
                    ->requiresConfirmation(),
            ])
            ->bulkActions([]);
    }
}
