<?php

namespace App\Filament\Resources\StockMovements\Schemas;

use App\Support\DateFormats;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class StockMovementInfolist
{
    public static function configure(Schema $schema): Schema
    {
        $dateTimeFormat = DateFormats::dateTime();

        return $schema->components([
            Section::make('Movement Details')->description('Immutable ledger entry.')->icon(Heroicon::OutlinedArrowsRightLeft)->schema([
                Grid::make(['default' => 1, 'md' => 2])->schema([
                    TextEntry::make('product.name')->label('Product')->placeholder('N/A')->weight('bold'),
                    TextEntry::make('warehouse.name')->label('Warehouse')->placeholder('N/A'),
                    TextEntry::make('type')->label('Type')->badge(),
                    TextEntry::make('quantity')->label('Quantity')->placeholder('N/A'),
                    TextEntry::make('reference_type')->label('Reference')->placeholder('-'),
                    TextEntry::make('notes')->label('Notes')->placeholder('-')->columnSpanFull(),
                    TextEntry::make('created_at')->label('Created At')->dateTime($dateTimeFormat)->placeholder('N/A')->icon(Heroicon::OutlinedCalendar),
                    TextEntry::make('createdBy.name')->label('Created By')->placeholder('-'),
                ]),
            ]),
        ]);
    }
}
