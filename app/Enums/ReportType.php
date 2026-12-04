<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum ReportType: string implements HasLabel
{
    case Sales = 'sales';
    case Inventory = 'inventory';
    case Purchases = 'purchases';
    case SellerPerformance = 'seller_performance';
    case Financial = 'financial';
    case Tax = 'tax';
    case Returns = 'returns';

    public function getLabel(): string
    {
        return match ($this) {
            self::Sales => 'Sales Report',
            self::Inventory => 'Inventory Report',
            self::Purchases => 'Purchase Report',
            self::SellerPerformance => 'Seller Performance',
            self::Financial => 'Financial Report',
            self::Tax => 'Tax Report',
            self::Returns => 'Return Report',
        };
    }

    public function permission(): Permission
    {
        return match ($this) {
            self::Financial => Permission::ReportsFinancialView,
            self::Tax => Permission::ReportsTaxView,
            default => Permission::ReportsView,
        };
    }

    public function isSensitive(): bool
    {
        return in_array($this, [self::Financial, self::Tax], true);
    }
}
