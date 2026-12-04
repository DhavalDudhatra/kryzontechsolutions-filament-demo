<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum CarrierStatus: string implements HasColor, HasLabel
{
    case Accepted = 'accepted';
    case InTransit = 'in_transit';
    case OutForDelivery = 'out_for_delivery';
    case Delivered = 'delivered';
    case Failed = 'failed';
    case Lost = 'lost';
    case Exception = 'exception';

    public function getLabel(): string
    {
        return match ($this) {
            self::Accepted => 'Accepted',
            self::InTransit => 'In Transit',
            self::OutForDelivery => 'Out for Delivery',
            self::Delivered => 'Delivered',
            self::Failed => 'Failed',
            self::Lost => 'Lost',
            self::Exception => 'Exception',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Accepted => 'info',
            self::InTransit => 'info',
            self::OutForDelivery => 'info',
            self::Delivered => 'success',
            self::Failed, self::Lost, self::Exception => 'danger',
        };
    }
}
