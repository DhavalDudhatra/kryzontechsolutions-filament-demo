<?php

namespace App\Filament\Resources\Countries\Schemas;

use Filament\Forms\Components\TextInput;

class CountryInfolist
{
    public function configure(): static
    {
        return $this->columns(2)->schema([
            TextInput::make('name')
                ->label('Name'),
        ]);
    }
}
