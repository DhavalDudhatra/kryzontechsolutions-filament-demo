<?php

declare(strict_types=1);

namespace App\Filament\Resources\Crm\SellerNotifications;

use App\Filament\Resources\Concerns\AuthorizesWithPermissions;
use App\Filament\Resources\Crm\SellerNotifications\Pages\ManageSellerNotifications;
use App\Models\Merchant;
use App\Models\SellerNotification;
use App\Services\Crm\SellerNotificationService;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class SellerNotificationResource extends Resource
{
    use AuthorizesWithPermissions;

    protected static ?string $model = SellerNotification::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-megaphone';

    protected static string|\UnitEnum|null $navigationGroup = 'CRM';

    protected static ?int $navigationSort = 5;

    protected static ?string $recordTitleAttribute = 'subject';

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('merchant.name')->label('Seller')->searchable()->sortable(),
                TextColumn::make('type')->badge(),
                TextColumn::make('subject')->searchable()->limit(50),
                TextColumn::make('status')->badge()->color(fn (string $state): string => match ($state) {
                    'sent' => 'success',
                    'failed' => 'danger',
                    default => 'warning',
                }),
                TextColumn::make('sent_at')->dateTime()->placeholder('-')->sortable(),
            ])
            ->headerActions([
                Action::make('send')
                    ->label('Notify Seller')
                    ->icon('heroicon-o-bell')
                    ->visible(fn (): bool => (bool) auth()->user()?->can('sellerNotifications.create'))
                    ->schema([
                        Select::make('merchant_id')
                            ->label('Seller')
                            ->options(fn (): array => Merchant::query()->orderBy('name')->limit(200)->pluck('name', 'id')->all())
                            ->searchable()
                            ->required(),
                        TextInput::make('type')->default('general')->required(),
                        TextInput::make('subject')->required()->maxLength(255)->columnSpanFull(),
                        Textarea::make('body')->required()->rows(5)->columnSpanFull(),
                        TagsInput::make('recipients')->label('Additional Recipients')->placeholder('Add email')->nestedRecursiveRules(['email']),
                    ])
                    ->action(function (array $data): void {
                        $merchant = Merchant::query()->findOrFail($data['merchant_id']);
                        app(SellerNotificationService::class)->notify($merchant, $data);
                        Notification::make()->title('Seller notification processed')->success()->send();
                    }),
            ])
            ->defaultSort('created_at', 'desc')
            ->paginated([10, 25, 50])
            ->striped();
    }

    public static function getPages(): array
    {
        return ['index' => ManageSellerNotifications::route('/')];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->visibleTo(auth()->user())->with('merchant:id,name');
    }
}
