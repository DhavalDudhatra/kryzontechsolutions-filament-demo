<?php

declare(strict_types=1);

namespace App\Filament\Resources\Crm\SupportTickets\Pages;

use App\Filament\Resources\Crm\SupportTickets\SupportTicketResource;
use Filament\Resources\Pages\ManageRecords;

class ManageSupportTickets extends ManageRecords
{
    protected static string $resource = SupportTicketResource::class;
}
