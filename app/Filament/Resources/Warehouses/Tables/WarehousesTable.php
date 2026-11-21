<?php

namespace App\Filament\Resources\Warehouses\Tables;

use App\Models\Warehouse;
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
use Filament\Schemas\Components\Grid;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class WarehousesTable
{
    public static function configure(Table $table): Table
    {
        $dateTimeFormat = DateFormats::dateTime();

        return $table->columns([
            TextColumn::make('name')->label('Warehouse Name')->searchable()->sortable()->toggleable(),
            TextColumn::make('code')->label('Code')->searchable()->sortable()->toggleable(),
            TextColumn::make('address')->limit(50)->searchable()->sortable()->toggleable(),
            TextColumn::make('createdBy.name')->label('Created By')->placeholder('-')->sortable()->toggleable(),
            ToggleColumn::make('is_active')->label('Status')->alignCenter()->onColor('success')->offColor('danger')->sortable()->toggleable(),
            TextColumn::make('created_at')->dateTime($dateTimeFormat)->sortable()->toggleable(isToggledHiddenByDefault: true),
            TextColumn::make('updated_at')->dateTime($dateTimeFormat)->sortable()->toggleable(isToggledHiddenByDefault: true),
        ])
            ->headerActions([CreateAction::make()->label('Add Warehouse')->icon(Heroicon::OutlinedPlus)->modal()->modalHeading('Create Warehouse')->modalDescription('Enter the new warehouse details.')->modalSubmitActionLabel('Create Warehouse')->schema(self::formSchema())->createAnother(false)])
            ->recordActions([self::viewAction($dateTimeFormat), self::editAction(), DeleteAction::make()->iconButton()])
            ->recordActionsColumnLabel('Actions')
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])])
            ->paginated([5, 10, 25, 50, 100])->striped()->defaultSort('created_at', 'desc')
            ->columnManagerWidth(Width::ThreeExtraSmall)->columnManagerMaxHeight('200px')
            ->persistColumnsInSession()->loadingSkeleton();
    }

    private static function formSchema(): array
    {
        return [
            TextInput::make('name')->label('Warehouse Name')->required()->maxLength(255),
            TextInput::make('code')->label('Code')->required()->maxLength(30)->unique(ignoreRecord: true),
            Textarea::make('address')->label('Address')->columnSpanFull(),
            Toggle::make('is_active')->label('Active')->default(true)->required(),
        ];
    }

    private static function viewAction(string $dateTimeFormat): ViewAction
    {
        return ViewAction::make()->iconButton()->modal()->modalWidth(Width::TwoExtraLarge)
            ->modalHeading(fn (Warehouse $record): string => $record->name)
            ->modalDescription('View Warehouse Details.')->modalSubmitAction(false)
            ->schema([Grid::make(['default' => 1, 'md' => 2])->schema([
                TextEntry::make('name')->label('Warehouse Name')->placeholder('N/A')->weight('bold'),
                TextEntry::make('code')->label('Code')->placeholder('N/A'),
                IconEntry::make('is_active')->label('Status')->boolean()->trueIcon(Heroicon::OutlinedCheckCircle)->falseIcon(Heroicon::OutlinedXCircle)->trueColor('success')->falseColor('danger'),
                TextEntry::make('address')->label('Address')->placeholder('N/A')->columnSpanFull(),
                TextEntry::make('created_at')->label('Created At')->dateTime($dateTimeFormat)->placeholder('N/A')->icon(Heroicon::OutlinedCalendar),
                TextEntry::make('updated_at')->label('Last Updated')->dateTime($dateTimeFormat)->placeholder('N/A')->icon(Heroicon::OutlinedClock),
                TextEntry::make('createdBy.name')->label('Created By')->placeholder('-'),
            ])]);
    }

    private static function editAction(): EditAction
    {
        return EditAction::make()->iconButton()->modal()->modalHeading('Edit Warehouse')->modalDescription('Update the warehouse details.')->modalSubmitActionLabel('Save Changes')->schema(self::formSchema());
    }
}
