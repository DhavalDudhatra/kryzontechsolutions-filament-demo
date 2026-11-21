<?php

namespace App\Filament\Resources\JournalEntries\Tables;

use App\Models\Account;
use App\Models\JournalEntry;
use App\Services\AccountingService;
use App\Support\DateFormats;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Validation\ValidationException;

class JournalEntriesTable
{
    public static function configure(Table $table): Table
    {
        $dateTimeFormat = DateFormats::dateTime();

        return $table->columns([
            TextColumn::make('entry_number')->label('Entry No.')->searchable()->sortable()->toggleable(),
            TextColumn::make('description')->label('Description')->limit(50)->searchable()->sortable()->toggleable(),
            TextColumn::make('createdBy.name')->label('Posted By')->placeholder('-')->sortable()->toggleable(),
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

    /** Manual entries go through AccountingService so they must balance. */
    private static function createAction(): CreateAction
    {
        return CreateAction::make()
            ->label('Post Entry')
            ->icon(Heroicon::OutlinedPlus)
            ->modal()
            ->modalHeading('Post Journal Entry')
            ->modalDescription('Debits must equal credits.')
            ->modalSubmitActionLabel('Post')
            ->schema([
                TextInput::make('description')->label('Description')->required()->maxLength(255),
                Repeater::make('lines')->label('Lines')->required()->minItems(2)->columns(3)->schema([
                    Select::make('account_id')->label('Account')->options(Account::where('is_active', true)->pluck('name', 'id'))->required(),
                    TextInput::make('debit')->label('Debit')->numeric()->default(0)->minValue(0)->prefix('Rs.'),
                    TextInput::make('credit')->label('Credit')->numeric()->default(0)->minValue(0)->prefix('Rs.'),
                ]),
            ])
            ->using(function (array $data): JournalEntry {
                try {
                    return app(AccountingService::class)->postEntry($data['description'], $data['lines']);
                } catch (InvalidArgumentException $e) {
                    throw ValidationException::withMessages(['lines' => $e->getMessage()]);
                }
            })
            ->createAnother(false);
    }
}
