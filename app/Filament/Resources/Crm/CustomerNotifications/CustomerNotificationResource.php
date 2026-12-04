<?php

declare(strict_types=1);

namespace App\Filament\Resources\Crm\CustomerNotifications;

use App\Filament\Resources\Concerns\AuthorizesWithPermissions;
use App\Filament\Resources\Crm\CustomerNotifications\Pages\ManageCustomerNotifications;
use App\Models\Customer;
use App\Models\CustomerNotification;
use App\Services\Crm\CustomerNotificationService;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class CustomerNotificationResource extends Resource
{
    use AuthorizesWithPermissions;

    protected static ?string $model = CustomerNotification::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-bell';

    protected static string|\UnitEnum|null $navigationGroup = 'CRM';

    protected static ?int $navigationSort = 4;

    protected static ?string $recordTitleAttribute = 'subject';

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('customer.name')->label('Customer')->searchable()->sortable(),
                TextColumn::make('type')->badge()->sortable(),
                TextColumn::make('channel')->badge(),
                TextColumn::make('subject')->searchable()->limit(50),
                TextColumn::make('status')->badge()->color(fn (string $state): string => match ($state) {
                    'sent' => 'success',
                    'failed' => 'danger',
                    default => 'warning',
                }),
                TextColumn::make('sent_at')->dateTime()->placeholder('-')->sortable(),
            ])
            ->filters([SelectFilter::make('status')->options(['pending' => 'Pending', 'sent' => 'Sent', 'failed' => 'Failed'])])
            ->headerActions([
                Action::make('send')
                    ->label('Send Notification')
                    ->icon('heroicon-o-paper-airplane')
                    ->visible(fn (): bool => (bool) auth()->user()?->can('customerNotifications.create'))
                    ->schema(self::formSchema())
                    ->action(function (array $data): void {
                        $customer = Customer::query()->findOrFail($data['customer_id']);
                        app(CustomerNotificationService::class)->send($customer, $data);
                        Notification::make()->title('Notification processed')->success()->send();
                    }),
            ])
            ->defaultSort('created_at', 'desc')
            ->paginated([10, 25, 50])
            ->striped();
    }

    /** @return array<int, mixed> */
    private static function formSchema(): array
    {
        return [
            Select::make('customer_id')->label('Customer')->options(fn (): array => Customer::query()->orderBy('name')->limit(200)->pluck('name', 'id')->all())->searchable()->required(),
            Select::make('type')->options([
                'general' => 'General',
                'order_update' => 'Order Update',
                'promotion' => 'Promotion',
                'support' => 'Support',
            ])->required(),
            Select::make('channel')->options(['email' => 'Email', 'in_app' => 'In-app'])->default('email')->required(),
            TextInput::make('subject')->required()->maxLength(255)->columnSpanFull(),
            Textarea::make('body')->required()->rows(5)->columnSpanFull(),
        ];
    }

    public static function getPages(): array
    {
        return ['index' => ManageCustomerNotifications::route('/')];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->visibleTo(auth()->user())->with('customer:id,name');
    }
}
