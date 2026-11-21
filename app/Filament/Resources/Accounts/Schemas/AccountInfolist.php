<?php

namespace App\Filament\Resources\Accounts\Schemas;

use App\Support\DateFormats;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class AccountInfolist
{
    public static function configure(Schema $schema): Schema
    {
        $dateTimeFormat = DateFormats::dateTime();

        return $schema->components([
            Section::make('Account Details')->description('View account information.')->icon(Heroicon::OutlinedCalculator)->schema([
                Grid::make(['default' => 1, 'md' => 2])->schema([
                    TextEntry::make('code')->label('Code')->placeholder('N/A')->weight('bold'),
                    TextEntry::make('name')->label('Account Name')->placeholder('N/A'),
                    TextEntry::make('type')->label('Type')->badge()->placeholder('N/A'),
                    IconEntry::make('is_active')->label('Status')->boolean()->trueIcon(Heroicon::OutlinedCheckCircle)->falseIcon(Heroicon::OutlinedXCircle)->trueColor('success')->falseColor('danger'),
                    TextEntry::make('created_at')->label('Created At')->dateTime($dateTimeFormat)->placeholder('N/A')->icon(Heroicon::OutlinedCalendar),
                    TextEntry::make('updated_at')->label('Last Updated')->dateTime($dateTimeFormat)->placeholder('N/A')->icon(Heroicon::OutlinedClock),
                    TextEntry::make('createdBy.name')->label('Created By')->placeholder('-'),
                ]),
            ]),
        ]);
    }
}
