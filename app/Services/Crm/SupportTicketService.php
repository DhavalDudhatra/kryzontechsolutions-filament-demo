<?php

declare(strict_types=1);

namespace App\Services\Crm;

use App\Enums\SupportTicketStatus;
use App\Models\SupportTicket;
use App\Models\SupportTicketMessage;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SupportTicketService
{
    /**
     * Open a ticket while preventing duplicate submissions with the same
     * idempotency key.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function open(array $attributes): SupportTicket
    {
        return DB::transaction(function () use ($attributes): SupportTicket {
            $deduplicationKey = $attributes['deduplication_key'] ?? null;

            if (filled($deduplicationKey)) {
                $existing = SupportTicket::query()->where('deduplication_key', $deduplicationKey)->first();

                if ($existing instanceof SupportTicket) {
                    return $existing;
                }
            }

            $ticket = SupportTicket::query()->create([
                'merchant_id' => $attributes['merchant_id'] ?? null,
                'customer_id' => $attributes['customer_id'] ?? null,
                'assigned_to' => $attributes['assigned_to'] ?? null,
                'ticket_number' => $this->generateTicketNumber(),
                'subject' => $attributes['subject'],
                'description' => $attributes['description'],
                'status' => $attributes['status'] ?? SupportTicketStatus::Open,
                'priority' => $attributes['priority'] ?? 'normal',
                'deduplication_key' => $deduplicationKey,
            ]);

            if (filled($attributes['message'] ?? null)) {
                $this->addMessage($ticket, [
                    'author_name' => $attributes['author_name'] ?? 'Customer',
                    'author_email' => $attributes['author_email'] ?? null,
                    'body' => $attributes['message'],
                    'is_internal' => false,
                ]);
            }

            return $ticket->refresh();
        });
    }

    /**
     * @param  array{author_name: string, author_email?: string|null, body: string, is_internal?: bool, user_id?: int|null}  $attributes
     */
    public function addMessage(SupportTicket $ticket, array $attributes): SupportTicketMessage
    {
        return DB::transaction(function () use ($ticket, $attributes): SupportTicketMessage {
            $message = $ticket->messages()->create([
                'user_id' => $attributes['user_id'] ?? null,
                'author_name' => $attributes['author_name'],
                'author_email' => $attributes['author_email'] ?? null,
                'body' => $attributes['body'],
                'is_internal' => (bool) ($attributes['is_internal'] ?? false),
            ]);

            $isStaffMessage = filled($attributes['user_id'] ?? null);

            $ticket->forceFill([
                'last_replied_at' => Carbon::now(),
                'status' => $ticket->status->isClosed()
                    ? ($isStaffMessage ? $ticket->status : SupportTicketStatus::Open)
                    : ($isStaffMessage ? SupportTicketStatus::Pending : $ticket->status),
                'resolved_at' => $ticket->status->isClosed() && ! $isStaffMessage ? null : $ticket->resolved_at,
            ])->save();

            return $message;
        });
    }

    public function resolve(SupportTicket $ticket): SupportTicket
    {
        $ticket->forceFill([
            'status' => SupportTicketStatus::Resolved,
            'resolved_at' => Carbon::now(),
        ])->save();

        return $ticket;
    }

    public function close(SupportTicket $ticket): SupportTicket
    {
        $ticket->forceFill([
            'status' => SupportTicketStatus::Closed,
            'resolved_at' => $ticket->resolved_at ?? Carbon::now(),
        ])->save();

        return $ticket;
    }

    private function generateTicketNumber(): string
    {
        return 'TKT-'.Carbon::now()->format('Ymd').'-'.Str::upper(Str::random(6));
    }
}
