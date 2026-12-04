<?php

declare(strict_types=1);

namespace App\Filament\Resources\Crm\CustomerSegments;

use App\Filament\Resources\Concerns\AuthorizesWithPermissions;
use App\Filament\Resources\Crm\CustomerSegments\Pages\ManageCustomerSegments;
use App\Models\CustomerSegment;
use App\Services\Crm\CustomerSegmentationService;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class CustomerSegmentResource extends Resource
{
    use AuthorizesWithPermissions;

    protected static ?string $model = CustomerSegment::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-user-group';

    protected static string|\UnitEnum|null $navigationGroup = 'CRM';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('customers_count')->counts('customers')->label('Customers')->badge(),
                TextColumn::make('is_active')->badge()->formatStateUsing(fn (bool $state): string => $state ? 'Active' : 'Inactive')->color(fn (bool $state): string => $state ? 'success' : 'gray'),
                TextColumn::make('last_refreshed_at')->since()->placeholder('Never')->label('Last Refreshed'),
                TextColumn::make('created_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->headerActions([
                CreateAction::make()
                    ->schema(self::formSchema())
                    ->modalHeading('Create Customer Segment')
                    ->createAnother(false),
            ])
            ->recordActions([
                Action::make('refresh')
                    ->label('Refresh')
                    ->icon('heroicon-o-arrow-path')
                    ->requiresConfirmation()
                    ->visible(fn (): bool => (bool) auth()->user()?->can('customerSegments.update'))
                    ->action(function (CustomerSegment $record): void {
                        $count = app(CustomerSegmentationService::class)->refresh($record);
                        Notification::make()->title("Segment refreshed with {$count} customers")->success()->send();
                    }),
                EditAction::make()->schema(self::formSchema()),
                DeleteAction::make(),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])])
            ->defaultSort('created_at', 'desc')
            ->paginated([10, 25, 50])
            ->striped()
            ->persistColumnsInSession();
    }

    /** @return array<int, mixed> */
    private static function formSchema(): array
    {
        return [
            TextInput::make('name')->required()->maxLength(255),
            Textarea::make('description')->rows(2)->columnSpanFull(),
            KeyValue::make('criteria')
                ->keyLabel('Criterion')
                ->valueLabel('Value')
                ->helperText('Supported: min_total_spend, min_invoice_count, last_invoice_within_days, require_email.')
                ->columnSpanFull(),
            Toggle::make('is_active')->default(true),
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageCustomerSegments::route('/'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->visibleTo(auth()->user())->withCount('customers');
    }
}
