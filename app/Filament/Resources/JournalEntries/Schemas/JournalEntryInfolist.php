<?php

namespace App\Filament\Resources\JournalEntries\Schemas;

use App\Support\DateFormats;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class JournalEntryInfolist
{
    public static function configure(Schema $schema): Schema
    {
        $dateTimeFormat = DateFormats::dateTime();

        return $schema->components([
            Section::make('Entry Details')->description('Balanced journal entry.')->icon(Heroicon::OutlinedBookOpen)->schema([
                Grid::make(['default' => 1, 'md' => 2])->schema([
                    TextEntry::make('entry_number')->label('Entry No.')->placeholder('N/A')->weight('bold'),
                    TextEntry::make('description')->label('Description')->placeholder('N/A'),
                    TextEntry::make('created_at')->label('Posted At')->dateTime($dateTimeFormat)->placeholder('N/A')->icon(Heroicon::OutlinedCalendar),
                    TextEntry::make('createdBy.name')->label('Posted By')->placeholder('-'),
                ]),
            ]),
            Section::make('Lines')->schema([
                RepeatableEntry::make('lines')->schema([
                    TextEntry::make('account.code')->label('Account'),
                    TextEntry::make('account.name')->label('Name'),
                    TextEntry::make('debit')->label('Debit')->money('INR'),
                    TextEntry::make('credit')->label('Credit')->money('INR'),
                ])->columns(4),
            ]),
        ]);
    }
}
