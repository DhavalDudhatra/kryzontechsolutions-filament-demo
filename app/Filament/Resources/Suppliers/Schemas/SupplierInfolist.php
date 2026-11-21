<?php

namespace App\Filament\Resources\Suppliers\Schemas;

use App\Support\DateFormats;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class SupplierInfolist
{
    public static function configure(Schema $schema): Schema
    {
        $dateTimeFormat = DateFormats::dateTime();

        return $schema->components([
            Section::make('Supplier Details')->description('View supplier information and status.')->icon(Heroicon::OutlinedTruck)->schema([
                Grid::make(['default' => 1, 'md' => 2])->schema([
                    TextEntry::make('name')->label('Supplier Name')->placeholder('N/A')->weight('bold'),
                    TextEntry::make('contact_person')->label('Contact Person')->placeholder('N/A'),
                    TextEntry::make('email')->label('Email')->placeholder('N/A'),
                    TextEntry::make('phone')->label('Phone')->placeholder('N/A'),
                    IconEntry::make('is_active')->label('Status')->boolean()->trueIcon(Heroicon::OutlinedCheckCircle)->falseIcon(Heroicon::OutlinedXCircle)->trueColor('success')->falseColor('danger'),
                    TextEntry::make('address')->label('Address')->placeholder('N/A')->columnSpanFull(),
                    TextEntry::make('created_at')->label('Created At')->dateTime($dateTimeFormat)->placeholder('N/A')->icon(Heroicon::OutlinedCalendar),
                    TextEntry::make('updated_at')->label('Last Updated')->dateTime($dateTimeFormat)->placeholder('N/A')->icon(Heroicon::OutlinedClock),
                    TextEntry::make('createdBy.name')->label('Created By')->placeholder('-'),
                ]),
            ]),
        ]);
    }
}
