<?php

namespace App\Services;

use App\Enums\CarrierStatus;
use App\Enums\FailedDeliveryStatus;
use App\Enums\ShipmentStatus;
use App\Models\FailedDelivery;
use App\Models\Shipment;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class FailedDeliveryService
{
    public function __construct(private readonly CarrierIntegration $carrier) {}

    public function recordFailure(Shipment $shipment, string $reason, int $attemptNumber = 1, ?CarrierIntegration $carrier = null): FailedDelivery
    {
        return DB::transaction(function () use ($shipment, $reason, $attemptNumber): FailedDelivery {
            $shipment = Shipment::query()->lockForUpdate()->findOrFail($shipment->id);
            $shipment->increment('failed_deliveries_count');

            $failed = FailedDelivery::create([
                'shipment_id' => $shipment->id,
                'tracking_code' => $shipment->carrier_tracking_code,
                'reason' => $reason,
                'status' => FailedDeliveryStatus::Failed,
                'retry_count' => 0,
                'attempt_log' => now()->format('Y-m-d H:i:s').' attempt '.$attemptNumber.' failed: '.$reason,
            ]);

            $shipment->fill(['status' => ShipmentStatus::Failed])->save();

            return $failed;
        });
    }

    public function scheduleRetry(FailedDelivery $failedDelivery, int $days = 3): FailedDelivery
    {
        $failedDelivery = FailedDelivery::query()->lockForUpdate()->findOrFail($failedDelivery->id);

        if (! $failedDelivery->shipment || ! $failedDelivery->shipment->exists()) {
            throw ValidationException::withMessages(['failed_delivery' => 'The failed delivery shipment has been deleted.']);
        }

        $failedDelivery->fill([
            'status' => FailedDeliveryStatus::ScheduledRetry,
            'retry_count' => (int) $failedDelivery->retry_count + 1,
            'next_retry_at' => Carbon::now()->addDays($days),
        ])->save();

        return $failedDelivery;
    }

    public function retry(FailedDelivery $failedDelivery): FailedDelivery
    {
        $failedDelivery = FailedDelivery::query()->lockForUpdate()->findOrFail($failedDelivery->id);

        if (! $failedDelivery->shipment || ! $failedDelivery->shipment->exists()) {
            throw ValidationException::withMessages(['failed_delivery' => 'The failed delivery shipment has been deleted.']);
        }

        $shipment = $failedDelivery->shipment;

        $attempt = $this->carrier->attemptDelivery([
            'reference' => $shipment->carrier_reference,
            'tracking_code' => $shipment->carrier_tracking_code,
        ]);

        $failedDelivery->fill([
            'status' => FailedDeliveryStatus::Failed,
            'retry_count' => (int) $failedDelivery->retry_count + 1,
            'attempt_log' => ((string) $failedDelivery->attempt_log).PHP_EOL.Carbon::now()->format('Y-m-d H:i:s').' retry '.$attempt['reason'].': '.$attempt['status']->value,
        ])->save();

        if ($attempt['status'] === CarrierStatus::Delivered && $shipment->status !== ShipmentStatus::Delivered) {
            $shipment->update(['status' => ShipmentStatus::Delivered, 'delivered_at' => Carbon::now()]);
        }

        return $failedDelivery;
    }
}
