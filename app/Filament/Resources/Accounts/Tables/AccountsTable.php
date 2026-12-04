<?php

namespace App\Filament\Resources\Accounts\Tables;

use App\Models\Account;
use App\Support\DateFormats;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Grid;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class AccountsTable
{
    public static function configure(Table $table): Table
    {
        $dateTimeFormat = DateFormats::dateTime();

        return $table->columns([
            TextColumn::make('code')->label('Code')->searchable()->sortable()->toggleable(),
            TextColumn::make('name')->label('Account Name')->searchable()->sortable()->toggleable(),
            TextColumn::make('type')->label('Type')->badge()->sortable()->toggleable(),
            TextColumn::make('createdBy.name')->label('Created By')->placeholder('-')->sortable()->toggleable(),
            ToggleColumn::make('is_active')->label('Status')->alignCenter()->onColor('success')->offColor('danger')->sortable()->toggleable(),
            TextColumn::make('created_at')->dateTime($dateTimeFormat)->sortable()->toggleable(isToggledHiddenByDefault: true),
        ])
            ->headerActions([CreateAction::make()->label('Add Account')->icon(Heroicon::OutlinedPlus)->modal()->modalHeading('Create Account')->modalDescription('Enter the new account details.')->modalSubmitActionLabel('Create Account')->schema(self::formSchema())->createAnother(false)])
            ->recordActions([self::viewAction($dateTimeFormat), self::editAction(), self::deleteAction()])
            ->recordActionsColumnLabel('Actions')
            ->toolbarActions([BulkActionGroup::make([self::bulkDeleteAction()])])
            ->paginated([5, 10, 25, 50, 100])->striped()->defaultSort('code')->columnManagerWidth(Width::ThreeExtraSmall)->columnManagerMaxHeight('200px')->persistColumnsInSession()->loadingSkeleton();
    }

    /** @return array<int, mixed> */
    private static function formSchema(): array
    {
        return [
            TextInput::make('code')->label('Code')->required()->maxLength(20)->unique(ignoreRecord: true),
            TextInput::make('name')->label('Account Name')->required()->maxLength(255),
            Select::make('type')->label('Type')->options(['asset' => 'Asset', 'liability' => 'Liability', 'equity' => 'Equity', 'income' => 'Income', 'expense' => 'Expense'])->required(),
            Toggle::make('is_active')->label('Active')->default(true)->required(),
        ];
    }

    private static function viewAction(string $dateTimeFormat): ViewAction
    {
        return ViewAction::make()->iconButton()->modal()->modalWidth(Width::TwoExtraLarge)
            ->modalHeading(fn (Account $record): string => $record->name)
            ->modalDescription('View Account Details.')->modalSubmitAction(false)
            ->schema([Grid::make(['default' => 1, 'md' => 2])->schema([
                TextEntry::make('code')->label('Code')->placeholder('N/A')->weight('bold'),
                TextEntry::make('name')->label('Account Name')->placeholder('N/A'),
                TextEntry::make('type')->label('Type')->badge()->placeholder('N/A'),
                IconEntry::make('is_active')->label('Status')->boolean()->trueIcon(Heroicon::OutlinedCheckCircle)->falseIcon(Heroicon::OutlinedXCircle)->trueColor('success')->falseColor('danger'),
                TextEntry::make('created_at')->label('Created At')->dateTime($dateTimeFormat)->placeholder('N/A')->icon(Heroicon::OutlinedCalendar),
                TextEntry::make('createdBy.name')->label('Created By')->placeholder('-'),
            ])]);
    }

    private static function editAction(): EditAction
    {
        return EditAction::make()->iconButton()->modal()->modalHeading('Edit Account')->modalDescription('Update the account details.')->modalSubmitActionLabel('Save Changes')->schema(self::formSchema());
    }

    private static function deleteAction(): DeleteAction
    {
        return DeleteAction::make()->iconButton()->before(function (DeleteAction $action, Model $record): void {
            if (self::canDelete($record)) {
                return;
            }
            self::notifyCannotDelete();
            $action->halt();
        });
    }

    private static function bulkDeleteAction(): DeleteBulkAction
    {
        return DeleteBulkAction::make()->before(function (DeleteBulkAction $action, Collection $records): void {
            if (! $records->contains(fn (Model $record): bool => ! self::canDelete($record))) {
                return;
            }
            self::notifyCannotDelete();
            $action->halt();
        });
    }

    private static function canDelete(Model $record): bool
    {
        return $record instanceof Account && ! $record->journalLines()->exists();
    }

    private static function notifyCannotDelete(): void
    {
        Notification::make()->title('Cannot delete account')->body('This account still has journal lines.')->danger()->send();
    }
}
