<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum FailedDeliveryStatus: string implements HasColor, HasLabel
{
    case Pending = 'pending';
    case Failed = 'failed';
    case Contacted = 'contacted';
    case ScheduledRetry = 'scheduled_retry';

    public function getLabel(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::Failed => 'Failed',
            self::Contacted => 'Customer Contacted',
            self::ScheduledRetry => 'Retry Scheduled',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Pending, self::Failed => 'danger',
            self::Contacted => 'success',
            self::ScheduledRetry => 'info',
        };
    }
}
