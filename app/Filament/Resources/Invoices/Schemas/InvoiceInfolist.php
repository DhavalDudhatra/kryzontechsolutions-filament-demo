<?php

namespace App\Filament\Resources\Invoices\Schemas;

use App\Support\DateFormats;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class InvoiceInfolist
{
    public static function configure(Schema $schema): Schema
    {
        $dateTimeFormat = DateFormats::dateTime();

        return $schema->components([
            Section::make('Invoice Details')->description('View invoice information.')->icon(Heroicon::OutlinedDocumentText)->schema([
                Grid::make(['default' => 1, 'md' => 2])->schema([
                    TextEntry::make('invoice_number')->label('Invoice No.')->placeholder('N/A')->weight('bold'),
                    TextEntry::make('order.order_number')->label('Order No.')->placeholder('N/A'),
                    TextEntry::make('customer.name')->label('Customer')->placeholder('-'),
                    TextEntry::make('status')->label('Status')->badge()->placeholder('N/A'),
                    TextEntry::make('total_amount')->label('Total')->money('INR')->placeholder('N/A'),
                    TextEntry::make('paid_amount')->label('Paid')->money('INR')->placeholder('N/A'),
                    TextEntry::make('balance_due')->label('Balance Due')->money('INR')->placeholder('N/A'),
                    TextEntry::make('created_at')->label('Created At')->dateTime($dateTimeFormat)->placeholder('N/A')->icon(Heroicon::OutlinedCalendar),
                ]),
            ]),
            Section::make('Items')->schema([
                RepeatableEntry::make('items')->schema([
                    TextEntry::make('product_name')->label('Product'),
                    TextEntry::make('quantity')->label('Qty'),
                    TextEntry::make('unit_price')->label('Unit Price')->money('INR'),
                    TextEntry::make('line_total')->label('Line Total')->money('INR'),
                ])->columns(4),
            ]),
            Section::make('Payments')->schema([
                RepeatableEntry::make('payments')->schema([
                    TextEntry::make('amount')->label('Amount')->money('INR'),
                    TextEntry::make('method')->label('Method'),
                    TextEntry::make('created_at')->label('Paid At')->dateTime($dateTimeFormat),
                ])->columns(3),
            ]),
        ]);
    }
}
