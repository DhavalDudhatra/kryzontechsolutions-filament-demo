<?php

namespace App\Filament\Resources\ActivityLogs\Schemas;

use App\Support\DateFormats;
use Filament\Infolists\Components\KeyValueEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ActivityLogInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Activity Details')
                ->icon(Heroicon::OutlinedClock)
                ->schema([
                    Grid::make(['default' => 1, 'md' => 2])
                        ->schema([
                            TextEntry::make('description')->placeholder('-'),
                            TextEntry::make('event')->badge()->placeholder('-'),
                            TextEntry::make('causer.name')->label('Causer')->placeholder('System'),
                            TextEntry::make('log_name')->label('Log name')->placeholder('default'),
                            TextEntry::make('created_at')->dateTime(DateFormats::dateTime())->placeholder('-'),
                        ])->columnSpanFull(),
                ])->columnSpanFull(),
            Section::make('Changed Fields')
                ->description('Before / after values for this activity.')
                ->schema([
                    KeyValueEntry::make('attribute_changes')
                        ->label('Changed fields')
                        ->state(fn ($record) => $record->attribute_changes?->toArray() ?? [])
                        ->keyLabel('Field')
                        ->valueLabel('Value')
                        ->placeholder('No changed fields'),
                ])->columnSpanFull(),
        ]);
    }
}
