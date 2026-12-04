<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\ReturnRequestStatus;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ReturnRequest;
use App\Models\ReturnRequestItem;
use App\Models\ReturnShipment;
use App\Models\ReturnShipmentItem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class ReturnService
{
    /** Create a pending return request for an order. */
    public function createReturnRequest(Order $order, array $items, string $reason): ReturnRequest
    {
        Validator::make(['items' => $items, 'reason' => $reason], [
            'items' => ['required', 'array', 'min:1'],
            'items.*.order_item_id' => ['required', 'integer'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'reason' => ['required', 'string', 'max:255'],
        ])->validate();

        if (collect($items)->pluck('order_item_id')->duplicates()->isNotEmpty()) {
            throw ValidationException::withMessages(['items' => 'Each order item may only appear once per return request.']);
        }

        return DB::transaction(function () use ($order, $items): ReturnRequest {
            $order = Order::query()->lockForUpdate()->findOrFail($order->id);

            if ($order->status === OrderStatus::Cancelled) {
                throw ValidationException::withMessages(['order' => 'Cancelled orders cannot have return requests.']);
            }

            $inflight = ReturnRequest::query()
                ->where('order_id', $order->id)
                ->where('status', '!=', ReturnRequestStatus::Rejected)
                ->where('status', '!=', ReturnRequestStatus::Cancelled)
                ->where('is_processed', false)
                ->exists();

            if ($inflight) {
                throw ValidationException::withMessages(['return_request' => 'A return request is already being processed for this order.']);
            }

            $request = ReturnRequest::create([
                'order_id' => $order->id,
                'status' => ReturnRequestStatus::Pending,
                'is_processed' => false,
            ]);

            foreach ($items as $item) {
                $orderItem = OrderItem::query()->where('id', $item['order_item_id'])->where('order_id', $order->id)->first();

                if (! $orderItem) {
                    throw ValidationException::withMessages(['items' => 'Invalid return item.']);
                }

                $alreadyReturned = (int) ReturnRequestItem::query()
                    ->where('order_item_id', $orderItem->id)
                    ->whereHas('returnRequest', fn (Builder $query): Builder => $query->whereNotIn('status', [
                        ReturnRequestStatus::Rejected->value,
                        ReturnRequestStatus::Cancelled->value,
                    ]))
                    ->sum('quantity');

                $available = (int) $orderItem->shipped_quantity - $alreadyReturned;

                if ($item['quantity'] > $available) {
                    throw ValidationException::withMessages(['items' => 'You cannot return more than the remaining shipped quantity for this item.']);
                }

                ReturnRequestItem::create([
                    'return_request_id' => $request->id,
                    'order_item_id' => $orderItem->id,
                    'quantity' => $item['quantity'],
                    'condition' => $item['condition'] ?? null,
                    'original_shipped_quantity' => $orderItem->shipped_quantity,
                ]);
            }

            return $request->refresh();
        });
    }

    public function approve(ReturnRequest $request): ReturnRequest
    {
        return DB::transaction(function () use ($request): ReturnRequest {
            $request = ReturnRequest::query()->lockForUpdate()->findOrFail($request->id);

            if ($request->is_processed) {
                throw ValidationException::withMessages(['return_request' => 'This return request has already been processed.']);
            }

            if (! $request->status->canTransitionTo(ReturnRequestStatus::Approved)) {
                throw ValidationException::withMessages(['return_request' => 'Return requests can only be approved from pending.']);
            }

            $request->update([
                'status' => ReturnRequestStatus::Approved,
                'is_processed' => true,
                'processed_at' => now(),
            ]);

            return $request;
        });
    }

    public function prepareReturnShipment(ReturnRequest $request): ReturnShipment
    {
        return DB::transaction(function () use ($request): ReturnShipment {
            if (ReturnShipment::query()->where('return_request_id', $request->id)->exists()) {
                throw ValidationException::withMessages(['return_shipment' => 'This return request already has a return shipment.']);
            }

            $request = ReturnRequest::query()->lockForUpdate()->findOrFail($request->id);

            return ReturnShipment::create([
                'return_request_id' => $request->id,
                'status' => 'planned',
            ]);
        });
    }

    /** Mark received quantities as received for a return shipment. */
    public function markReceived(ReturnShipment $returnShipment, array $received, array $statuses = []): void
    {
        DB::transaction(function () use ($returnShipment, $received): void {
            $returnShipment = ReturnShipment::query()->lockForUpdate()->findOrFail($returnShipment->id);
            $request = $returnShipment->returnRequest;

            foreach ($received as $item) {
                $requestItem = ReturnRequestItem::query()
                    ->where('return_request_id', $request->id)
                    ->where('order_item_id', $item['order_item_id'])
                    ->first();

                if (! $requestItem) {
                    throw ValidationException::withMessages(['received' => 'The received item does not belong to this return request.']);
                }

                $returnItem = ReturnShipmentItem::query()
                    ->where('return_shipment_id', $returnShipment->id)
                    ->where('order_item_id', $item['order_item_id'])
                    ->first();

                if (! $returnItem) {
                    $returnItem = ReturnShipmentItem::create([
                        'return_shipment_id' => $returnShipment->id,
                        'order_item_id' => $item['order_item_id'],
                        'quantity' => $requestItem->quantity,
                        'received_quantity' => 0,
                    ]);
                }

                $receivedQuantity = (int) $item['received_quantity'];

                if ($receivedQuantity < 1 || $returnItem->received_quantity + $receivedQuantity > $returnItem->quantity) {
                    throw ValidationException::withMessages(['received' => 'Received quantity exceeds the approved return quantity.']);
                }

                $returnItem->increment('received_quantity', $receivedQuantity);
            }

            if ($request) {
                $request->update(['status' => ReturnRequestStatus::Delivered]);
            }

            $returnShipment->update(['status' => 'received', 'received_at' => now()]);
        });
    }
}
