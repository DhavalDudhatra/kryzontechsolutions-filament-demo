<?php

namespace App\Filament\Resources\Accounts\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AccountForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Account Details')->schema([
                TextInput::make('code')->label('Code')->required()->maxLength(20)->unique(ignoreRecord: true),
                TextInput::make('name')->label('Account Name')->required()->maxLength(255),
                Select::make('type')->label('Type')->options(['asset' => 'Asset', 'liability' => 'Liability', 'equity' => 'Equity', 'income' => 'Income', 'expense' => 'Expense'])->required(),
                Toggle::make('is_active')->label('Active')->default(true)->required(),
            ])->columnSpanFull(),
        ]);
    }
}
