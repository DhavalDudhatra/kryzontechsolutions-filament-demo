<?php

declare(strict_types=1);

namespace App\Filament\Resources\Crm\SupportTickets;

use App\Enums\SupportTicketPriority;
use App\Enums\SupportTicketStatus;
use App\Filament\Resources\Concerns\AuthorizesWithPermissions;
use App\Filament\Resources\Crm\SupportTickets\Pages\ManageSupportTickets;
use App\Models\SupportTicket;
use App\Services\Crm\SupportTicketService;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\ValidationException;

class SupportTicketResource extends Resource
{
    use AuthorizesWithPermissions;

    protected static ?string $model = SupportTicket::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-lifebuoy';

    protected static string|\UnitEnum|null $navigationGroup = 'CRM';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'ticket_number';

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('ticket_number')->label('Ticket')->searchable()->sortable()->copyable(),
                TextColumn::make('subject')->searchable()->limit(45),
                TextColumn::make('customer.name')->label('Customer')->placeholder('-')->sortable(),
                TextColumn::make('status')->badge()->sortable(),
                TextColumn::make('priority')->badge()->sortable(),
                TextColumn::make('assignee.name')->label('Assigned To')->placeholder('Unassigned'),
                TextColumn::make('messages_count')->counts('messages')->label('Replies')->badge(),
                TextColumn::make('last_replied_at')->since()->placeholder('-')->label('Last Reply'),
                TextColumn::make('created_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')->options(SupportTicketStatus::class),
                SelectFilter::make('priority')->options(SupportTicketPriority::class),
            ])
            ->headerActions([
                CreateAction::make()
                    ->schema(self::formSchema())
                    ->mutateDataUsing(fn (array $data): array => self::scopeToSellerMerchant($data))
                    ->using(fn (array $data) => app(SupportTicketService::class)->open($data))
                    ->modalHeading('Open Support Ticket')
                    ->createAnother(false),
            ])
            ->recordActions([
                Action::make('reply')
                    ->icon('heroicon-o-chat-bubble-left-ellipsis')
                    ->visible(fn (): bool => (bool) auth()->user()?->can('supportTickets.update'))
                    ->schema([Textarea::make('body')->label('Reply')->required()->rows(4)])
                    ->action(function (SupportTicket $record, array $data): void {
                        app(SupportTicketService::class)->addMessage($record, [
                            'user_id' => auth()->id(),
                            'author_name' => (string) (auth()->user()?->name ?? 'Staff'),
                            'body' => $data['body'],
                            'is_internal' => false,
                        ]);
                        Notification::make()->title('Reply added')->success()->send();
                    }),
                Action::make('resolve')
                    ->icon('heroicon-o-check-circle')
                    ->visible(fn (SupportTicket $record): bool => ! $record->status->isClosed() && (bool) auth()->user()?->can('supportTickets.update'))
                    ->requiresConfirmation()
                    ->action(function (SupportTicket $record): void {
                        app(SupportTicketService::class)->resolve($record);
                        Notification::make()->title('Ticket resolved')->success()->send();
                    }),
                EditAction::make()->schema(self::formSchema())->mutateDataUsing(fn (array $data): array => self::scopeToSellerMerchant($data)),
                DeleteAction::make(),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])])
            ->defaultSort('created_at', 'desc')
            ->paginated([10, 25, 50])
            ->striped();
    }

    /** @return array<int, mixed> */
    private static function formSchema(): array
    {
        return [
            Select::make('customer_id')->relationship('customer', 'name')->searchable()->preload()->nullable(),
            Select::make('merchant_id')->relationship('merchant', 'name')->searchable()->preload()->nullable(),
            TextInput::make('subject')->required()->maxLength(255)->columnSpanFull(),
            Textarea::make('description')->required()->rows(4)->columnSpanFull(),
            Select::make('status')->options(SupportTicketStatus::class)->default(SupportTicketStatus::Open)->required(),
            Select::make('priority')->options(SupportTicketPriority::class)->default(SupportTicketPriority::Normal)->required(),
            Select::make('assigned_to')->label('Assign To')->relationship('assignee', 'name')->searchable()->preload()->nullable(),
        ];
    }

    /** @param array<string, mixed> $data */
    private static function scopeToSellerMerchant(array $data): array
    {
        $user = auth()->user();

        if (! $user?->isSeller()) {
            return $data;
        }

        $merchantId = $user->primaryMerchant?->id;

        if ($merchantId === null) {
            throw ValidationException::withMessages(['merchant_id' => 'No active seller account is linked to this user.']);
        }

        $data['merchant_id'] = $merchantId;
        $data['assigned_to'] = null;

        return $data;
    }

    public static function getPages(): array
    {
        return ['index' => ManageSupportTickets::route('/')];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->visibleTo(auth()->user())
            ->with(['customer:id,name', 'assignee:id,name'])
            ->withCount('messages');
    }
}
