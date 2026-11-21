<?php

namespace App\Filament\Resources\StockMovements\Tables;

use App\Exceptions\InsufficientStockException;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Warehouse;
use App\Services\StockService;
use App\Support\DateFormats;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Validation\ValidationException;

class StockMovementsTable
{
    public static function configure(Table $table): Table
    {
        $dateTimeFormat = DateFormats::dateTime();

        return $table->columns([
            TextColumn::make('product.name')->label('Product')->searchable()->sortable()->toggleable(),
            TextColumn::make('warehouse.name')->label('Warehouse')->searchable()->sortable()->toggleable(),
            TextColumn::make('type')->label('Type')->badge()->sortable()->toggleable(),
            TextColumn::make('quantity')->label('Quantity')->sortable()->toggleable(),
            TextColumn::make('createdBy.name')->label('Created By')->placeholder('-')->sortable()->toggleable(),
            TextColumn::make('created_at')->dateTime($dateTimeFormat)->sortable()->toggleable(isToggledHiddenByDefault: true),
        ])
            ->headerActions([self::createAction()])
            ->recordActions([ViewAction::make()->iconButton()])
            ->recordActionsColumnLabel('Actions')
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()->disabled()])])
            ->paginated([5, 10, 25, 50, 100])->striped()->defaultSort('created_at', 'desc')
            ->columnManagerWidth(Width::ThreeExtraSmall)->columnManagerMaxHeight('200px')
            ->persistColumnsInSession()->loadingSkeleton();
    }

    /** Ledger entries are created through StockService only, never by direct mass assignment. */
    private static function createAction(): CreateAction
    {
        return CreateAction::make()
            ->label('Record Movement')
            ->icon(Heroicon::OutlinedPlus)
            ->modal()
            ->modalHeading('Record Stock Movement')
            ->modalDescription('Stock out is rejected if it exceeds the available balance.')
            ->modalSubmitActionLabel('Record')
            ->schema(self::formSchema())
            ->using(function (array $data): StockMovement {
                $service = app(StockService::class);
                $product = Product::findOrFail($data['product_id']);
                $warehouse = Warehouse::findOrFail($data['warehouse_id']);
                $quantity = (int) $data['quantity'];

                try {
                    return match ($data['type']) {
                        'in' => $service->recordIn($product, $warehouse, $quantity, notes: $data['notes'] ?? null),
                        'out' => $service->recordOut($product, $warehouse, $quantity, notes: $data['notes'] ?? null),
                        default => $service->recordAdjust($product, $warehouse, $quantity, $data['notes'] ?? null),
                    };
                } catch (InsufficientStockException $e) {
                    throw ValidationException::withMessages(['quantity' => $e->getMessage()]);
                }
            })
            ->createAnother(false);
    }

    private static function formSchema(): array
    {
        return [
            Select::make('product_id')->label('Product')->relationship('product', 'name')->required()->searchable(),
            Select::make('warehouse_id')->label('Warehouse')->relationship('warehouse', 'name')->required()->searchable(),
            Select::make('type')->label('Type')->options(['in' => 'Stock In', 'out' => 'Stock Out', 'adjust' => 'Adjustment'])->required(),
            TextInput::make('quantity')->label('Quantity')->numeric()->required()->minValue(1),
            Textarea::make('notes')->label('Notes')->rows(2)->columnSpanFull(),
        ];
    }
}
