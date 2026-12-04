<?php

declare(strict_types=1);

namespace App\Services\Crm;

use App\Mail\NotificationMail;
use App\Models\Merchant;
use App\Models\SellerNotification;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SellerNotificationService
{
    /**
     * Notify every seller attached to the merchant plus the merchant email.
     * The merchant-level record is deduplicated by key.
     *
     * @param  array{type: string, subject: string, body: string, deduplication_key?: string|null, recipients?: array<int, string>|null}  $attributes
     */
    public function notify(Merchant $merchant, array $attributes): SellerNotification
    {
        $deduplicationKey = $attributes['deduplication_key'] ?? null;

        if (filled($deduplicationKey)) {
            $existing = SellerNotification::query()->where('deduplication_key', $deduplicationKey)->first();

            if ($existing instanceof SellerNotification) {
                return $existing;
            }
        }

        $notification = SellerNotification::query()->create([
            'merchant_id' => $merchant->id,
            'user_id' => null,
            'type' => $attributes['type'],
            'subject' => $attributes['subject'],
            'body' => $attributes['body'],
            'status' => 'pending',
            'deduplication_key' => $deduplicationKey,
            'created_by' => Auth::id(),
        ]);

        $recipients = collect($attributes['recipients'] ?? [])
            ->filter(fn ($email): bool => is_string($email) && filter_var($email, FILTER_VALIDATE_EMAIL) !== false)
            ->map(static fn (string $email): string => strtolower(trim($email)));

        if ($recipients->isEmpty()) {
            $sellerEmails = User::query()
                ->role('seller')
                ->whereHas('merchants', fn ($query) => $query->whereKey($merchant->id))
                ->pluck('email')
                ->filter();

            $recipients = $recipients
                ->merge($sellerEmails)
                ->when(filled($merchant->email), fn ($collection) => $collection->push($merchant->email));
        }

        $recipients = $recipients->unique()->values();

        if ($recipients->isEmpty()) {
            $notification->forceFill(['status' => 'failed'])->save();

            return $notification;
        }

        try {
            foreach ($recipients as $email) {
                Mail::to($email)->queue(new NotificationMail($notification->subject, $notification->body));
            }

            $notification->forceFill(['status' => 'sent', 'sent_at' => Carbon::now()])->save();
        } catch (Throwable $exception) {
            Log::error('Seller notification delivery failed.', [
                'notification_id' => $notification->id,
                'merchant_id' => $merchant->id,
                'exception' => $exception->getMessage(),
            ]);
            $notification->forceFill(['status' => 'failed'])->save();
        }

        return $notification;
    }
}
