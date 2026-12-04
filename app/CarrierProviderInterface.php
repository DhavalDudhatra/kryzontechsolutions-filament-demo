<?php

namespace App;

use App\Enums\CarrierStatus;

interface CarrierProviderInterface
{
    /**
     * @param  array<string, mixed>  $shipmentData
     * @return array{amount: float|string, currency: string, data?: array<string, mixed>}
     */
    public function quote(array $shipmentData): array;

    /** @return array{reference: string, tracking_code: string, data?: array<string, mixed>} */
    public function createShipment(array $shipmentData): array;

    /** @return array{status: CarrierStatus, reason: string}|null */
    public function getShipmentStatus(string $reference): ?array;

    /**
     * @param  array<string, mixed>  $shipmentData
     * @return array{status: CarrierStatus, reason: string}
     */
    public function attemptDelivery(array $shipmentData): array;

    /**
     * @param  array<string, mixed>  $shipmentData
     * @return array{data: string, content_type: string, width?: int, height?: int}
     */
    public function generateLabel(array $shipmentData, string $format = 'pdf'): array;

    public function cancelShipment(string $reference): void;

    /** @return array{reference: string, tracking_code: string, data?: array<string, mixed>} */
    public function getShipmentTracking(string $trackingCode): array;

    /** @return array{status: string|null, events: array<int, mixed>, data?: array<string, mixed>} */
    public function syncTracking(string $trackingCode): array;
}
