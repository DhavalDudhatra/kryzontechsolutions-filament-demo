<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum ShipmentStatus: string implements HasColor, HasLabel
{
    case Pending = 'pending';
    case LabelGenerated = 'label_generated';
    case InTransit = 'in_transit';
    case OutForDelivery = 'out_for_delivery';
    case Delivered = 'delivered';
    case Failed = 'failed';
    case Cancelled = 'cancelled';
    case Returned = 'returned';

    public function getLabel(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::LabelGenerated => 'Label Generated',
            self::InTransit => 'In Transit',
            self::OutForDelivery => 'Out for Delivery',
            self::Delivered => 'Delivered',
            self::Failed => 'Failed Delivery',
            self::Cancelled => 'Cancelled',
            self::Returned => 'Returned to Customer',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Pending => 'warning',
            self::LabelGenerated => 'info',
            self::InTransit => 'info',
            self::OutForDelivery => 'info',
            self::Delivered => 'success',
            self::Failed => 'danger',
            self::Cancelled => 'gray',
            self::Returned => 'gray',
        };
    }
}
