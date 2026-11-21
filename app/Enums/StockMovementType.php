<?php

declare(strict_types=1);

namespace App\Enums;

/** Stock movement direction. Quantity is always stored as a positive number. */
enum StockMovementType: string
{
    case In = 'in';
    case Out = 'out';
    case Adjust = 'adjust';

    /** Signed value applied to the balance. */
    public function sign(): int
    {
        return $this === self::Out ? -1 : 1;
    }
}
