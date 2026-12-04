<?php

namespace App\Services;

use App\Enums\ShipmentStatus;
use App\Models\Address;
use App\Models\Merchant;
use App\Models\Order;
use App\Models\Shipment;
use App\Models\ShipmentItem;
use App\Models\ShippingRate;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ShippingService
{
    /** Calculate a shippable cost for an order. */
    public function calculate(Order $order, Address $to): float
    {
        $subtotal = (float) $order->subtotal;

        $rates = ShippingRate::query()
            ->where('is_active', true)
            ->where('min_order_value', '<=', $subtotal)
            ->where(function ($query) use ($to): void {
                $query->whereNull('to_country')
                    ->orWhere('to_country', (string) $to->country)
                    ->orWhere('to_postcode', (string) $to->postal_code);
            })
            ->get();

        $amounts = [];

        foreach ($rates as $rate) {
            if ((float) $rate->min_order_value > $subtotal) {
                continue;
            }

            $free = $rate->free_rate_after !== null && $subtotal >= (float) $rate->free_rate_after;
            $amounts[] = $free ? 0.0 : (float) $rate->base_rate;
        }

        return $amounts === [] ? 0.0 : min($amounts);
    }

    /** Create a shipment for the merchant owning the order. */
    public function createShipment(Order $order, Address $to): Shipment
    {
        if (! $this->hasUnshippedQuantity($order)) {
            throw ValidationException::withMessages(['shipment' => 'All shipped quantities are already committed.']);
        }

        $shipment = DB::transaction(function () use ($order, $to): Shipment {
            $order = Order::query()->lockForUpdate()->findOrFail($order->id);

            if (! $this->hasUnshippedQuantity($order)) {
                throw ValidationException::withMessages(['shipment' => 'All shipped quantities are already committed.']);
            }

            $merchant = (int) ($order->merchant_id ?? Merchant::query()->where('is_platform_merchant', true)->where('is_active', true)->value('id'));

            $shipment = Shipment::create([
                'merchant_id' => $merchant,
                'order_id' => $order->id,
                'status' => ShipmentStatus::LabelGenerated,
                'shipping_amount' => $this->calculate($order, $to),
            ]);

            foreach ($order->items as $item) {
                $unshipped = $item->quantity - $item->shipped_quantity;

                if ($unshipped <= 0) {
                    continue;
                }

                $shipmentItem = ShipmentItem::create([
                    'shipment_id' => $shipment->id,
                    'order_item_id' => $item->id,
                    'quantity' => $unshipped,
                    'shipped_quantity' => 0,
                    'price' => (float) $item->unit_price,
                ]);

                $item->update(['shipped_quantity' => $item->shipped_quantity + $unshipped]);
            }

            return $shipment;
        });

        activity('shipping')
            ->performedOn($shipment)
            ->log('Created shipment '.$shipment->id.' for order '.$order->order_number);

        return $shipment;
    }

    public function markShipped(Shipment $shipment): Shipment
    {
        return DB::transaction(function () use ($shipment): Shipment {
            $shipment = Shipment::query()->lockForUpdate()->findOrFail($shipment->id);
            $shipment->fill(['status' => ShipmentStatus::InTransit, 'shipped_at' => Carbon::now()])->save();

            return $shipment;
        });
    }

    public function markDelivered(Shipment $shipment, array $confirmation = []): Shipment
    {
        return DB::transaction(function () use ($shipment, $confirmation): Shipment {
            $shipment = Shipment::query()->lockForUpdate()->findOrFail($shipment->id);
            $shipment->fill(['status' => ShipmentStatus::Delivered, 'delivered_at' => Carbon::now()])->save();
            $shipment->deliveryConfirmation()->create(array_merge($confirmation, ['confirmed_at' => Carbon::now()]));

            return $shipment;
        });
    }

    public function splitShipment(Shipment $shipment, array $splitQuantities): Shipment
    {
        return DB::transaction(function () use ($shipment, $splitQuantities): Shipment {
            $shipment = Shipment::query()->lockForUpdate()->findOrFail($shipment->id);
            $splitQuantities = collect($splitQuantities)->map(fn ($qty) => (int) $qty)->filter();

            if ($splitQuantities->sum() <= 0) {
                throw ValidationException::withMessages(['shipment' => 'Nothing to split.']);
            }

            $newShipment = Shipment::create([
                'merchant_id' => $shipment->merchant_id,
                'order_id' => $shipment->order_id,
                'status' => ShipmentStatus::LabelGenerated,
            ]);

            foreach ($shipment->shipmentItems as $item) {
                $splitQty = (int) ($splitQuantities[$item->order_item_id] ?? 0);

                if ($splitQty <= 0) {
                    continue;
                }

                $remaining = (int) ($item->quantity - $splitQty);

                if ($remaining < 0) {
                    throw ValidationException::withMessages(['shipment' => 'Cannot split more than the original shipment quantity.']);
                }

                ShipmentItem::create([
                    'shipment_id' => $newShipment->id,
                    'order_item_id' => $item->order_item_id,
                    'quantity' => $splitQty,
                    'shipped_quantity' => 0,
                    'price' => (float) $item->price,
                ]);

                $item->update(['quantity' => $remaining]);
            }

            return $newShipment;
        });
    }

    public function hasUnshippedQuantity(Order $order): bool
    {
        return $order->items()
            ->whereColumn('quantity', '>', 'shipped_quantity')
            ->exists();
    }

    /** @return array{shipments: int, shipment_items: int, has_unshipped: bool} */
    public function status(Order $order): array
    {
        $hasUnshipped = $this->hasUnshippedQuantity($order);
        $shipments = $order->shipments()->active()->count();
        $shipmentItems = $order->shipmentItems()->count();

        return [
            'shipments' => $shipments,
            'shipment_items' => $shipmentItems,
            'has_unshipped' => $hasUnshipped,
        ];
    }
}
