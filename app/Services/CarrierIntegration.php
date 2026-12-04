<?php

namespace App\Services;

use App\CarrierProviderInterface;
use App\Models\CarrierConfiguration;
use App\Models\Shipment;
use RuntimeException;

class CarrierIntegration implements CarrierProviderInterface
{
    public function quote(array $shipmentData): array
    {
        return $this->configuredProvider()->quote($shipmentData);
    }

    public function createShipment(array $shipmentData): array
    {
        return $this->configuredProvider()->createShipment($shipmentData);
    }

    public function getShipmentStatus(string $reference): ?array
    {
        return $this->configuredProvider()->getShipmentStatus($reference);
    }

    public function attemptDelivery(array $shipmentData): array
    {
        return $this->configuredProvider()->attemptDelivery($shipmentData);
    }

    public function generateLabel(array $shipmentData, string $format = 'pdf'): array
    {
        return $this->configuredProvider()->generateLabel($shipmentData, $format);
    }

    public function cancelShipment(string $reference): void
    {
        $this->configuredProvider()->cancelShipment($reference);
    }

    public function getShipmentTracking(string $trackingCode): array
    {
        $shipment = Shipment::query()->where('carrier_tracking_code', $trackingCode)->first();

        if (! $shipment) {
            return $this->configuredProvider()->getShipmentTracking($trackingCode);
        }

        $status = $this->configuredProvider()->getShipmentStatus($shipment->carrier_reference);

        return array_merge($this->configuredProvider()->getShipmentTracking($trackingCode), [
            'reference' => $shipment->carrier_reference,
            'status' => $status['status'] ?? null,
            'reason' => $status['reason'] ?? null,
        ]);
    }

    public function syncTracking(string $trackingCode): array
    {
        $shipment = Shipment::query()->where('carrier_tracking_code', $trackingCode)->first();

        if (! $shipment) {
            throw new RuntimeException("Unknown tracking number: {$trackingCode}.");
        }

        return $this->configuredProvider()->syncTracking($trackingCode);
    }

    private function configuredProvider(): CarrierProvider
    {
        $config = CarrierConfiguration::query()
            ->where('is_active', true)
            ->whereNotNull('api_key')
            ->orderBy('id')
            ->first();

        if (! $config || ! $config->api_key) {
            throw new RuntimeException('Carrier integration requires an active carrier configuration with credentials.');
        }

        return new \App\CarrierProvider($config->api_key, $config->base_url, $config->client_id);
    }
}
