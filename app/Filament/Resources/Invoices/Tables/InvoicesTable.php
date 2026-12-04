<?php

namespace App\Filament\Resources\Invoices\Tables;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Order;
use App\Services\InvoiceService;
use App\Support\DateFormats;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class InvoicesTable
{
    public static function configure(Table $table): Table
    {
        $dateTimeFormat = DateFormats::dateTime();

        return $table->columns([
            TextColumn::make('invoice_number')->label('Invoice No.')->searchable()->sortable()->toggleable(),
            TextColumn::make('order.order_number')->label('Order No.')->searchable()->sortable()->toggleable(),
            TextColumn::make('customer.name')->label('Customer')->placeholder('-')->searchable()->sortable()->toggleable(),
            TextColumn::make('status')->label('Status')->badge()->sortable()->toggleable(),
            TextColumn::make('total_amount')->label('Total')->money('INR')->sortable()->toggleable(),
            TextColumn::make('balance_due')->label('Balance Due')->money('INR')->sortable()->toggleable(),
            TextColumn::make('created_at')->dateTime($dateTimeFormat)->sortable()->toggleable(isToggledHiddenByDefault: true),
        ])
            ->headerActions([self::createAction()])
            ->recordActions([ViewAction::make()->iconButton(), self::payAction()])
            ->recordActionsColumnLabel('Actions')
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()->disabled()])])
            ->paginated([5, 10, 25, 50, 100])->striped()->defaultSort('created_at', 'desc')
            ->columnManagerWidth(Width::ThreeExtraSmall)->columnManagerMaxHeight('200px')
            ->persistColumnsInSession()->loadingSkeleton();
    }

    /** Invoices are generated from orders only, never created manually. */
    private static function createAction(): CreateAction
    {
        return CreateAction::make()
            ->label('Generate Invoice')
            ->icon(Heroicon::OutlinedPlus)
            ->modal()
            ->modalHeading('Generate Invoice from Order')
            ->modalDescription('Totals and lines are copied from the selected order.')
            ->modalSubmitActionLabel('Generate')
            ->schema([
                Select::make('order_id')->label('Order')->options(Order::whereDoesntHave('invoice')->pluck('order_number', 'id'))->required(),
                Select::make('customer_id')->label('Customer (optional)')->options(Customer::where('is_active', true)->pluck('name', 'id')),
            ])
            ->using(function (array $data): Invoice {
                try {
                    return app(InvoiceService::class)->generateFromOrder(
                        Order::findOrFail($data['order_id']),
                        isset($data['customer_id']) ? Customer::find($data['customer_id']) : null
                    );
                } catch (InvalidArgumentException $e) {
                    throw ValidationException::withMessages(['order_id' => $e->getMessage()]);
                }
            })
            ->createAnother(false);
    }

    private static function payAction(): Action
    {
        return Action::make('recordPayment')
            ->label('Record Payment')
            ->icon(Heroicon::OutlinedBanknotes)
            ->modal()
            ->modalHeading('Record Payment')
            ->modalSubmitActionLabel('Record')
            ->visible(fn (Invoice $record): bool => (float) $record->balance_due > 0)
            ->schema([
                Hidden::make('idempotency_key')->default(fn (): string => (string) Str::uuid()),
                TextInput::make('amount')->label('Amount')->numeric()->required()->minValue(0.01)->prefix('Rs.'),
                Select::make('method')->label('Method')->options(['upi' => 'UPI', 'card' => 'Card', 'cash' => 'Cash', 'bank' => 'Bank Transfer'])->default('upi')->required(),
            ])
            ->action(function (Invoice $record, array $data): void {
                try {
                    app(InvoiceService::class)->recordPayment($record, $data['amount'], $data['method'], $data['idempotency_key'] ?? null);
                } catch (InvalidArgumentException $e) {
                    throw ValidationException::withMessages(['amount' => $e->getMessage()]);
                }
            });
    }
}
