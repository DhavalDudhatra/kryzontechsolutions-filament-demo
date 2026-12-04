<?php

declare(strict_types=1);

namespace App\Services\Crm;

use App\Mail\NotificationMail;
use App\Models\Customer;
use App\Models\CustomerNotification;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class CustomerNotificationService
{
    /**
     * Deliver a customer notification once per deduplication key.
     *
     * @param  array{type: string, channel?: string, subject: string, body: string, deduplication_key?: string|null}  $attributes
     */
    public function send(Customer $customer, array $attributes): CustomerNotification
    {
        $notification = DB::transaction(function () use ($customer, $attributes): CustomerNotification {
            $deduplicationKey = $attributes['deduplication_key'] ?? null;

            if (filled($deduplicationKey)) {
                $existing = CustomerNotification::query()->where('deduplication_key', $deduplicationKey)->first();

                if ($existing instanceof CustomerNotification) {
                    return $existing;
                }
            }

            return CustomerNotification::query()->create([
                'customer_id' => $customer->id,
                'merchant_id' => $attributes['merchant_id'] ?? null,
                'type' => $attributes['type'],
                'channel' => $attributes['channel'] ?? 'email',
                'subject' => $attributes['subject'],
                'body' => $attributes['body'],
                'status' => 'pending',
                'deduplication_key' => $deduplicationKey,
                'created_by' => Auth::id(),
            ]);
        });

        if ($notification->status !== 'pending') {
            return $notification;
        }

        if ($notification->channel === 'email' && filled($customer->email)) {
            try {
                Mail::to($customer->email)->queue(new NotificationMail($notification->subject, $notification->body));
                $notification->forceFill(['status' => 'sent', 'sent_at' => Carbon::now()])->save();
            } catch (Throwable $exception) {
                Log::error('Customer notification delivery failed.', [
                    'notification_id' => $notification->id,
                    'customer_id' => $customer->id,
                    'exception' => $exception->getMessage(),
                ]);
                $notification->forceFill(['status' => 'failed'])->save();
            }

            return $notification;
        }

        $notification->forceFill([
            'status' => $notification->channel === 'email' ? 'failed' : 'sent',
            'sent_at' => $notification->channel === 'email' ? null : Carbon::now(),
        ])->save();

        return $notification;
    }
}
