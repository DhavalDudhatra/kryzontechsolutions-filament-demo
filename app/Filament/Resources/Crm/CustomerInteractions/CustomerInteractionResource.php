<?php

declare(strict_types=1);

namespace App\Filament\Resources\Crm\CustomerInteractions;

use App\Enums\CustomerInteractionType;
use App\Filament\Resources\Concerns\AuthorizesWithPermissions;
use App\Filament\Resources\Crm\CustomerInteractions\Pages\ManageCustomerInteractions;
use App\Models\CustomerInteraction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class CustomerInteractionResource extends Resource
{
    use AuthorizesWithPermissions;

    protected static ?string $model = CustomerInteraction::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-chat-bubble-left-right';

    protected static string|\UnitEnum|null $navigationGroup = 'CRM';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'subject';

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('customer.name')->label('Customer')->searchable()->sortable(),
                TextColumn::make('type')->badge()->sortable(),
                TextColumn::make('subject')->searchable()->limit(50),
                TextColumn::make('user.name')->label('Logged By')->placeholder('-'),
                TextColumn::make('occurred_at')->dateTime()->sortable()->placeholder('-'),
                TextColumn::make('created_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('type')->options(CustomerInteractionType::class),
            ])
            ->headerActions([
                CreateAction::make()
                    ->schema(self::formSchema())
                    ->mutateDataUsing(function (array $data): array {
                        $data['user_id'] = auth()->id();

                        return $data;
                    })
                    ->modalHeading('Log Customer Interaction')
                    ->createAnother(false),
            ])
            ->recordActions([EditAction::make()->schema(self::formSchema()), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])])
            ->defaultSort('occurred_at', 'desc')
            ->paginated([10, 25, 50])
            ->striped();
    }

    /** @return array<int, mixed> */
    private static function formSchema(): array
    {
        return [
            Select::make('customer_id')->relationship('customer', 'name')->searchable()->preload()->required(),
            Select::make('merchant_id')->relationship('merchant', 'name')->searchable()->preload()->nullable(),
            Select::make('type')->options(CustomerInteractionType::class)->required(),
            TextInput::make('subject')->required()->maxLength(255)->columnSpanFull(),
            Textarea::make('notes')->rows(4)->columnSpanFull(),
            DateTimePicker::make('occurred_at')->default(now())->required(),
        ];
    }

    public static function getPages(): array
    {
        return ['index' => ManageCustomerInteractions::route('/')];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->visibleTo(auth()->user())->with(['customer:id,name', 'user:id,name']);
    }
}
