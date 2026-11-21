<?php

namespace App\Filament\Resources\PurchaseOrders\Schemas;

use App\Support\DateFormats;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class PurchaseOrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        $dateTimeFormat = DateFormats::dateTime();

        return $schema->components([
            Section::make('Order Details')->description('View purchase order information.')->icon(Heroicon::OutlinedClipboardDocumentList)->schema([
                Grid::make(['default' => 1, 'md' => 2])->schema([
                    TextEntry::make('order_number')->label('Order No.')->placeholder('N/A')->weight('bold'),
                    TextEntry::make('supplier.name')->label('Supplier')->placeholder('N/A'),
                    TextEntry::make('status')->label('Status')->badge()->placeholder('N/A'),
                    TextEntry::make('total_amount')->label('Total')->money('INR')->placeholder('N/A'),
                    TextEntry::make('expected_at')->label('Expected At')->date()->placeholder('N/A'),
                    TextEntry::make('created_at')->label('Created At')->dateTime($dateTimeFormat)->placeholder('N/A')->icon(Heroicon::OutlinedCalendar),
                ]),
            ]),
            Section::make('Items')->schema([
                RepeatableEntry::make('items')->schema([
                    TextEntry::make('product.name')->label('Product'),
                    TextEntry::make('quantity')->label('Qty'),
                    TextEntry::make('unit_price')->label('Unit Price')->money('INR'),
                    TextEntry::make('line_total')->label('Line Total')->money('INR'),
                ])->columns(4),
            ]),
        ]);
    }
}
