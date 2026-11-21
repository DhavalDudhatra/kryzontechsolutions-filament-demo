<?php

namespace App\Filament\Resources\PurchaseOrders\Tables;

use App\Models\PurchaseOrder;
use App\Models\Supplier;
use App\Models\Warehouse;
use App\Services\PurchaseService;
use App\Support\DateFormats;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Validation\ValidationException;

class PurchaseOrdersTable
{
    public static function configure(Table $table): Table
    {
        $dateTimeFormat = DateFormats::dateTime();

        return $table->columns([
            TextColumn::make('order_number')->label('Order No.')->searchable()->sortable()->toggleable(),
            TextColumn::make('supplier.name')->label('Supplier')->searchable()->sortable()->toggleable(),
            TextColumn::make('status')->label('Status')->badge()->sortable()->toggleable(),
            TextColumn::make('total_amount')->label('Total')->money('INR')->sortable()->toggleable(),
            TextColumn::make('createdBy.name')->label('Created By')->placeholder('-')->sortable()->toggleable(),
            TextColumn::make('created_at')->dateTime($dateTimeFormat)->sortable()->toggleable(isToggledHiddenByDefault: true),
        ])
            ->headerActions([self::createAction()])
            ->recordActions([ViewAction::make()->iconButton(), self::receiveAction()])
            ->recordActionsColumnLabel('Actions')
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()->disabled()])])
            ->paginated([5, 10, 25, 50, 100])->striped()->defaultSort('created_at', 'desc')
            ->columnManagerWidth(Width::ThreeExtraSmall)->columnManagerMaxHeight('200px')
            ->persistColumnsInSession()->loadingSkeleton();
    }

    /** Orders are created through PurchaseService so totals are always server-computed. */
    private static function createAction(): CreateAction
    {
        return CreateAction::make()
            ->label('New Purchase Order')
            ->icon(Heroicon::OutlinedPlus)
            ->modal()
            ->modalHeading('Create Purchase Order')
            ->modalDescription('Totals are computed from the lines below.')
            ->modalSubmitActionLabel('Create Order')
            ->schema([
                Select::make('supplier_id')->label('Supplier')->relationship('supplier', 'name')->required()->searchable(),
                DatePicker::make('expected_at')->label('Expected At'),
                Repeater::make('items')->label('Items')->required()->minItems(1)->columns(3)->schema([
                    Select::make('product_id')->label('Product')->relationship('product', 'name')->required()->searchable(),
                    TextInput::make('quantity')->label('Qty')->numeric()->required()->minValue(1),
                    TextInput::make('unit_price')->label('Unit Price')->numeric()->required()->minValue(0)->prefix('Rs.'),
                ]),
            ])
            ->using(function (array $data): PurchaseOrder {
                $order = app(PurchaseService::class)->createOrder(
                    Supplier::findOrFail($data['supplier_id']),
                    $data['items']
                );

                if (! empty($data['expected_at'])) {
                    $order->update(['expected_at' => $data['expected_at']]);
                }

                return $order;
            })
            ->createAnother(false);
    }

    private static function receiveAction(): Action
    {
        return Action::make('receive')
            ->label('Receive Goods')
            ->icon(Heroicon::OutlinedCheckCircle)
            ->modal()
            ->modalHeading('Receive Goods (GRN)')
            ->modalDescription('Posts stock-in movements to the selected warehouse.')
            ->modalSubmitActionLabel('Receive')
            ->visible(fn (PurchaseOrder $record): bool => $record->status !== PurchaseOrder::STATUS_RECEIVED)
            ->schema([
                Select::make('warehouse_id')->label('Warehouse')->options(Warehouse::where('is_active', true)->pluck('name', 'id'))->required(),
                Repeater::make('items')->label('Items')->required()->minItems(1)->schema([
                    Select::make('purchase_order_item_id')->label('Order Line')->options(fn (PurchaseOrder $record) => $record->items->mapWithKeys(fn ($line) => [$line->id => "#{$line->id} {$line->product->name} (ordered {$line->quantity})"]))->required(),
                    TextInput::make('quantity')->label('Qty')->numeric()->required()->minValue(1),
                ]),
            ])
            ->action(function (PurchaseOrder $record, array $data): void {
                try {
                    app(PurchaseService::class)->receiveGoods(
                        $record,
                        Warehouse::findOrFail($data['warehouse_id']),
                        $data['items']
                    );
                } catch (InvalidArgumentException $e) {
                    throw ValidationException::withMessages(['items' => $e->getMessage()]);
                }
            });
    }
}
