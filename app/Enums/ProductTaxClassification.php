<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum ProductTaxClassification: string implements HasLabel
{
    case None = 'none';
    case VatExempt = 'vat_exempt';
    case GST = 'gst';
    case Standard = 'standard';

    public function getLabel(): string
    {
        return match ($this) {
            self::None => 'None',
            self::VatExempt => 'VAT Exempt',
            self::GST => 'GST',
            self::Standard => 'Standard',
        };
    }
}
