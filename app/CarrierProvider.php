<?php

namespace App;

use App\Enums\CarrierStatus;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class CarrierProvider implements CarrierProviderInterface
{
    public function __construct(private readonly ?string $apiKey = null, private readonly ?string $baseUrl = null) {}

    /**
     * @param  array<string, mixed>  $shipmentData
     * @return array{amount: float|string, currency: string, data: array<string, mixed>}
     */
    public function quote(array $shipmentData): array
    {
        $response = $this->request('POST', '/v1/quotes', $shipmentData);

        return [
            'amount' => $response['amount'] ?? 0,
            'currency' => $response['currency'] ?? 'USD',
            'data' => $response,
        ];
    }

    /**
     * @param  array<string, mixed>  $shipmentData
     * @return array{reference: string, tracking_code: string, data?: array<string, mixed>}
     */
    public function createShipment(array $shipmentData): array
    {
        $response = $this->request('POST', '/v1/shipments', $shipmentData);

        return [
            'reference' => $response['reference'] ?? $response['id'] ?? '',
            'tracking_code' => $response['tracking_code'] ?? $response['trackingNumber'] ?? '',
            'data' => $response,
        ];
    }

    /** @return array{status: CarrierStatus, reason: string, data: array<string, mixed>}|null */
    public function getShipmentStatus(string $reference): ?array
    {
        $response = $this->request('GET', "/v1/shipments/{$reference}/status", []);

        return [
            'status' => CarrierStatus::from($response['status'] ?? 'in_transit'),
            'reason' => $response['reason'] ?? 'Carrier returned no reason.',
            'data' => $response,
        ];
    }

    /**
     * @param  array<string, mixed>  $shipmentData
     * @return array{status: CarrierStatus, reason: string}
     */
    public function attemptDelivery(array $shipmentData): array
    {
        $response = $this->request('POST', '/v1/attempt-delivery', $shipmentData);

        return [
            'status' => CarrierStatus::from($response['status'] ?? 'failed'),
            'reason' => $response['reason'] ?? 'Carrier returned no reason.',
        ];
    }

    /**
     * @param  array<string, mixed>  $shipmentData
     * @return array{data: string, content_type: string, width?: int, height?: int}
     */
    public function generateLabel(array $shipmentData, string $format = 'pdf'): array
    {
        $response = $this->request('POST', '/v1/labels', ['format' => $format, ...$shipmentData]);

        return [
            'data' => base64_encode((string) ($response['content'] ?? $response['label'] ?? '')),
            'content_type' => $format === 'pdf' ? 'application/pdf' : 'image/png',
            'width' => $response['width'] ?? 600,
            'height' => $response['height'] ?? 400,
        ];
    }

    public function cancelShipment(string $reference): void
    {
        $this->request('POST', "/v1/shipments/{$reference}/cancel", []);
    }

    /** @return array{reference: string, tracking_code: string, data: array<string, mixed>} */
    public function getShipmentTracking(string $trackingCode): array
    {
        $response = $this->request('GET', "/v1/tracking/{$trackingCode}", []);

        return [
            'reference' => $response['reference'] ?? '',
            'tracking_code' => $trackingCode,
            'status' => $response['status'] ?? null,
            'data' => $response,
        ];
    }

    /** @return array{status: string|null, events: array<int, mixed>, data: array<string, mixed>} */
    public function syncTracking(string $trackingCode): array
    {
        $response = $this->request('GET', "/v1/tracking/{$trackingCode}", []);

        return [
            'status' => $response['status'] ?? null,
            'events' => $response['events'] ?? [],
            'data' => $response,
        ];
    }

    /**
     * @param  array<string, mixed>  $body
     * @return array<string, mixed>
     */
    private function request(string $method, string $path, array $body): array
    {
        $baseUrl = rtrim((string) $this->baseUrl, '/');

        if (! $baseUrl || ! $this->apiKey) {
            throw new RuntimeException('Carrier configuration requires a base URL and API key.');
        }

        $response = Http::withToken($this->apiKey)
            ->timeout(20)
            ->asJson()
            ->$method($baseUrl.$path, $method === 'GET' ? [] : $body);

        $json = $response->json();

        if (! $response->ok() || ! is_array($json)) {
            throw new RuntimeException("Carrier request failed: {$response->body()}");
        }

        return $json;
    }
}
