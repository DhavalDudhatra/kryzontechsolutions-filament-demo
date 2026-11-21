<?php

namespace App\Filament\Resources\Customers\Tables;

use App\Models\Customer;
use App\Support\DateFormats;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Textarea;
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

class CustomersTable
{
    public static function configure(Table $table): Table
    {
        $dateTimeFormat = DateFormats::dateTime();

        return $table->columns([
            TextColumn::make('name')->label('Customer Name')->searchable()->sortable()->toggleable(),
            TextColumn::make('email')->label('Email')->searchable()->sortable()->toggleable(),
            TextColumn::make('phone')->label('Phone')->searchable()->sortable()->toggleable(),
            TextColumn::make('createdBy.name')->label('Created By')->placeholder('-')->sortable()->toggleable(),
            ToggleColumn::make('is_active')->label('Status')->alignCenter()->onColor('success')->offColor('danger')->sortable()->toggleable(),
            TextColumn::make('created_at')->dateTime($dateTimeFormat)->sortable()->toggleable(isToggledHiddenByDefault: true),
            TextColumn::make('updated_at')->dateTime($dateTimeFormat)->sortable()->toggleable(isToggledHiddenByDefault: true),
        ])
            ->headerActions([CreateAction::make()->label('Add Customer')->icon(Heroicon::OutlinedPlus)->modal()->modalHeading('Create Customer')->modalDescription('Enter the new customer details.')->modalSubmitActionLabel('Create Customer')->schema(self::formSchema())->createAnother(false)])
            ->recordActions([self::viewAction($dateTimeFormat), self::editAction(), self::deleteAction()])
            ->recordActionsColumnLabel('Actions')
            ->toolbarActions([BulkActionGroup::make([self::bulkDeleteAction()])])
            ->paginated([5, 10, 25, 50, 100])->striped()->defaultSort('created_at', 'desc')
            ->columnManagerWidth(Width::ThreeExtraSmall)->columnManagerMaxHeight('200px')
            ->persistColumnsInSession()->loadingSkeleton();
    }

    private static function formSchema(): array
    {
        return [
            TextInput::make('name')->label('Customer Name')->required()->maxLength(255),
            TextInput::make('email')->label('Email')->email()->maxLength(255),
            TextInput::make('phone')->label('Phone')->tel()->maxLength(30),
            Textarea::make('address')->label('Address')->columnSpanFull(),
            Toggle::make('is_active')->label('Active')->default(true)->required(),
        ];
    }

    private static function viewAction(string $dateTimeFormat): ViewAction
    {
        return ViewAction::make()->iconButton()->modal()->modalWidth(Width::TwoExtraLarge)
            ->modalHeading(fn (Customer $record): string => $record->name)
            ->modalDescription('View Customer Details.')->modalSubmitAction(false)
            ->schema([Grid::make(['default' => 1, 'md' => 2])->schema([
                TextEntry::make('name')->label('Customer Name')->placeholder('N/A')->weight('bold'),
                TextEntry::make('email')->label('Email')->placeholder('N/A'),
                TextEntry::make('phone')->label('Phone')->placeholder('N/A'),
                IconEntry::make('is_active')->label('Status')->boolean()->trueIcon(Heroicon::OutlinedCheckCircle)->falseIcon(Heroicon::OutlinedXCircle)->trueColor('success')->falseColor('danger'),
                TextEntry::make('address')->label('Address')->placeholder('N/A')->columnSpanFull(),
                TextEntry::make('created_at')->label('Created At')->dateTime($dateTimeFormat)->placeholder('N/A')->icon(Heroicon::OutlinedCalendar),
                TextEntry::make('updated_at')->label('Last Updated')->dateTime($dateTimeFormat)->placeholder('N/A')->icon(Heroicon::OutlinedClock),
                TextEntry::make('createdBy.name')->label('Created By')->placeholder('-'),
            ])]);
    }

    private static function editAction(): EditAction
    {
        return EditAction::make()->iconButton()->modal()->modalHeading('Edit Customer')->modalDescription('Update the customer details.')->modalSubmitActionLabel('Save Changes')->schema(self::formSchema());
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
        return $record instanceof Customer && ! $record->invoices()->exists();
    }

    private static function notifyCannotDelete(): void
    {
        Notification::make()->title('Cannot delete customer')->body('This customer still has invoices.')->danger()->send();
    }
}
