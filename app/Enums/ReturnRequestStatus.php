<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum ReturnRequestStatus: string implements HasColor, HasLabel
{
    case Pending = 'pending';
    case Approved = 'approved';
    case Rejected = 'rejected';
    case Shipped = 'shipped';
    case InTransit = 'in_transit';
    case Delivered = 'delivered';
    case Inspected = 'inspected';
    case Refunded = 'refunded';
    case Closed = 'closed';
    case Cancelled = 'cancelled';

    public function getLabel(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::Approved => 'Approved',
            self::Rejected => 'Rejected',
            self::Shipped => 'Shipped to Us',
            self::InTransit => 'In Transit',
            self::Delivered => 'Delivered',
            self::Inspected => 'Inspected',
            self::Refunded => 'Refunded',
            self::Closed => 'Closed',
            self::Cancelled => 'Cancelled',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Pending => 'warning',
            self::Approved => 'info',
            self::Rejected => 'danger',
            self::Shipped, self::InTransit => 'info',
            self::Delivered => 'success',
            self::Inspected => 'success',
            self::Refunded => 'success',
            self::Closed => 'gray',
            self::Cancelled => 'gray',
        };
    }

    public function canTransitionTo(self $status): bool
    {
        return match ($this) {
            self::Pending => in_array($status, [self::Approved, self::Rejected, self::Cancelled], true),
            self::Approved => in_array($status, [self::Shipped, self::Rejected, self::Cancelled], true),
            self::Shipped, self::InTransit => in_array($status, [self::Delivered, self::Cancelled], true),
            self::Delivered => in_array($status, [self::Inspected, self::Closed], true),
            self::Inspected => in_array($status, [self::Refunded, self::Closed], true),
            self::Refunded, self::Closed, self::Rejected, self::Cancelled => false,
        };
    }
}
