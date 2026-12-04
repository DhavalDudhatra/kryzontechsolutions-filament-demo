<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum ReturnItemCondition: string implements HasColor, HasLabel
{
    case New = 'new';
    case Used = 'used';
    case Damaged = 'damaged';
    case Defective = 'defective';
    case MissingItem = 'missing_item';

    public function getLabel(): string
    {
        return match ($this) {
            self::New => 'New',
            self::Used => 'Used',
            self::Damaged => 'Damaged',
            self::Defective => 'Defective',
            self::MissingItem => 'Missing Item',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::New, self::Used => 'success',
            self::Damaged, self::Defective, self::MissingItem => 'danger',
        };
    }
}
